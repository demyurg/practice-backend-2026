<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'resource_id',
        'start_time',
        'end_time',
        'status',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function resource(): BelongsTo
    {
        return $this->belongsTo(Resource::class);
    }

    /**
     * Check if this booking overlaps with another time range
     */
    public function overlaps(\Carbon\Carbon $start, \Carbon\Carbon $end): bool
    {
        $bookingStart = $this->start_time;
        $bookingEnd = $this->end_time;

        // Two time ranges overlap if one starts before the other ends and ends after the other starts
        return $start < $bookingEnd && $end > $bookingStart;
    }
}