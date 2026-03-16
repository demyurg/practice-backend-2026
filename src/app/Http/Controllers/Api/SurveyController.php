<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Survey;
use App\Models\Vote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

/**
 * @OA\Tag(name="Surveys", description="Survey operations")
 */
class SurveyController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api')->except(['index', 'show', 'results']);
    }

    /**
     * @OA\Get(
     *     path="/api/surveys",
     *     summary="List all surveys",
     *     tags={"Surveys"},
     *     @OA\Response(response=200, description="List of surveys")
     * )
     */
    public function index()
    {
        $surveys = Survey::with('creator')
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($survey) {
                return [
                    'id' => $survey->id,
                    'title' => $survey->title,
                    'description' => $survey->description,
                    'options' => $survey->options,
                    'created_by' => $survey->creator->name,
                    'created_at' => $survey->created_at,
                    'expires_at' => $survey->expires_at,
                    'total_votes' => $survey->votes()->count()
                ];
            });

        return response()->json($surveys);
    }

    /**
     * @OA\Post(
     *     path="/api/surveys",
     *     summary="Create a new survey",
     *     tags={"Surveys"},
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"title","options"},
     *             @OA\Property(property="title", type="string", example="Favorite Color"),
     *             @OA\Property(property="description", type="string", example="What is your favorite color?"),
     *             @OA\Property(property="options", type="array", @OA\Items(type="string"), example={"Red","Blue","Green"}),
     *             @OA\Property(property="expires_at", type="string", format="date", example="2024-12-31")
     *         )
     *     ),
     *     @OA\Response(response=201, description="Survey created"),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'options' => 'required|array|min:2|max:10',
            'options.*' => 'required|string|max:100',
            'expires_at' => 'nullable|date|after:today'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $survey = Survey::create([
            'title' => $request->title,
            'description' => $request->description,
            'options' => $request->options,
            'created_by' => Auth::id(),
            'expires_at' => $request->expires_at
        ]);

        return response()->json([
            'message' => 'Survey created successfully',
            'survey' => $survey->load('creator')
        ], 201);
    }

    /**
     * @OA\Get(
     *     path="/api/surveys/{id}",
     *     summary="Get survey details",
     *     tags={"Surveys"},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Survey details"),
     *     @OA\Response(response=404, description="Survey not found")
     * )
     */
    public function show($id)
    {
        $survey = Survey::with('creator')->findOrFail($id);
        
        return response()->json([
            'id' => $survey->id,
            'title' => $survey->title,
            'description' => $survey->description,
            'options' => $survey->options,
            'created_by' => $survey->creator->name,
            'created_at' => $survey->created_at,
            'expires_at' => $survey->expires_at,
            'is_active' => $survey->is_active,
            'total_votes' => $survey->votes()->count()
        ]);
    }

    /**
     * @OA\Put(
     *     path="/api/surveys/{id}",
     *     summary="Update a survey",
     *     tags={"Surveys"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(@OA\JsonContent(
     *         @OA\Property(property="title", type="string"),
     *         @OA\Property(property="description", type="string"),
     *         @OA\Property(property="is_active", type="boolean")
     *     )),
     *     @OA\Response(response=200, description="Survey updated"),
     *     @OA\Response(response=403, description="Unauthorized"),
     *     @OA\Response(response=404, description="Survey not found")
     * )
     */
    public function update(Request $request, $id)
    {
        $survey = Survey::findOrFail($id);

        if ($survey->created_by !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $survey->update($request->only(['title', 'description', 'is_active']));

        return response()->json([
            'message' => 'Survey updated successfully',
            'survey' => $survey
        ]);
    }

    /**
     * @OA\Delete(
     *     path="/api/surveys/{id}",
     *     summary="Delete a survey",
     *     tags={"Surveys"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Survey deleted"),
     *     @OA\Response(response=403, description="Unauthorized"),
     *     @OA\Response(response=404, description="Survey not found")
     * )
     */
    public function destroy($id)
    {
        $survey = Survey::findOrFail($id);

        if ($survey->created_by !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $survey->delete();

        return response()->json(['message' => 'Survey deleted successfully']);
    }

    /**
     * @OA\Post(
     *     path="/api/surveys/{id}/vote",
     *     summary="Vote in a survey",
     *     tags={"Surveys"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"option_index"},
     *             @OA\Property(property="option_index", type="integer", example=0)
     *         )
     *     ),
     *     @OA\Response(response=200, description="Vote recorded"),
     *     @OA\Response(response=400, description="Already voted or survey closed"),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function vote(Request $request, $id)
    {
        $survey = Survey::findOrFail($id);

        // Проверяем активность опроса
        if (!$survey->is_active) {
            return response()->json(['error' => 'This survey is not active'], 400);
        }

        if ($survey->expires_at && $survey->expires_at->isPast()) {
            return response()->json(['error' => 'This survey has expired'], 400);
        }

        // Проверяем, голосовал ли пользователь ранее
        $existingVote = Vote::where('survey_id', $id)
            ->where('user_id', Auth::id())
            ->first();

        if ($existingVote) {
            return response()->json(['error' => 'You have already voted in this survey'], 400);
        }

        $validator = Validator::make($request->all(), [
            'option_index' => 'required|integer|min:0|max:' . (count($survey->options) - 1)
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $vote = Vote::create([
            'survey_id' => $id,
            'user_id' => Auth::id(),
            'option_index' => $request->option_index
        ]);

        return response()->json([
            'message' => 'Vote recorded successfully',
            'vote' => $vote
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/surveys/{id}/results",
     *     summary="Get survey results",
     *     tags={"Surveys"},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Survey results with statistics"),
     *     @OA\Response(response=404, description="Survey not found")
     * )
     */
    public function results($id)
    {
        $survey = Survey::findOrFail($id);
        
        return response()->json([
            'survey_title' => $survey->title,
            'results' => $survey->results
        ]);
    }
}
