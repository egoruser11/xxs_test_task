<?php

namespace App\Models;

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

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}
