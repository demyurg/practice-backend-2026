<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DanceStyle\StoreDanceStyleRequest;
use App\Http\Requests\DanceStyle\UpdateDanceStyleRequest;
use App\Http\Resources\DanceStyleResource;
use App\Models\DanceStyle;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DanceStyleController extends Controller
{
    use ApiResponse;

    public function index(Request $request): JsonResponse
    {
        $sortBy = $request->input('sort_by', 'created_at');
        $sortDir = $request->input('sort_dir', 'desc');
        $allowedSortBy = ['name', 'created_at'];
        $allowedSortDir = ['asc', 'desc'];

        if (!in_array($sortBy, $allowedSortBy, true)) {
            $sortBy = 'created_at';
        }
        if (!in_array($sortDir, $allowedSortDir, true)) {
            $sortDir = 'desc';
        }

        $styles = DanceStyle::query()->orderBy($sortBy, $sortDir)->paginate($request->integer('per_page', 10));

        return $this->success([
            'items' => DanceStyleResource::collection($styles->getCollection()),
            'pagination' => [
                'current_page' => $styles->currentPage(),
                'last_page' => $styles->lastPage(),
                'per_page' => $styles->perPage(),
                'total' => $styles->total(),
            ],
        ], 'Список танцевальных стилей.');
    }

    public function store(StoreDanceStyleRequest $request): JsonResponse
    {
        $style = DanceStyle::query()->create($request->validated());

        return $this->success(DanceStyleResource::make($style), 'Стиль создан.', 201);
    }

    public function show(DanceStyle $danceStyle): JsonResponse
    {
        return $this->success(DanceStyleResource::make($danceStyle), 'Стиль найден.');
    }

    public function update(UpdateDanceStyleRequest $request, DanceStyle $danceStyle): JsonResponse
    {
        $danceStyle->update($request->validated());

        return $this->success(DanceStyleResource::make($danceStyle->refresh()), 'Стиль обновлен.');
    }

    public function destroy(DanceStyle $danceStyle): JsonResponse
    {
        $danceStyle->delete();

        return response()->json(null, 204);
    }
}
