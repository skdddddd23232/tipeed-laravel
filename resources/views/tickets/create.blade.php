@extends('layouts.app')

@section('content')
<h1 class="page-title">Submit ticket</h1>
<div class="card" style="padding:18px;margin-top:18px;">
<form method="POST" action="{{ route('tickets.store') }}" class="stack">
    @csrf
    <input class="input" name="subject" placeholder="Subject" required>
    <div class="grid grid-2">
        <select class="input" name="category" required>
            <option value="account">Account</option>
            <option value="community">Community</option>
            <option value="technical">Technical</option>
            <option value="general">General</option>
        </select>
        <select class="input" name="priority" required>
            <option value="low">Low</option>
            <option value="medium">Medium</option>
            <option value="high">High</option>
        </select>
    </div>
    <textarea class="input" name="description" rows="6" placeholder="Describe the issue" required></textarea>
    <button class="btn btn-primary" type="submit">Submit</button>
</form>
</div>
@endsection
