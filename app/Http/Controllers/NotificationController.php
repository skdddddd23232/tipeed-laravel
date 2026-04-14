<?php
namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(): View
    {
        $notifications = auth()->user()->notifications()->latest('notifications.id')->paginate(20);
        return view('notifications.index', compact('notifications'));
    }

    public function markRead(Notification $notification): RedirectResponse
    {
        auth()->user()->notifications()->updateExistingPivot($notification->id, [
            'is_read' => 1,
            'read_at' => now(),
        ]);

        return back()->with('success', 'Notification marked as read.');
    }
}
