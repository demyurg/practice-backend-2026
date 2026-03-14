<?php

namespace App\Http\Requests\Questions;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'text' => ['required', 'string'],
            'type' => ['required', 'string', Rule::in(['single_choice', 'multiple_choice', 'text'])],
            'position' => ['required', 'integer', 'min:1'],
            'is_required' => ['sometimes', 'boolean'],
        ];
    }
}
