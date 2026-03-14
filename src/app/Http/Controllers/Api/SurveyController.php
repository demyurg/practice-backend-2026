<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Surveys\StoreSurveyRequest;
use App\Http\Requests\Surveys\UpdateSurveyRequest;
use App\Http\Resources\SurveyResource;
use App\Http\Responses\ApiResponse;
use App\Models\Survey;
use App\Services\SurveyService;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

class SurveyController extends Controller
{
    public function __construct(private readonly SurveyService $surveyService)
    {
    }

    public function index(Request $request)
    {
        $surveys = Survey::query()
            ->with('author')
            ->visibleTo($request->user())
            ->orderByDesc('created_at')
            ->paginate((int) $request->integer('per_page', 15));

        return ApiResponse::success(
            SurveyResource::collection($surveys->getCollection()),
            'Список опросов получен.',
            200,
            [
                'current_page' => $surveys->currentPage(),
                'per_page' => $surveys->perPage(),
                'total' => $surveys->total(),
                'last_page' => $surveys->lastPage(),
            ]
        );
    }

    public function store(StoreSurveyRequest $request)
    {
        $survey = $this->surveyService->create($request->user(), $request->validated())
            ->load('author');

        return ApiResponse::success(
            SurveyResource::make($survey),
            'Опрос создан.',
            201
        );
    }

    public function show(Request $request, Survey $survey)
    {
        $this->authorize('view', $survey);

        return ApiResponse::success(
            SurveyResource::make($survey->load(['author', 'questions.options'])),
            'Опрос получен.'
        );
    }

    public function update(UpdateSurveyRequest $request, Survey $survey)
    {
        $this->authorize('update', $survey);

        try {
            $survey = $this->surveyService
                ->update($survey, $request->validated())
                ->load('author');
        } catch (ConflictHttpException $exception) {
            return ApiResponse::error($exception->getMessage(), 409);
        }

        return ApiResponse::success(
            SurveyResource::make($survey),
            'Опрос обновлён.'
        );
    }

    public function destroy(Request $request, Survey $survey)
    {
        $this->authorize('delete', $survey);

        try {
            $this->surveyService->delete($survey);
        } catch (ConflictHttpException $exception) {
            return ApiResponse::error($exception->getMessage(), 409);
        }

        return response()->noContent();
    }
}
