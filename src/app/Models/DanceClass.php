<?php

namespace App\Models;

use App\Enums\ClassLevel;
use Database\Factories\DanceClassFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DanceClass extends Model
{
    /** @use HasFactory<DanceClassFactory> */
    use HasFactory;

    protected $table = 'classes';

    protected $fillable = [
        'title',
        'description',
        'dance_style_id',
        'hall_id',
        'instructor_name',
        'level',
        'class_date',
        'start_time',
        'end_time',
        'capacity',
        'price',
    ];

    protected function casts(): array
    {
        return [
            'class_date' => 'date',
            'price' => 'decimal:2',
            'level' => ClassLevel::class,
        ];
    }

    public function danceStyle(): BelongsTo
    {
        return $this->belongsTo(DanceStyle::class);
    }

    public function hall(): BelongsTo
    {
        return $this->belongsTo(Hall::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'class_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'class_id');
    }
}

