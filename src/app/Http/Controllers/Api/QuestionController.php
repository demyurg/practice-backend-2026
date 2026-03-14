<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Questions\StoreQuestionRequest;
use App\Http\Requests\Questions\UpdateQuestionRequest;
use App\Http\Resources\QuestionResource;
use App\Http\Responses\ApiResponse;
use App\Models\Question;
use App\Models\Survey;
use App\Services\QuestionService;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

class QuestionController extends Controller
{
    public function __construct(private readonly QuestionService $questionService)
    {
    }

    public function store(StoreQuestionRequest $request, Survey $survey)
    {
        $this->authorize('update', $survey);

        try {
            $question = $this->questionService
                ->create($survey, $request->validated())
                ->load('options');
        } catch (ConflictHttpException $exception) {
            return ApiResponse::error($exception->getMessage(), 409);
        }

        return ApiResponse::success(
            QuestionResource::make($question),
            'Вопрос добавлен.',
            201
        );
    }

    public function update(UpdateQuestionRequest $request, Question $question)
    {
        $this->authorize('update', $question->survey);

        try {
            $question = $this->questionService->update(
                $question->load('survey', 'options'),
                $request->validated()
            );
        } catch (ConflictHttpException $exception) {
            return ApiResponse::error($exception->getMessage(), 409);
        }

        return ApiResponse::success(
            QuestionResource::make($question),
            'Вопрос обновлён.'
        );
    }

    public function destroy(Question $question)
    {
        $this->authorize('update', $question->survey);

        try {
            $this->questionService->delete($question->load('survey'));
        } catch (ConflictHttpException $exception) {
            return ApiResponse::error($exception->getMessage(), 409);
        }

        return response()->noContent();
    }
}
