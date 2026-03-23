<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Hall\StoreHallRequest;
use App\Http\Requests\Hall\UpdateHallRequest;
use App\Http\Resources\HallResource;
use App\Models\Hall;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HallController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $sortBy = $request->input('sort_by', 'created_at');
        $sortDir = $request->input('sort_dir', 'desc');
        $allowedSortBy = ['name', 'capacity', 'created_at'];
        $allowedSortDir = ['asc', 'desc'];

        if (!in_array($sortBy, $allowedSortBy, true)) {
            $sortBy = 'created_at';
        }
        if (!in_array($sortDir, $allowedSortDir, true)) {
            $sortDir = 'desc';
        }

        $halls = Hall::query()->orderBy($sortBy, $sortDir)->paginate($request->integer('per_page', 10));

        return $this->success([
            'items' => HallResource::collection($halls->getCollection()),
            'pagination' => [
                'current_page' => $halls->currentPage(),
                'last_page' => $halls->lastPage(),
                'per_page' => $halls->perPage(),
                'total' => $halls->total(),
            ],
        ], 'Список залов.');
    }

    public function store(StoreHallRequest $request): JsonResponse
    {
        $hall = Hall::query()->create($request->validated());

        return $this->success(HallResource::make($hall), 'Зал создан.', 201);
    }

    public function show(Hall $hall): JsonResponse
    {
        return $this->success(HallResource::make($hall), 'Зал найден.');
    }

    public function update(UpdateHallRequest $request, Hall $hall): JsonResponse
    {
        $hall->update($request->validated());

        return $this->success(HallResource::make($hall->refresh()), 'Зал обновлен.');
    }

    public function destroy(Hall $hall): JsonResponse
    {
        $hall->delete();

        return response()->json(null, 204);
    }
}
