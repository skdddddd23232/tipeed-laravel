@extends('layouts.app')

@section('content')
<div class="topbar">
    <div>
        <h1 class="page-title">Announcements</h1>
    </div>
</div>

<div class="card" style="padding:18px;margin-bottom:18px;">
    <form method="POST" action="{{ route('announcements.store') }}" class="stack">
        @csrf
        <input class="input" name="title" placeholder="Announcement title" required>
        <select class="input" name="type">
            <option value="general">General</option>
            <option value="urgent">Urgent</option>
            <option value="event">Event</option>
        </select>
        <textarea class="input" name="content" rows="4" placeholder="Write the announcement..." required></textarea>
        <button class="btn btn-primary" type="submit">Publish</button>
    </form>
</div>


<div class="grid">
@foreach($announcements as $announcement)
    <div class="card" style="padding:18px;">
        <div style="display:flex;justify-content:space-between;gap:12px;">
            <div>
                <strong>{{ $announcement->title }}</strong>
                <div class="small">{{ ucfirst($announcement->type ?? 'general') }} · {{ $announcement->author?->name ?? 'System' }}</div>
            </div>
            <form method="POST" action="{{ route('announcements.destroy', $announcement) }}">
                @csrf @method('DELETE')
                <button class="btn" type="submit">Delete</button>
            </form>
        </div>
        <p>{{ $announcement->content }}</p>
    </div>
@endforeach
</div>
<div style="margin-top:18px;">{{ $announcements->links() }}</div>

@endsection
