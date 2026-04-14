<?php
namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $announcements = Announcement::with('author')->latest('announcement_id')->paginate(12);
        return view('announcements.index', compact('announcements'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'content' => ['required', 'string'],
            'type' => ['nullable', 'string', 'max:50'],
        ]);

        $announcement = Announcement::create($data + ['created_by' => auth()->id()]);
        $notification = Notification::create([
            'title' => $announcement->title,
            'message' => $announcement->content,
            'category' => 'announcement',
            'created_at' => now(),
        ]);

        foreach (User::pluck('userid') as $userId) {
            $notification->users()->attach($userId, ['is_read' => 0]);
        }

        return back()->with('success', 'Announcement created.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();
        return back()->with('success', 'Announcement deleted.');
    }
}
