<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'city',
        'house',
        'office',
        'email_verified_at',
        'longitude',
        'width',
        'activity_id',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public static function getIds(): array
    {
        return Organization::all()->pluck('id')->toArray();
    }
    public function activities()
    {
        return $this->belongsToMany(Activity::class, 'activity_organization');
    }

    public function buildings()
    {
        return $this->belongsToMany(Building::class, 'building_organization');
    }
}
