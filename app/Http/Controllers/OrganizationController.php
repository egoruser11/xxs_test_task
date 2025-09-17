<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrganizationByNameRequest;
use App\Http\Requests\OrganizationByCoordinatesAndRadiusRequest;
use App\Http\Requests\OrganizationInRectangleRegionRequest;
use App\Models\Activity;
use App\Models\ActivityOrganization;
use App\Models\Building;
use App\Models\Organization;
use Illuminate\Http\JsonResponse;

class OrganizationController
{
    public function getOrganizationsByBuildingId(int $buildingId): JsonResponse
    {
        $building = Building::findOrFail($buildingId);
        $organizations = $building->organizations;
        return response_success(['organizations' => $organizations]);
    }

    public function getOrganizationsByActivityId(int $activityId): JsonResponse
    {
        $activity = Activity::findOrFail($activityId);
        $organizations = $activity->organizations;
        return response_success(['organizations' => $organizations]);
    }

    public function getOrganizationsAndBuildingsInRadius(
        OrganizationByCoordinatesAndRadiusRequest $request
    ): JsonResponse
    {
        $data = $request->validated();
        $buildings = Building::getBuildingsInRadius($data['longitude'], $data['latitude'], $data['radius']);
        if(empty($buildings)) {
            return response_success([
                'message' => 'Building in this data not found',
            ]);
        }
        return response_success(['buildings' => $buildings->toArray()]);
    }

    public function getOrganizationsAndBuildingsInRectangleRegion(
        OrganizationInRectangleRegionRequest $request
    ): JsonResponse
    {
        $data = $request->validated();
        $buildings = Building::whereBetween('latitude', [
            $data['bbox']['south'],
            $data['bbox']['north']
        ])->whereBetween('longitude', [
            $data['bbox']['west'],
            $data['bbox']['east']
        ])->with('organizations')->get();

        return response_success(['buildings' => $buildings]);
    }

    public function getOrganizationsByActivityIdWithNesting(int $activityId): JsonResponse
    {
        $activity = Activity::findOrFail($activityId);
        $organizationsIds = $activity->organizations->pluck('id')->toArray();
        if (!$activity->is_main && $activity->nesting_level === Activity::LOWEST_NESTING_LEVEL_VALUE) {
            return response_success(
                [
                    'organizations' => Organization::whereIn('id',$organizationsIds)->get(),
                    'message' => 'input activity is on low nesting level'
                ]
            );
        }
        $activitiesLowestIds = Activity::getLowestNestingLevelActivitiesIds($activityId,$activity->nesting_level);
        $organizationsLowestIds = ActivityOrganization::whereIn('activity_id',$activitiesLowestIds)
            ->get()->pluck('organization_id')->toArray();
        $resultIds = array_unique(array_merge($organizationsIds,$organizationsLowestIds));
        return response_success(
            [
                'organizations' => Organization::whereIn('id',$resultIds)->get()->toArray(),
                'message' => "input activity is on {$activity->nesting_level} level"
            ]
        );
    }

    public function show(int $id): JsonResponse
    {
        return response_success(['organization' => Organization::findOrFail($id)]);
    }


    public function showByName(OrganizationByNameRequest $request): JsonResponse
    {
        $data = $request->validated();
        return response_success(['organization' => Organization::where('name', $data['name'])->firstOrFail()]);
    }
}
