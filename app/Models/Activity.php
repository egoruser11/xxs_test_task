<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    public const MAIN_NESTING_LEVEL_VALUE = 1;
    public const MIDDLE_NESTING_LEVEL_VALUE = 2;
    public const LOWEST_NESTING_LEVEL_VALUE = 3;

    protected $fillable = [
        'name',
        'nesting_level',
        'is_main'
    ];

    public static function getIds(): array
    {
        return Activity::all()->pluck('id')->toArray();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function organizations()
    {
        return $this->belongsToMany(Organization::class, 'activity_organization');
    }

    public static function getLowestNestingLevelActivitiesIds($activityId, $nestingLevel): array
    {
       if($nestingLevel === Activity::MAIN_NESTING_LEVEL_VALUE) {
           $activitiesMiddleNestingLevel = Activity::where('parent_id',$activityId)->get()->pluck('id')->toArray();
           $activitiesLowestNestingLevel = Activity::whereIn('parent_id',$activitiesMiddleNestingLevel)->get()->pluck('id')->toArray();

           return array_merge($activitiesLowestNestingLevel, $activitiesMiddleNestingLevel);
       }
        if($nestingLevel === Activity::MIDDLE_NESTING_LEVEL_VALUE) {
            $activitiesLowestNestingLevel = Activity::where('parent_id',$activityId)->get()->pluck('id')->toArray();
            return array_merge($activitiesLowestNestingLevel);
        }
    }
}
