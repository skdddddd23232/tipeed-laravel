@extends('layouts.app')

@section('content')
<div class="topbar">
    <div>
        <h1 class="page-title">{{ $community->name }}</h1>
        <div class="small">{{ ucfirst($community->privacy) }} community · {{ $community->members->count() }} members</div>
    </div>
</div>
<div class="grid grid-2">
    <div class="card" style="padding:18px;">
        <h3 style="margin-top:0;">About</h3>
        <p>{{ $community->description }}</p>
        <h4>Members</h4>
        @foreach($community->members as $member)
            <div class="small">{{ $member->name }} · {{ $member->pivot->role }}</div>
        @endforeach
    </div>
    <div class="card" style="padding:18px;">
        <h3 style="margin-top:0;">Messages</h3>
        @forelse($community->messages as $msg)
            <div style="padding:10px 0;border-bottom:1px solid rgba(0,0,0,.08)">
                <strong>{{ $msg->user?->name }}</strong>
                <div>{{ $msg->message }}</div>
            </div>
        @empty
            <div class="small">No messages yet. Community chat is ready in the database layer.</div>
        @endforelse
    </div>
</div>
@endsection
