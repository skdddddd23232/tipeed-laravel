<?php
namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\Course;
use App\Models\CourseChat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $chats = CourseChat::with(['course', 'faculty'])
            ->when($user->role !== 'admin', function ($q) use ($user) {
                $q->where('faculty_id', $user->userid)
                  ->orWhereHas('members', fn ($m) => $m->where('users.userid', $user->userid));
            })
            ->latest('chat_id')
            ->paginate(12);

        $courses = Course::orderBy('course_code')->get();

        return view('course_chats.index', compact('chats', 'courses'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_if(! in_array(auth()->user()->role, ['faculty', 'admin'], true), 403);

        $data = $request->validate([
            'course_id' => ['required', 'integer', 'exists:courses,course_id'],
            'group_name' => ['required', 'string', 'max:180'],
            'class_section' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
        ]);

        $chat = CourseChat::create($data + [
            'faculty_id' => auth()->id(),
            'invite_code' => strtoupper(Str::random(8)),
            'is_coadmin_allowed' => 1,
            'is_approval_allowed' => 1,
            'is_student_addition_allowed' => 1,
        ]);

        $chat->members()->attach(auth()->id(), ['role' => 'faculty']);

        return redirect()->route('course-chats.show', $chat)->with('success', 'Course chat created.');
    }

    public function show(CourseChat $chat): View
    {
        $chat->load(['course', 'faculty', 'members', 'messages.user']);
        return view('course_chats.show', compact('chat'));
    }

    public function message(Request $request, CourseChat $chat): RedirectResponse
    {
        $data = $request->validate([
            'message' => ['nullable', 'string'],
            'file' => ['nullable', 'file', 'max:15360'],
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('chat_files', 'public');
        }

        if (blank($data['message'] ?? '') && ! $filePath) {
            return back()->withErrors(['message' => 'Write a message or attach a file.']);
        }

        ChatMessage::create([
            'chat_id' => $chat->chat_id,
            'user_id' => auth()->id(),
            'message' => $data['message'] ?? null,
            'file_path' => $filePath,
            'created_at' => now(),
        ]);

        return back()->with('success', 'Message sent.');
    }
}
