<?php

namespace App\Http\Requests\DanceStyle;

use Illuminate\Foundation\Http\FormRequest;

class StoreDanceStyleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:dance_styles,name'],
            'description' => ['nullable', 'string'],
        ];
    }
}

