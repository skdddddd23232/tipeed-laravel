<?php
namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\CalendarEvent;
use App\Models\Community;
use App\Models\Report;
use App\Models\Thread;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $stats = [
            'users' => User::count(),
            'threads' => Thread::count(),
            'communities' => Community::count(),
            'tickets' => Ticket::count(),
            'reports' => Report::count(),
        ];

        $announcements = Announcement::latest('announcement_id')->take(5)->get();
        $events = CalendarEvent::orderBy('event_date')->take(5)->get();
        $threads = Thread::with('user')->latest('thread_id')->take(6)->get();

        return view('dashboard.index', compact('user', 'stats', 'announcements', 'events', 'threads'));
    }
}
