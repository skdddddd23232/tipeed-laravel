@extends('layouts.app')

@section('content')
<div class="topbar">
    <div>
        <h1 class="page-title">{{ $chat->group_name }}</h1>
        <div class="small">{{ $chat->course?->course_code }} · Invite code {{ $chat->invite_code }}</div>
    </div>
</div>
<div class="grid grid-2">
    <div class="card" style="padding:18px;">
        <h3 style="margin-top:0;">Messages</h3>
        <div style="max-height:520px;overflow:auto;">
        @foreach($chat->messages as $message)
            <div style="padding:12px 0;border-bottom:1px solid rgba(0,0,0,.08)">
                <strong>{{ $message->user?->name }}</strong>
                <div class="small">{{ optional($message->created_at)->diffForHumans() }}</div>
                @if($message->message)<div>{{ $message->message }}</div>@endif
                @if($message->file_path)<div><a href="{{ asset('storage/'.$message->file_path) }}" target="_blank">Attachment</a></div>@endif
            </div>
        @endforeach
        </div>
        <form method="POST" action="{{ route('course-chats.message', $chat) }}" enctype="multipart/form-data" class="stack" style="margin-top:16px;">
            @csrf
            <textarea class="input" name="message" rows="3" placeholder="Write a message"></textarea>
            <input class="input" type="file" name="file">
            <button class="btn btn-primary" type="submit">Send</button>
        </form>
    </div>
    <div class="card" style="padding:18px;">
        <h3 style="margin-top:0;">Members</h3>
        @foreach($chat->members as $member)
            <div class="small">{{ $member->name }} · {{ $member->pivot->role }}</div>
        @endforeach
    </div>
</div>
@endsection
