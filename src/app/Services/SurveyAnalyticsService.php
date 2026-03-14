<?php

namespace App\Services;

use App\Models\Survey;

class SurveyAnalyticsService
{
    /**
     * @return array<string, mixed>
     */
    public function build(Survey $survey): array
    {
        $survey->load([
            'questions.options',
            'responses.answers',
        ]);

        $respondentsCount = $survey->responses->count();

        return [
            'survey' => [
                'id' => $survey->id,
                'title' => $survey->title,
                'status' => $survey->status,
            ],
            'respondents_count' => $respondentsCount,
            'questions' => $survey->questions->map(function ($question) use ($survey, $respondentsCount) {
                if (in_array($question->type, ['single_choice', 'multiple_choice'], true)) {
                    return [
                        'id' => $question->id,
                        'text' => $question->text,
                        'type' => $question->type,
                        'options' => $question->options->map(function ($option) use ($survey, $question, $respondentsCount) {
                            $count = $survey->responses
                                ->flatMap->answers
                                ->where('question_id', $question->id)
                                ->where('question_option_id', $option->id)
                                ->count();

                            return [
                                'id' => $option->id,
                                'label' => $option->label,
                                'count' => $count,
                                'percent' => $respondentsCount > 0
                                    ? round(($count / $respondentsCount) * 100, 2)
                                    : 0,
                            ];
                        })->values(),
                    ];
                }

                return [
                    'id' => $question->id,
                    'text' => $question->text,
                    'type' => $question->type,
                    'text_answers' => $survey->responses
                        ->flatMap->answers
                        ->where('question_id', $question->id)
                        ->pluck('text_answer')
                        ->filter()
                        ->values(),
                ];
            })->values(),
        ];
    }
}
