<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SurveyResource;
use App\Http\Responses\ApiResponse;
use App\Models\Survey;
use App\Services\SurveyService;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

class SurveyLifecycleController extends Controller
{
    public function __construct(private readonly SurveyService $surveyService)
    {
    }

    public function publish(Survey $survey)
    {
        $this->authorize('update', $survey);

        try {
            $survey = $this->surveyService->publish($survey)->load(['author', 'questions.options']);
        } catch (ConflictHttpException $exception) {
            return ApiResponse::error($exception->getMessage(), 409);
        }

        return ApiResponse::success(
            SurveyResource::make($survey),
            'Опрос опубликован.'
        );
    }

    public function close(Survey $survey)
    {
        $this->authorize('update', $survey);

        try {
            $survey = $this->surveyService->close($survey)->load(['author', 'questions.options']);
        } catch (ConflictHttpException $exception) {
            return ApiResponse::error($exception->getMessage(), 409);
        }

        return ApiResponse::success(
            SurveyResource::make($survey),
            'Опрос закрыт.'
        );
    }
}
