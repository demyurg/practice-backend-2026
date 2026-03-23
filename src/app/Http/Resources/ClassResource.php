<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClassResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'dance_style_id' => $this->dance_style_id,
            'hall_id' => $this->hall_id,
            'instructor_name' => $this->instructor_name,
            'level' => $this->level?->value,
            'class_date' => $this->class_date,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'capacity' => $this->capacity,
            'price' => $this->price,
            'average_rating' => round((float) ($this->reviews_avg_rating ?? $this->reviews()->avg('rating') ?? 0), 2),
            'booked_slots' => $this->whenCounted('bookings', $this->bookings_count),
            'hall' => HallResource::make($this->whenLoaded('hall')),
            'dance_style' => DanceStyleResource::make($this->whenLoaded('danceStyle')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}

