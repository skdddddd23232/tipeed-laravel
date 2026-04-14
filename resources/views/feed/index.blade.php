@extends('layouts.app')

@section('content')
<div class="topbar"><h1 class="page-title">Community Feed</h1></div>
<div class="card" style="padding:18px;margin-bottom:18px;">
    <form method="POST" action="{{ route('feed.store') }}" enctype="multipart/form-data" class="stack">
        @csrf
        <input class="input" name="title" placeholder="Post title" required>
        <textarea class="input" rows="4" name="content" placeholder="What's happening?" required></textarea>
        <input class="input" type="file" name="image" accept="image/*">
        <button class="btn btn-primary" type="submit">Post</button>
    </form>
</div>

@foreach($threads as $thread)
    <div class="card" style="padding:18px;margin-bottom:16px;">
        <div style="display:flex;justify-content:space-between;gap:12px;">
            <div>
                <strong>{{ $thread->title }}</strong>
                <div class="small">by {{ $thread->user?->name ?? 'Unknown' }} · {{ optional($thread->created_at)->diffForHumans() }}</div>
            </div>
            @if(auth()->id() === $thread->user_id || auth()->user()->role === 'admin')
                <form method="POST" action="{{ route('feed.destroy', $thread) }}">
                    @csrf @method('DELETE')
                    <button class="btn" type="submit">Delete</button>
                </form>
            @endif
        </div>
        <p>{{ $thread->content }}</p>
        @if($thread->image_path)
            <img class="cover" src="{{ asset('storage/'.$thread->image_path) }}" alt="">
        @endif
        <div style="display:flex;gap:8px;align-items:center;margin-top:12px;">
            <form method="POST" action="{{ route('feed.vote', $thread) }}">@csrf<input type="hidden" name="vote" value="up"><button class="btn" type="submit">▲ Up</button></form>
            <form method="POST" action="{{ route('feed.vote', $thread) }}">@csrf<input type="hidden" name="vote" value="down"><button class="btn" type="submit">▼ Down</button></form>
            <span class="badge">Score {{ $thread->score }}</span>
        </div>
        <hr class="sep">
        <form method="POST" action="{{ route('feed.comment', $thread) }}" class="stack">
            @csrf
            <textarea class="input" name="content" rows="2" placeholder="Write a comment"></textarea>
            <button class="btn" type="submit">Add comment</button>
        </form>
        <div style="margin-top:12px;">
            @foreach($thread->comments as $comment)
                <div style="padding:10px 0;border-bottom:1px solid rgba(0,0,0,.08)">
                    <strong>{{ $comment->user?->name }}</strong>
                    <div class="small">{{ optional($comment->created_at)->diffForHumans() }}</div>
                    <div>{{ $comment->content }}</div>
                </div>
            @endforeach
        </div>
    </div>
@endforeach

{{ $threads->links() }}
@endsection
