<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QuestionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'text' => $this->text,
            'type' => $this->type,
            'position' => $this->position,
            'is_required' => $this->is_required,
            'options' => QuestionOptionResource::collection($this->whenLoaded('options')),
        ];
    }
}
