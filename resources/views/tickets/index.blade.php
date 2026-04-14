@extends('layouts.app')

@section('content')
<div class="topbar">
    <h1 class="page-title">Tickets</h1>
    <a class="btn btn-primary" href="{{ route('tickets.create') }}">New ticket</a>
</div>
<div class="card" style="padding:0;overflow:hidden;">
<table class="table">
    <thead><tr><th>ID</th><th>Subject</th><th>Priority</th><th>Status</th><th>User</th><th></th></tr></thead>
    <tbody>
    @foreach($tickets as $ticket)
    <tr>
        <td>{{ $ticket->ticket_id }}</td>
        <td>{{ $ticket->subject }}</td>
        <td><span class="badge">{{ ucfirst($ticket->priority) }}</span></td>
        <td><span class="badge">{{ ucfirst(str_replace('_',' ', $ticket->status)) }}</span></td>
        <td>{{ $ticket->user?->name }}</td>
        <td><a class="btn" href="{{ route('tickets.show', $ticket) }}">Open</a></td>
    </tr>
    @endforeach
    </tbody>
</table>
</div>
<div style="margin-top:18px;">{{ $tickets->links() }}</div>
@endsection
