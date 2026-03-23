<?php

namespace App\Services;

use App\Models\DanceClass;
use Illuminate\Database\Eloquent\Builder;

class ClassConflictService
{
    public function hasConflict(array $data, ?int $ignoreClassId = null): bool
    {
        $query = DanceClass::query()
            ->where('hall_id', $data['hall_id'])
            ->where('class_date', $data['class_date'])
            ->where('start_time', '<', $data['end_time'])
            ->where('end_time', '>', $data['start_time']);

        if ($ignoreClassId !== null) {
            $query->where('id', '!=', $ignoreClassId);
        }

        return $query->exists();
    }
}

