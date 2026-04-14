@extends('layouts.app')

@section('content')
<div class="topbar">
    <div>
        <h1 class="page-title">Welcome back, {{ $user->first_name }}</h1>
        <div class="small">Your Laravel rebuild of the original TiPeed system.</div>
    </div>
</div>

<div class="grid grid-3">
    <div class="card kpi"><div class="small">Users</div><div class="num">{{ $stats['users'] }}</div></div>
    <div class="card kpi"><div class="small">Threads</div><div class="num">{{ $stats['threads'] }}</div></div>
    <div class="card kpi"><div class="small">Communities</div><div class="num">{{ $stats['communities'] }}</div></div>
    <div class="card kpi"><div class="small">Tickets</div><div class="num">{{ $stats['tickets'] }}</div></div>
    <div class="card kpi"><div class="small">Reports</div><div class="num">{{ $stats['reports'] }}</div></div>
</div>

<div class="grid grid-2" style="margin-top:20px;">
    <div class="card" style="padding:18px;">
        <h3 style="margin-top:0;">Latest announcements</h3>
        @forelse($announcements as $item)
            <div style="padding:12px 0;border-bottom:1px solid rgba(0,0,0,.08)">
                <strong>{{ $item->title }}</strong>
                <div class="small">{{ $item->content }}</div>
            </div>
        @empty
            <div class="small">No announcements yet.</div>
        @endforelse
    </div>
    <div class="card" style="padding:18px;">
        <h3 style="margin-top:0;">Upcoming events</h3>
        @forelse($events as $event)
            <div style="padding:12px 0;border-bottom:1px solid rgba(0,0,0,.08)">
                <strong>{{ $event->title }}</strong>
                <div class="small">{{ optional($event->event_date)->format('M d, Y h:i A') }}</div>
            </div>
        @empty
            <div class="small">No events yet.</div>
        @endforelse
    </div>
</div>

<div class="card" style="padding:18px;margin-top:20px;">
    <h3 style="margin-top:0;">Recent feed posts</h3>
    @forelse($threads as $thread)
        <div style="padding:14px 0;border-bottom:1px solid rgba(0,0,0,.08)">
            <strong>{{ $thread->title }}</strong>
            <div class="small">by {{ $thread->user?->name ?? 'Unknown' }}</div>
            <p>{{ \Illuminate\Support\Str::limit($thread->content, 180) }}</p>
        </div>
    @empty
        <div class="small">No posts yet.</div>
    @endforelse
</div>
@endsection
