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
}
