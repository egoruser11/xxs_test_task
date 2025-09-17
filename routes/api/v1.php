<?php

use App\Http\Controllers\OrganizationController;
use Illuminate\Support\Facades\Route;;

Route::prefix('organizations')->group(function () {
    Route::get('{id}', [OrganizationController::class, 'show'])
        ->where('id', '[0-9]+');

    Route::post('by-name', [OrganizationController::class, 'showByName']);

    Route::get('by-building/{buildingId}', [OrganizationController::class, 'getOrganizationsByBuildingId'])
        ->where('buildingId', '[0-9]+');

    Route::get('by-activity/{activityId}', [OrganizationController::class, 'getOrganizationsByActivityId'])
        ->where('activityId', '[0-9]+');

    Route::post('in-radius', [OrganizationController::class, 'getOrganizationsAndBuildingsInRadius']);

    Route::post('in-rectangle-region', [OrganizationController::class, 'getOrganizationsAndBuildingsInRectangleRegion']);

    Route::get('with-nesting/{activityId}', [OrganizationController::class, 'getOrganizationsByActivityIdWithNesting'])
        ->where('activityId', '[0-9]+');
});
