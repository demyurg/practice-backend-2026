<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Options\StoreQuestionOptionRequest;
use App\Http\Requests\Options\UpdateQuestionOptionRequest;
use App\Http\Resources\QuestionOptionResource;
use App\Http\Responses\ApiResponse;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Services\QuestionService;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

class QuestionOptionController extends Controller
{
    public function __construct(private readonly QuestionService $questionService)
    {
    }

    public function store(StoreQuestionOptionRequest $request, Question $question)
    {
        $this->authorize('update', $question->survey);

        try {
            $option = $this->questionService->createOption(
                $question->load('survey'),
                $request->validated()
            );
        } catch (ConflictHttpException $exception) {
            return ApiResponse::error($exception->getMessage(), 409);
        }

        return ApiResponse::success(
            QuestionOptionResource::make($option),
            'Вариант ответа добавлен.',
            201
        );
    }

    public function update(UpdateQuestionOptionRequest $request, QuestionOption $option)
    {
        $option->load('question.survey');
        $this->authorize('update', $option->question->survey);

        try {
            $option = $this->questionService->updateOption($option, $request->validated());
        } catch (ConflictHttpException $exception) {
            return ApiResponse::error($exception->getMessage(), 409);
        }

        return ApiResponse::success(
            QuestionOptionResource::make($option),
            'Вариант ответа обновлён.'
        );
    }

    public function destroy(QuestionOption $option)
    {
        $option->load('question.survey');
        $this->authorize('update', $option->question->survey);

        try {
            $this->questionService->deleteOption($option);
        } catch (ConflictHttpException $exception) {
            return ApiResponse::error($exception->getMessage(), 409);
        }

        return response()->noContent();
    }
}
