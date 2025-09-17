<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Building;
use App\Models\Organization;
use Illuminate\Database\Seeder;
use App\Models\BuildingOrganization;
use App\Models\ActivityOrganization;

class OrganizationRelationsSeeder extends Seeder
{
    public function run()
    {

        $buildingIds = Building::getIds();
        $activityIds = Activity::getIds();
        $organizationIds = Organization::getIds();
        if (empty($buildingIds) || empty($activityIds) || empty($organizationIds)) {
            $this->command->info('No data in related tables. Please seed buildings, activities and organizations first.');
            return;
        }
        foreach ($organizationIds as $orgId) {
            $buildingCount = rand(1, 5);
            $selectedBuildings = array_rand($buildingIds, min($buildingCount, count($buildingIds)));

            if (!is_array($selectedBuildings)) {
                $selectedBuildings = [$selectedBuildings];
            }
            foreach ($selectedBuildings as $buildingKey) {
                BuildingOrganization::create([
                    'building_id' => $buildingIds[$buildingKey],
                    'organization_id' => $orgId,
                ]);
            }
        }
        foreach ($organizationIds as $orgId) {
            $activityCount = rand(1, 5);
            $selectedActivities = array_rand($activityIds, min($activityCount, count($activityIds)));
            if (!is_array($selectedActivities)) {
                $selectedActivities = [$selectedActivities];
            }
            foreach ($selectedActivities as $activityKey) {
                ActivityOrganization::create([
                    'activity_id' => $activityIds[$activityKey],
                    'organization_id' => $orgId,
                ]);
            }
        }

        $this->command->info('Building and Activity organization relations seeded successfully!');
    }
}
