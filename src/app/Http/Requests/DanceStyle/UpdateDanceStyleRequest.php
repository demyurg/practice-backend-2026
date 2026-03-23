<?php

namespace App\Http\Requests\DanceStyle;

use Illuminate\Validation\Rule;

class UpdateDanceStyleRequest extends StoreDanceStyleRequest
{
    public function rules(): array
    {
        $styleId = $this->route('danceStyle')?->id ?? $this->route('id');

        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('dance_styles', 'name')->ignore($styleId)],
            'description' => ['nullable', 'string'],
        ];
    }
}

