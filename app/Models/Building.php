<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Building extends Model
{
    use HasFactory;

    protected $fillable = [
        'street',
        'city',
        'house',
        'office',
        'longitude',
        'width',
    ];

    public static function getIds(): array
    {
        return Building::all()->pluck('id')->toArray();
    }

    public function organizations()
    {
        return $this->belongsToMany(Organization::class, 'building_organization');
    }

    public static function getBuildingsInRadius(string $centerLongitude, string $centerLatitude, int $radiusKm): ?Collection
    {
        $buildings = Building::all();
        $inRadiusBuildingsIds = [];

        foreach ($buildings as $building) {
            $lat1 = deg2rad($centerLatitude);
            $lon1 = deg2rad($centerLongitude);
            $lat2 = deg2rad($building->latitude);
            $lon2 = deg2rad($building->longitude);
            $deltaLon = $lon2 - $lon1;
            $distance = 6371 * acos(
                    sin($lat1) * sin($lat2) +
                    cos($lat1) * cos($lat2) * cos($deltaLon)
                );
            if ($distance <= $radiusKm) {
                $inRadiusBuildingsIds[] = $building->id;
            }
        }
        return Building::with('organizations')
        ->whereIn('id', $inRadiusBuildingsIds)
            ->get();
    }

}
