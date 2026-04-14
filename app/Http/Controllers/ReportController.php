<?php
namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Report;
use App\Models\Thread;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        $query = Report::with('user')->latest('report_id');
        if (auth()->user()->role !== 'admin') {
            $query->where('user_id', auth()->id());
        }
        $reports = $query->paginate(12);
        return view('reports.index', compact('reports'));
    }

    public function create(): View
    {
        return view('reports.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'thread_id' => ['nullable', 'integer'],
            'comment_id' => ['nullable', 'integer'],
            'description' => ['required', 'string'],
        ]);

        $reportedContent = null;
        if (!empty($data['thread_id'])) {
            $reportedContent = Thread::whereKey($data['thread_id'])->value('content');
        }
        if (!empty($data['comment_id'])) {
            $reportedContent = Comment::whereKey($data['comment_id'])->value('content');
        }

        Report::create([
            'report_code' => 'REP-' . strtoupper(Str::random(8)),
            'user_id' => auth()->id(),
            'thread_id' => $data['thread_id'] ?? null,
            'comment_id' => $data['comment_id'] ?? null,
            'reported_content' => $reportedContent,
            'description' => $data['description'],
            'status' => 'pending',
            'created_at' => now(),
        ]);

        return redirect()->route('reports.index')->with('success', 'Report submitted.');
    }

    public function show(Report $report): View
    {
        if (auth()->user()->role !== 'admin' && $report->user_id !== auth()->id()) {
            abort(403);
        }
        return view('reports.show', compact('report'));
    }

    public function resolve(Report $report): RedirectResponse
    {
        abort_if(auth()->user()->role !== 'admin', 403);
        $report->update(['status' => 'resolved']);
        return back()->with('success', 'Report resolved.');
    }

    public function destroy(Report $report): RedirectResponse
    {
        if (auth()->user()->role !== 'admin' && $report->user_id !== auth()->id()) {
            abort(403);
        }
        $report->delete();
        return redirect()->route('reports.index')->with('success', 'Report deleted.');
    }
}
