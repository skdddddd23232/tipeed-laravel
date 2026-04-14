<?php
namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Thread;
use App\Models\ThreadVote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ThreadController extends Controller
{
    public function index(): View
    {
        $threads = Thread::with(['user', 'comments.user'])->latest('thread_id')->paginate(10);
        return view('feed.index', compact('threads'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('feed', 'public');
        }

        Thread::create($data + ['user_id' => auth()->id(), 'created_at' => now()]);
        return back()->with('success', 'Post created.');
    }

    public function vote(Request $request, Thread $thread): RedirectResponse
    {
        $data = $request->validate(['vote' => ['required', 'in:up,down']]);

        ThreadVote::updateOrCreate(
            ['user_id' => auth()->id(), 'thread_id' => $thread->thread_id],
            ['vote' => $data['vote'], 'created_at' => now()]
        );

        return back()->with('success', 'Vote saved.');
    }

    public function comment(Request $request, Thread $thread): RedirectResponse
    {
        $data = $request->validate([
            'content' => ['required', 'string'],
            'parent_id' => ['nullable', 'integer'],
        ]);

        Comment::create($data + [
            'thread_id' => $thread->thread_id,
            'user_id' => auth()->id(),
            'created_at' => now(),
        ]);

        return back()->with('success', 'Comment added.');
    }

    public function destroy(Thread $thread): RedirectResponse
    {
        if ($thread->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
            abort(403);
        }

        $thread->delete();
        return back()->with('success', 'Post deleted.');
    }
}
