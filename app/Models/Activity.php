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

    public function getId(): int
    {
        return $this->id;
    }
}
