<?php

namespace Database\Seeders;

use App\Enums\TypeEnum;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('contents')->insert([
            [
                'title' => 'Walter White',
                'sub_title' => 'Chief Executive Officer',
                'description' => 'Explicabo voluptatem mollitia et repellat qui dolorum quasi',
                'type' => TypeEnum::TEAM->value,
                'index' => 1,
            ],
            [
                'title' => 'Sarah Jhonson',
                'sub_title' => 'Product Manager',
                'description' => 'Aut maiores voluptates amet et quis praesentium qui senda para',
                'type' => TypeEnum::TEAM->value,
                'index' => 2,
            ],
            [
                'title' => 'William Anderson',
                'sub_title' => 'CTO',
                'description' => 'Quisquam facilis cum velit laborum corrupti fuga rerum quia',
                'type' => TypeEnum::TEAM->value,
                'index' => 3,
            ],
            [
                'title' => 'Amanda Jepson',
                'sub_title' => 'Accountant',
                'description' => 'Dolorum tempora officiis odit laborum officiis et et accusamus',
                'type' => TypeEnum::TEAM->value,
                'index' => 4,
            ],
        ]);
    }
}
