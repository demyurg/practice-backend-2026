<?php

namespace App\Http\Requests\DanceClass;

use App\Enums\ClassLevel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreClassRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'dance_style_id' => ['required', 'integer', 'exists:dance_styles,id'],
            'hall_id' => ['required', 'integer', 'exists:halls,id'],
            'instructor_name' => ['required', 'string', 'max:255'],
            'level' => ['required', Rule::in(array_column(ClassLevel::cases(), 'value'))],
            'class_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'capacity' => ['required', 'integer', 'min:1'],
            'price' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}


