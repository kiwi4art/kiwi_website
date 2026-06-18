<?php

namespace Database\Seeders;

use App\Enums\TypeEnum;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rows = [
            [
                'title' => 'Non consectetur',
                'sub_title' => null,
                'description' => 'Feugiat pretium nibh ipsum consequat.',
                'type' => TypeEnum::SERVICE->value,
                'index' => 1,
            ],
            [
                'title' => 'Non consectetur',
                'sub_title' => null,
                'description' => 'Feugiat pretium nibh ipsum consequat.',
                'type' => TypeEnum::SERVICE->value,
                'index' => 2,
            ],
            [
                'title' => 'Non consectetur',
                'sub_title' => null,
                'description' => 'Feugiat pretium nibh ipsum consequat.',
                'type' => TypeEnum::SERVICE->value,
                'index' => 3,
            ],
            [
                'title' => 'Non consectetur',
                'sub_title' => null,
                'description' => 'Feugiat pretium nibh ipsum consequat.',
                'type' => TypeEnum::SERVICE->value,
                'index' => 4,
            ],
            [
                'title' => 'Non consectetur a erat nam at lectus urna duis?',
                'sub_title' => null,
                'description' => 'Feugiat pretium nibh ipsum consequat. Tempus iaculis urna id volutpat lacus laoreet non curabitur gravida. Venenatis lectus magna fringilla urna porttitor rhoncus dolor purus non.',
                'type' => TypeEnum::QUESTION->value,
                'index' => 1,
            ],
            [
                'title' => 'Feugiat scelerisque varius morbi enim nunc faucibus a pellentesque?',
                'sub_title' => null,
                'description' => 'Dolor sit amet consectetur adipiscing elit pellentesque habitant morbi. Id interdum velit laoreet id donec ultrices. Fringilla phasellus faucibus scelerisque eleifend donec pretium. Est pellentesque elit ullamcorper dignissim. Mauris ultrices eros in cursus turpis massa tincidunt dui.',
                'type' => TypeEnum::QUESTION->value,
                'index' => 2,
            ],
            [
                'title' => 'Dolor sit amet consectetur adipiscing elit pellentesque?',
                'sub_title' => null,
                'description' => 'Eleifend mi in nulla posuere sollicitudin aliquam ultrices sagittis orci. Faucibus pulvinar elementum integer enim. Sem nulla pharetra diam sit amet nisl suscipit. Rutrum tellus pellentesque eu tincidunt. Lectus urna duis convallis convallis tellus. Urna molestie at elementum eu facilisis sed odio morbi quis',
                'type' => TypeEnum::QUESTION->value,
                'index' => 3,
            ],
            [
                'title' => null,
                'sub_title' => null,
                'description' => 'Eleifend mi in nulla posuere sollicitudin aliquam ultrices sagittis orci. Faucibus pulvinar elementum integer enim. Sem nulla pharetra diam sit amet nisl suscipit. Rutrum tellus pellentesque eu tincidunt. Lectus urna duis convallis convallis tellus. Urna molestie at elementum eu facilisis sed odio morbi quis',
                'type' => TypeEnum::ABOUT->value,
                'index' => 1,
            ],
            [
                'title' => null,
                'sub_title' => null,
                'description' => 'Dolor sit amet consectetur adipiscing elit pellentesque habitant morbi. Id interdum velit laoreet id donec ultrices. Fringilla phasellus faucibus scelerisque eleifend donec pretium. Est pellentesque elit ullamcorper dignissim. Mauris ultrices eros in cursus turpis massa tincidunt dui.',
                'type' => TypeEnum::ABOUT->value,
                'index' => 2,
            ],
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
        ];

        DB::table('contents')->insert($rows);
    }
}
