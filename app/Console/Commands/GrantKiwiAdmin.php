<?php
namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class GrantKiwiAdmin extends Command
{
    protected $signature = 'kiwi:grant-admin {username}';
    protected $description = 'Allow an existing, verified account to access Filament.';

    public function handle(): int
    {
        $user = User::where('username', $this->argument('username'))->first();
        if (!$user) { $this->error('Unknown username.'); return self::FAILURE; }
        if (!$this->confirm('Grant this user access to Kiwi4art administration?')) return self::FAILURE;
        $user->forceFill(['is_admin'=>true])->save();
        $this->info('Admin access granted.');
        return self::SUCCESS;
    }
}
