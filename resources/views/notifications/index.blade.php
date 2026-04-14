@extends('layouts.app')

@section('content')
<div class="topbar"><h1 class="page-title">Notifications</h1></div>
<div class="grid">
@foreach($notifications as $notification)
    <div class="card" style="padding:18px;display:flex;justify-content:space-between;gap:12px;">
        <div>
            <strong>{{ $notification->title }}</strong>
            <div class="small">{{ ucfirst($notification->category) }} · {{ optional($notification->created_at)->diffForHumans() }}</div>
            <p>{{ $notification->message }}</p>
        </div>
        @if(! $notification->pivot->is_read)
            <form method="POST" action="{{ route('notifications.read', $notification) }}">@csrf<button class="btn" type="submit">Mark read</button></form>
        @endif
    </div>
@endforeach
</div>
<div style="margin-top:18px;">{{ $notifications->links() }}</div>
@endsection
