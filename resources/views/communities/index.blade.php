@extends('layouts.app')

@section('content')
<div class="topbar">
    <h1 class="page-title">Communities</h1>
    <a class="btn btn-primary" href="{{ route('communities.create') }}">New community</a>
</div>
<div class="grid grid-3">
@foreach($communities as $community)
    <div class="card" style="overflow:hidden;">
        @if($community->cover_path)
            <img class="cover" src="{{ asset('storage/'.$community->cover_path) }}" alt="">
        @elseif(file_exists(public_path('assets/home2.jpg')))
            <img class="cover" src="{{ asset('assets/home2.jpg') }}" alt="">
        @endif
        <div style="padding:18px;">
            <strong>{{ $community->name }}</strong>
            <div class="small">{{ ucfirst($community->privacy) }} · {{ $community->category }}</div>
            <p>{{ \Illuminate\Support\Str::limit($community->description, 140) }}</p>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <a class="btn" href="{{ route('communities.show', $community) }}">Open</a>
                <form method="POST" action="{{ route('communities.join', $community) }}" style="display:flex;gap:8px;">
                    @csrf
                    @if($community->privacy === 'private')
                        <input class="input" name="access_code" placeholder="Code" style="max-width:120px;">
                    @endif
                    <button class="btn btn-primary" type="submit">Join</button>
                </form>
            </div>
        </div>
    </div>
@endforeach
</div>
<div style="margin-top:18px;">{{ $communities->links() }}</div>
@endsection
