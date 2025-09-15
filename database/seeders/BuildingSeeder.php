<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BuildingSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $buildings = [
            [
                'street' => 'Ленина',
                'city' => 'Москва',
                'house' => '10',
                'office' => '101',
                'longitude' => '37.617634',
                'width' => '55.755826',
            ],
            [
                'street' => 'Тверская',
                'city' => 'Москва',
                'house' => '25',
                'office' => '305',
                'longitude' => '37.609466',
                'width' => '55.760353',
            ],
            [
                'street' => 'Невский проспект',
                'city' => 'Санкт-Петербург',
                'house' => '42',
                'office' => null,
                'longitude' => '30.335099',
                'width' => '59.934280',
            ],
            [
                'street' => 'Свободы',
                'city' => 'Екатеринбург',
                'house' => '15',
                'office' => '201',
                'longitude' => '60.597465',
                'width' => '56.838011',
            ],
            [
                'street' => 'Баумана',
                'city' => 'Казань',
                'house' => '8',
                'office' => '50',
                'longitude' => '49.108891',
                'width' => '55.796127',
            ]
        ];

        DB::table('buildings')->insert($buildings);
    }
}
