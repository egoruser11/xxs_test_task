<?php

namespace Database\Seeders;

use App\Models\Organization;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrganizationSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $organizations = [
            [
                'name' => 'ООО Лег ОМ',
            ],
            [
                'name' => 'ООО СТАС ЛЕГМА',
            ],
            [
                'name' => 'ООО Тест 1',
            ],
            [
                'name' => 'ООО Тест 2',
            ],
            [
                'name' => 'ООО Тест 3',
            ],
        ];

       Organization::insert($organizations);
    }
}
