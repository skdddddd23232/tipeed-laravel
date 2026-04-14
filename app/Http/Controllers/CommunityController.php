<?php
namespace App\Http\Controllers;

use App\Models\Community;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommunityController extends Controller
{
    public function index(): View
    {
        $communities = Community::with('creator')->latest('communities_id')->paginate(12);
        return view('communities.index', compact('communities'));
    }

    public function create(): View
    {
        return view('communities.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'description' => ['nullable', 'string'],
            'category' => ['nullable', 'string', 'max:80'],
            'privacy' => ['required', 'in:public,private'],
            'access_code' => ['nullable', 'string', 'max:50'],
            'cover' => ['nullable', 'image', 'max:5120'],
        ]);

        if ($request->hasFile('cover')) {
            $data['cover_path'] = $request->file('cover')->store('community_files', 'public');
        }

        $community = Community::create($data + [
            'created_by' => auth()->id(),
            'status' => 'approved',
            'approval_status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        $community->members()->attach(auth()->id(), ['role' => 'owner']);

        return redirect()->route('communities.index')->with('success', 'Community created.');
    }

    public function show(Community $community): View
    {
        $community->load(['creator', 'members', 'messages.user']);
        return view('communities.show', compact('community'));
    }

    public function join(Request $request, Community $community): RedirectResponse
    {
        $request->validate(['access_code' => ['nullable', 'string']]);

        if ($community->privacy === 'private' && $community->access_code !== ($request->input('access_code') ?? '')) {
            return back()->withErrors(['access_code' => 'Invalid access code.']);
        }

        $community->members()->syncWithoutDetaching([auth()->id() => ['role' => 'member']]);
        return back()->with('success', 'Joined community.');
    }
}
