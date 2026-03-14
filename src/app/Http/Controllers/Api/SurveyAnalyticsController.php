<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Responses\ApiResponse;
use App\Models\Survey;
use App\Services\SurveyAnalyticsService;

class SurveyAnalyticsController extends Controller
{
    public function __construct(private readonly SurveyAnalyticsService $surveyAnalyticsService)
    {
    }

    public function results(Survey $survey)
    {
        $this->authorize('update', $survey);

        return ApiResponse::success(
            $this->surveyAnalyticsService->build($survey),
            'Аналитика по опросу получена.'
        );
    }

    public function export(Survey $survey)
    {
        $this->authorize('update', $survey);

        return response()->json(
            $this->surveyAnalyticsService->build($survey),
            200,
            [
                'Content-Disposition' => 'attachment; filename="survey-'.$survey->id.'-results.json"',
            ]
        );
    }
}
