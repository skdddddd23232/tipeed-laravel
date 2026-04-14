@extends('layouts.app')

@section('content')
<div class="topbar">
    <div>
        <h1 class="page-title">Calendar</h1>
    </div>
</div>

<div class="card" style="padding:18px;margin-bottom:18px;">
    <form method="POST" action="{{ route('calendar.store') }}" class="stack">
        @csrf
        <input class="input" name="title" placeholder="Event title" required>
        <input class="input" type="datetime-local" name="event_date" required>
        <textarea class="input" name="description" rows="4" placeholder="Description"></textarea>
        <button class="btn btn-primary" type="submit">Create event</button>
    </form>
</div>


<div class="card" style="padding:0;overflow:hidden;">
<table class="table">
    <thead><tr><th>Title</th><th>Date</th><th>Description</th><th></th></tr></thead>
    <tbody>
    @foreach($events as $event)
        <tr>
            <td>{{ $event->title }}</td>
            <td>{{ optional($event->event_date)->format('M d, Y h:i A') }}</td>
            <td>{{ $event->description }}</td>
            <td>
                <form method="POST" action="{{ route('calendar.destroy', $event) }}">
                    @csrf @method('DELETE')
                    <button class="btn" type="submit">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
<div style="margin-top:18px;">{{ $events->links() }}</div>

@endsection
