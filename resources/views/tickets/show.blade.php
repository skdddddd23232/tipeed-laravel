@extends('layouts.app')

@section('content')
<div class="topbar">
    <div>
        <h1 class="page-title">{{ $ticket->subject }}</h1>
        <div class="small">{{ $ticket->ticket_id }} · {{ ucfirst($ticket->status) }}</div>
    </div>
    @if(auth()->user()->role === 'admin')
    <form method="POST" action="{{ route('tickets.status', $ticket) }}" style="display:flex;gap:8px;">
        @csrf
        <select class="input" name="status" style="width:auto;">
            <option value="open">Open</option>
            <option value="in_progress">In progress</option>
            <option value="resolved">Resolved</option>
            <option value="closed">Closed</option>
        </select>
        <button class="btn" type="submit">Update status</button>
    </form>
    @endif
</div>
<div class="card" style="padding:18px;">
    @foreach($ticket->messages as $message)
        <div style="padding:12px 0;border-bottom:1px solid rgba(0,0,0,.08)">
            <strong>{{ $message->user?->name ?? strtoupper($message->sender) }}</strong>
            <div class="small">{{ optional($message->created_at)->diffForHumans() }}</div>
            <div>{{ $message->message }}</div>
        </div>
    @endforeach
    <form method="POST" action="{{ route('tickets.reply', $ticket) }}" class="stack" style="margin-top:16px;">
        @csrf
        <textarea class="input" name="message" rows="4" placeholder="Write a reply" required></textarea>
        <button class="btn btn-primary" type="submit">Send reply</button>
    </form>
</div>
@endsection
