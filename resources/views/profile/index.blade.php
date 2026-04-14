@extends('layouts.app')

@section('content')
<div class="topbar"><h1 class="page-title">Profile</h1></div>
<div class="grid grid-2">
    <div class="card" style="padding:18px;">
        <h3 style="margin-top:0;">Profile details</h3>
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="stack">
            @csrf @method('PUT')
            @if($user->profile_image)
                <img class="cover" src="{{ asset('storage/'.$user->profile_image) }}" alt="" style="max-width:160px;">
            @endif
            <div class="grid grid-2">
                <input class="input" name="first_name" value="{{ old('first_name', $user->first_name) }}" required>
                <input class="input" name="last_name" value="{{ old('last_name', $user->last_name) }}" required>
            </div>
            <input class="input" type="email" name="email" value="{{ old('email', $user->email) }}" required>
            <input class="input" type="number" name="year_level" value="{{ old('year_level', $user->year_level) }}">
            <input class="input" type="file" name="profile_image" accept="image/*">
            <button class="btn btn-primary" type="submit">Save profile</button>
        </form>
    </div>
    <div class="card" style="padding:18px;">
        <h3 style="margin-top:0;">Change password</h3>
        <form method="POST" action="{{ route('profile.password') }}" class="stack">
            @csrf @method('PUT')
            <input class="input" type="password" name="current_password" placeholder="Current password" required>
            <input class="input" type="password" name="password" placeholder="New password" required>
            <input class="input" type="password" name="password_confirmation" placeholder="Confirm password" required>
            <button class="btn btn-primary" type="submit">Update password</button>
        </form>
        <hr class="sep">
        <div class="grid grid-3">
            <div class="card kpi"><div class="small">Posts</div><div class="num">{{ $user->threads_count }}</div></div>
            <div class="card kpi"><div class="small">Communities</div><div class="num">{{ $user->communities_count }}</div></div>
            <div class="card kpi"><div class="small">Tickets</div><div class="num">{{ $user->tickets_count }}</div></div>
        </div>
    </div>
</div>
@endsection
