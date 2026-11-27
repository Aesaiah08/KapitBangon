<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\EventRequest;
use App\Models\Event;
use App\Services\CmsContentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $search = $request->string('search')->toString();

        $events = Event::query()
            ->with('author')
            ->when(in_array($status, ['upcoming', 'completed', 'cancelled'], true), fn ($q) => $q->where('event_status', $status))
            ->search($search, ['title', 'location', 'description'])
            ->orderByDesc('event_date')
            ->paginate(10)
            ->withQueryString();

        return view('admin.events.index', compact('events', 'status', 'search'));
    }

    public function create(): View
    {
        return view('admin.events.form', [
            'event' => new Event([
                'event_status' => 'upcoming',
                'is_published' => true,
                'event_date' => now()->addDays(7)->setTime(9, 0),
            ]),
        ]);
    }

    public function store(EventRequest $request, CmsContentService $cms): RedirectResponse
    {
        $cms->saveEvent(null, $request->validated(), $request->file('cover_image'), $request->user());

        return redirect()->route('admin.events.index')->with('success', 'Event created successfully.');
    }

    public function edit(Event $event): View
    {
        return view('admin.events.form', compact('event'));
    }

    public function update(EventRequest $request, Event $event, CmsContentService $cms): RedirectResponse
    {
        $cms->saveEvent($event, $request->validated(), $request->file('cover_image'), $request->user());

        return redirect()->route('admin.events.index')->with('success', 'Event updated successfully.');
    }

    public function destroy(Event $event, CmsContentService $cms): RedirectResponse
    {
        $cms->deleteEvent($event);

        return redirect()->route('admin.events.index')->with('success', 'Event deleted.');
    }
}
