<?php
namespace App\Http\Controllers;

use App\Models\CalendarEvent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CalendarController extends Controller
{
    public function index(): View
    {
        $events = CalendarEvent::with('author')->orderBy('event_date')->paginate(20);
        return view('calendar.index', compact('events'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string'],
            'event_date' => ['required', 'date'],
        ]);

        CalendarEvent::create($data + ['created_by' => auth()->id()]);
        return back()->with('success', 'Event created.');
    }

    public function destroy(CalendarEvent $calendar): RedirectResponse
    {
        $calendar->delete();
        return back()->with('success', 'Event deleted.');
    }
}
