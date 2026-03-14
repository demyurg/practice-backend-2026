<?php

namespace App\Http\Requests\Responses;

use Illuminate\Foundation\Http\FormRequest;

class StoreSurveyResponseRequest extends FormRequest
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
            'answers' => ['required', 'array', 'min:1'],
            'answers.*.question_id' => ['required', 'integer', 'distinct'],
            'answers.*.option_ids' => ['sometimes', 'array'],
            'answers.*.option_ids.*' => ['integer', 'distinct'],
            'answers.*.text_answer' => ['sometimes', 'string'],
        ];
    }
}
