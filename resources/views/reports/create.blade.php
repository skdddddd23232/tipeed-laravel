@extends('layouts.app')

@section('content')
<h1 class="page-title">Submit report</h1>
<div class="card" style="padding:18px;margin-top:18px;">
<form method="POST" action="{{ route('reports.store') }}" class="stack">
    @csrf
    <input class="input" name="thread_id" placeholder="Thread ID (optional)">
    <input class="input" name="comment_id" placeholder="Comment ID (optional)">
    <textarea class="input" name="description" rows="6" placeholder="Why are you reporting this?" required></textarea>
    <button class="btn btn-primary" type="submit">Submit report</button>
</form>
</div>
@endsection
