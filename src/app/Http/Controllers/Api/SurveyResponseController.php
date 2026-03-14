<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Responses\StoreSurveyResponseRequest;
use App\Http\Resources\SurveyResource;
use App\Http\Responses\ApiResponse;
use App\Models\Survey;
use App\Services\SurveyResponseService;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

class SurveyResponseController extends Controller
{
    public function __construct(private readonly SurveyResponseService $surveyResponseService)
    {
    }

    public function take(Survey $survey)
    {
        try {
            $survey = $this->surveyResponseService
                ->surveyForTaking($survey)
                ->load(['author', 'questions.options']);
        } catch (ConflictHttpException $exception) {
            return ApiResponse::error($exception->getMessage(), 409);
        }

        return ApiResponse::success(
            SurveyResource::make($survey),
            'Опрос для прохождения получен.'
        );
    }

    public function store(StoreSurveyResponseRequest $request, Survey $survey)
    {
        try {
            $response = $this->surveyResponseService->submit(
                $survey->load('questions.options'),
                $request->user(),
                $request->validated()['answers']
            );
        } catch (ConflictHttpException $exception) {
            return ApiResponse::error($exception->getMessage(), 409);
        }

        return ApiResponse::success([
            'response_id' => $response->id,
            'submitted_at' => $response->submitted_at,
        ], 'Ответы сохранены.', 201);
    }
}
