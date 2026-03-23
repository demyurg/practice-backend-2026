<?php

namespace App\Models;

use Database\Factories\DanceStyleFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DanceStyle extends Model
{
    /** @use HasFactory<DanceStyleFactory> */
    use HasFactory;

    protected $fillable = ['name', 'description'];

    public function classes(): HasMany
    {
        return $this->hasMany(DanceClass::class, 'dance_style_id');
    }
}

