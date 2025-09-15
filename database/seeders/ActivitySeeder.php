<?php

namespace Database\Seeders;

use App\Models\Activity;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ActivitySeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $mainActivitiesNames = [
            'Еда',
            'Автомобили',
        ];
        foreach ($mainActivitiesNames as $mainActivityName) {
            Activity::create([
                'name' => $mainActivityName,
                'nesting_level' => Activity::MAIN_NESTING_LEVEL_VALUE,
                'is_main' => true,
            ]);
        }
        $mainActivitiesIds = [
            'food_id' => Activity::where('name','Еда')->first()->getId(),
            'autos_id' => Activity::where('name','Автомобили')->first()->getId(),
        ];
        $secondaryActivitiesFoodNames = [
            'Мясная продукция',
            'Молочная продукция'
        ];
        $secondaryActivitiesAutosNames = [
            'Грузовые',
            'Легковые'
        ];
        foreach ($secondaryActivitiesFoodNames as $secondaryActivityFoodName) {
            Activity::create([
                'name' => $secondaryActivityFoodName,
                'nesting_level' => Activity::MIDDLE_NESTING_LEVEL_VALUE,
                'is_main' => false,
                'parent_id' => $mainActivitiesIds['food_id'],
            ]);
        }
        foreach ($secondaryActivitiesAutosNames as $secondaryActivityAutoName) {
            Activity::create([
                'name' => $secondaryActivityAutoName,
                'nesting_level' => Activity::MIDDLE_NESTING_LEVEL_VALUE,
                'is_main' => false,
                'parent_id' => $mainActivitiesIds['autos_id'],
            ]);
        }
        $secondaryActivitiesIds = [
            'milk_food_id' => Activity::where('name','Молочная продукция')->first()->getId(),
            'passenger_car_id' => Activity::where('name','Легковые')->first()->getId(),
        ];
        $lowestActivitiesFoodNames = [
            'Творог',
        ];
        $lowestActivitiesAutosNames = [
            'Ремонт',
            'Сдача в аренду'
        ];
        foreach ($lowestActivitiesFoodNames as $lowestActivityFoodName) {
            Activity::create([
                'name' => $lowestActivityFoodName,
                'nesting_level' => Activity::LOWEST_NESTING_LEVEL_VALUE,
                'is_main' => false,
                'parent_id' => $secondaryActivitiesIds['milk_food_id'],
            ]);
        }
        foreach ($lowestActivitiesAutosNames as $lowestActivityAutoName) {
            Activity::create([
                'name' => $lowestActivityAutoName,
                'nesting_level' => Activity::LOWEST_NESTING_LEVEL_VALUE,
                'is_main' => false,
                'parent_id' => $secondaryActivitiesIds['passenger_car_id'],
            ]);
        }
    }
}
