@extends('layouts.app')

@section('content')
<div class="topbar"><h1 class="page-title">Course Chats</h1></div>
@if(in_array(auth()->user()->role, ['faculty','admin']))
<div class="card" style="padding:18px;margin-bottom:18px;">
    <form method="POST" action="{{ route('course-chats.store') }}" class="stack">
        @csrf
        <select class="input" name="course_id" required>
            @foreach($courses as $course)
                <option value="{{ $course->course_id }}">{{ $course->course_code }} · {{ $course->course_name }}</option>
            @endforeach
        </select>
        <div class="grid grid-2">
            <input class="input" name="group_name" placeholder="Group name" required>
            <input class="input" name="class_section" placeholder="Class section">
        </div>
        <textarea class="input" name="description" rows="3" placeholder="Description"></textarea>
        <button class="btn btn-primary" type="submit">Create chat</button>
    </form>
</div>
@endif
<div class="grid grid-2">
@foreach($chats as $chat)
    <div class="card" style="padding:18px;">
        <strong>{{ $chat->group_name }}</strong>
        <div class="small">{{ $chat->course?->course_code }} · {{ $chat->class_section }}</div>
        <p>{{ $chat->description }}</p>
        <a class="btn" href="{{ route('course-chats.show', $chat) }}">Open</a>
    </div>
@endforeach
</div>
<div style="margin-top:18px;">{{ $chats->links() }}</div>
@endsection
