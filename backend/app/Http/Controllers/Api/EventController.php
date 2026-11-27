<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\EventRequest;
use App\Http\Resources\EventResource;
use App\Models\Event;
use App\Services\CmsContentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class EventController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = min(max((int) $request->integer('per_page', 9), 1), 50);
        $filter = $request->string('filter')->toString();
        $status = $request->string('status')->toString();

        $query = Event::query()
            ->with('author')
            ->published()
            ->search($request->string('search'), ['title', 'description', 'location']);

        if ($filter === 'upcoming') {
            $query->where('event_status', Event::STATUS_UPCOMING)
                ->where('event_date', '>=', now()->startOfDay())
                ->orderBy('event_date');
        } elseif ($filter === 'past') {
            $query->where(function ($q) {
                $q->where('event_status', Event::STATUS_COMPLETED)
                    ->orWhere('event_date', '<', now()->startOfDay());
            })->orderByDesc('event_date');
        } elseif (in_array($status, ['upcoming', 'completed', 'cancelled'], true)) {
            $query->where('event_status', $status)->orderBy('event_date');
        } else {
            $query->orderBy('event_date');
        }

        return EventResource::collection($query->paginate($perPage));
    }

    public function adminIndex(Request $request): AnonymousResourceCollection
    {
        $perPage = min(max((int) $request->integer('per_page', 15), 1), 50);
        $status = $request->string('status')->toString();

        $events = Event::query()
            ->with('author')
            ->when(in_array($status, ['upcoming', 'completed', 'cancelled'], true), fn ($q) => $q->where('event_status', $status))
            ->search($request->string('search'), ['title', 'location', 'description'])
            ->orderByDesc('event_date')
            ->paginate($perPage);

        return EventResource::collection($events);
    }

    public function show(int $id): EventResource
    {
        $event = Event::query()
            ->with('author')
            ->published()
            ->findOrFail($id);

        return new EventResource($event);
    }

    public function store(EventRequest $request, CmsContentService $cms): JsonResponse
    {
        $event = $cms->saveEvent(null, $request->validated(), $request->file('cover_image'), $request->user());

        return (new EventResource($event))
            ->response()
            ->setStatusCode(201);
    }

    public function update(EventRequest $request, int $id, CmsContentService $cms): EventResource
    {
        $event = Event::query()->findOrFail($id);
        $updated = $cms->saveEvent($event, $request->validated(), $request->file('cover_image'), $request->user());

        return new EventResource($updated);
    }

    public function destroy(int $id, CmsContentService $cms): JsonResponse
    {
        $event = Event::query()->findOrFail($id);
        $cms->deleteEvent($event);

        return response()->json(['message' => 'Event deleted successfully.']);
    }
}
