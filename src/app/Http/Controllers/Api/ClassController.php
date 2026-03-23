<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\DomainConflictException;
use App\Http\Controllers\Controller;
use App\Http\Requests\DanceClass\StoreClassRequest;
use App\Http\Requests\DanceClass\UpdateClassRequest;
use App\Http\Resources\ClassResource;
use App\Models\DanceClass;
use App\Services\ClassConflictService;
use App\Support\ApiResponse;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ClassController extends Controller
{
    use ApiResponse;

    public function __construct(private readonly ClassConflictService $conflictService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $query = DanceClass::query()
            ->with(['hall', 'danceStyle'])
            ->withAvg('reviews', 'rating')
            ->withCount('bookings');

        $this->applyFilters($query, $request);

        $sortBy = $request->input('sort_by', 'class_date');
        $sortDir = $request->input('sort_dir', 'asc');
        $allowedSortBy = ['class_date', 'start_time', 'price', 'created_at'];
        $allowedSortDir = ['asc', 'desc'];

        if (!in_array($sortBy, $allowedSortBy, true)) {
            $sortBy = 'class_date';
        }
        if (!in_array($sortDir, $allowedSortDir, true)) {
            $sortDir = 'asc';
        }

        $classes = $query->orderBy($sortBy, $sortDir)->orderBy('start_time')->paginate($request->integer('per_page', 10));

        return $this->success([
            'items' => ClassResource::collection($classes->getCollection()),
            'pagination' => [
                'current_page' => $classes->currentPage(),
                'last_page' => $classes->lastPage(),
                'per_page' => $classes->perPage(),
                'total' => $classes->total(),
            ],
        ], 'Список занятий.');
    }

    public function search(Request $request): JsonResponse
    {
        return $this->index($request);
    }

    public function scheduleDay(Request $request): JsonResponse
    {
        $date = Carbon::parse($request->input('date', now()->toDateString()))->toDateString();

        $classes = DanceClass::query()
            ->with(['hall', 'danceStyle'])
            ->withAvg('reviews', 'rating')
            ->withCount('bookings')
            ->whereDate('class_date', $date)
            ->orderBy('start_time')
            ->get();

        return $this->success(ClassResource::collection($classes), 'Расписание на день.');
    }

    public function scheduleWeek(Request $request): JsonResponse
    {
        $startDate = Carbon::parse($request->input('start_date', now()->startOfWeek()->toDateString()))->startOfDay();
        $endDate = (clone $startDate)->addDays(6)->endOfDay();

        $classes = DanceClass::query()
            ->with(['hall', 'danceStyle'])
            ->withAvg('reviews', 'rating')
            ->withCount('bookings')
            ->whereBetween('class_date', [$startDate->toDateString(), $endDate->toDateString()])
            ->orderBy('class_date')
            ->orderBy('start_time')
            ->get();

        return $this->success([
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
            'items' => ClassResource::collection($classes),
        ], 'Расписание на неделю.');
    }

    public function store(StoreClassRequest $request): JsonResponse
    {
        $data = $request->validated();

        if ($this->conflictService->hasConflict($data)) {
            Log::warning('Отклонено создание занятия из-за пересечения времени', [
                'hall_id' => $data['hall_id'],
                'class_date' => $data['class_date'],
                'start_time' => $data['start_time'],
                'end_time' => $data['end_time'],
                'actor_id' => $request->user()?->id,
            ]);
            return $this->error('В этом зале уже есть занятие с пересечением по времени на указанную дату.', 409);
        }

        $class = DanceClass::query()->create($data);

        return $this->success(ClassResource::make($class->load(['hall', 'danceStyle'])), 'Занятие создано.', 201);
    }

    public function show(DanceClass $class): JsonResponse
    {
        $class->load(['hall', 'danceStyle'])->loadAvg('reviews', 'rating')->loadCount('bookings');

        return $this->success(ClassResource::make($class), 'Занятие найдено.');
    }

    public function update(UpdateClassRequest $request, DanceClass $class): JsonResponse
    {
        $data = $request->validated();

        if ($this->conflictService->hasConflict($data, $class->id)) {
            Log::warning('Отклонено обновление занятия из-за пересечения времени', [
                'class_id' => $class->id,
                'hall_id' => $data['hall_id'],
                'class_date' => $data['class_date'],
                'start_time' => $data['start_time'],
                'end_time' => $data['end_time'],
                'actor_id' => $request->user()?->id,
            ]);
            return $this->error('В этом зале уже есть занятие с пересечением по времени на указанную дату.', 409);
        }

        $class->update($data);

        return $this->success(ClassResource::make($class->refresh()->load(['hall', 'danceStyle'])), 'Занятие обновлено.');
    }

    public function destroy(DanceClass $class): JsonResponse
    {
        $class->delete();

        return response()->json(null, 204);
    }

    private function applyFilters($query, Request $request): void
    {
        if ($request->filled('dance_style_id')) {
            $query->where('dance_style_id', $request->integer('dance_style_id'));
        }

        if ($request->filled('hall_id')) {
            $query->where('hall_id', $request->integer('hall_id'));
        }

        if ($request->filled('level')) {
            $query->where('level', $request->string('level')->toString());
        }

        if ($request->filled('date_from')) {
            $query->whereDate('class_date', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('class_date', '<=', $request->input('date_to'));
        }

        if ($request->filled('search')) {
            $term = $request->string('search')->toString();
            $query->where(function ($nested) use ($term) {
                $nested->where('title', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%")
                    ->orWhere('instructor_name', 'like', "%{$term}%");
            });
        }
    }
}
