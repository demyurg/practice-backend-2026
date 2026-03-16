<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Survey;
use Illuminate\Http\Request;

/**
 * @OA\Tag(name="Analytics", description="Analytics operations")
 */
class AnalyticsController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/analytics/popular",
     *     summary="Get most popular surveys",
     *     tags={"Analytics"},
     *     @OA\Response(response=200, description="List of popular surveys")
     * )
     */
    public function popular()
    {
        $popular = Survey::withCount('votes')
            ->orderBy('votes_count', 'desc')
            ->take(5)
            ->get()
            ->map(function ($survey) {
                return [
                    'id' => $survey->id,
                    'title' => $survey->title,
                    'total_votes' => $survey->votes_count,
                    'created_by' => $survey->creator->name
                ];
            });

        return response()->json($popular);
    }

    /**
     * @OA\Get(
     *     path="/api/analytics/user-activity",
     *     summary="Get current user activity",
     *     tags={"Analytics"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(response=200, description="User activity statistics")
     * )
     */
    public function userActivity(Request $request)
    {
        $user = $request->user();
        
        $stats = [
            'total_surveys_created' => $user->surveys()->count(),
            'total_votes_cast' => $user->votes()->count(),
            'recent_activity' => [
                'created_surveys' => $user->surveys()
                    ->latest()
                    ->take(3)
                    ->get(['id', 'title', 'created_at']),
                'voted_in' => $user->votes()
                    ->with('survey:id,title')
                    ->latest()
                    ->take(5)
                    ->get()
                    ->map(function ($vote) {
                        return [
                            'survey_id' => $vote->survey_id,
                            'survey_title' => $vote->survey->title,
                            'voted_at' => $vote->created_at
                        ];
                    })
            ]
        ];

        return response()->json($stats);
    }
}