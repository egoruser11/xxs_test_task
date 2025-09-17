<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BuildingOrganization extends Model
{
    use HasFactory;

    protected $table = 'building_organization';

    protected $fillable = [
        'building_id',
        'organization_id',
    ];
    public function building()
    {
        return $this->belongsTo(Building::class);
    }

    /**
     * Отношение к модели Organization
     */
    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }
}
