<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('settings')->insert([
            [
                'title' => 'Better Solutions For Your Business',
                'description' => 'We are team of talented designers making websites with Bootstrap',
                'phone_number' => '+1 5589 55488 55',
                'email' => 'info@example.com',
                'address' => 'New York, NY 535022',
                'google_map_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d89997.65189645444!2d36.184366889062495!3d33.47247653252686!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1518e1da0c681009%3A0xc16ffb27441e8757!2sBig%205%20Mall!5e1!3m2!1sen!2snl!4v1733431826620!5m2!1sen!2snl',
            ],
        ]);
    }
}
