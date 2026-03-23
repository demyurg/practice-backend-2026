<?php

namespace App\Models;

use Database\Factories\HallFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hall extends Model
{
    /** @use HasFactory<HallFactory> */
    use HasFactory;

    protected $fillable = ['name', 'description', 'capacity', 'location'];

    public function classes(): HasMany
    {
        return $this->hasMany(DanceClass::class, 'hall_id');
    }
}

