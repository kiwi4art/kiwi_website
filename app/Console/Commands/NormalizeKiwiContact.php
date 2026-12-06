<?php
namespace App\Console\Commands;

use App\Models\Setting;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class NormalizeKiwiContact extends Command
{
    protected $signature = 'kiwi:normalize-contact {--apply : Update the verified legacy Settings phone on a local or staging database}';
    protected $description = 'Preview a scoped replacement of the known Kiwi4art business number; never changes customer contacts.';

    public function handle(): int
    {
        $apply = $this->option('apply');
        if ($apply && !app()->environment(['local','development','staging','testing'])) {
            $this->error('Writes are blocked outside local, development, staging, and testing.');
            return self::FAILURE;
        }

        $count = DB::transaction(function () use ($apply) {
            $settings = Setting::query()->whereKey(1);
            if ($apply) $settings->lockForUpdate();
            $row = $settings->first();
            // Do not derive this from arbitrary request input or touch actual Contacts.
            if (!$row || preg_replace('/\D+/','',(string) $row->phone_number) !== '971562269599') return 0;
            if ($apply) $row->update(['phone_number'=>'+971 52 525 6140']);
            return 1;
        });

        $this->info(($apply ? 'Updated' : 'Dry run; would update')." {$count} known business setting(s). No customer records accessed.");
        return self::SUCCESS;
    }
}
