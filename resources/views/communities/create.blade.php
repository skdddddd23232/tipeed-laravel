@extends('layouts.app')

@section('content')
<h1 class="page-title">Create community</h1>
<div class="card" style="padding:18px;margin-top:18px;">
    <form method="POST" action="{{ route('communities.store') }}" enctype="multipart/form-data" class="stack">
        @csrf
        <input class="input" name="name" placeholder="Community name" required>
        <input class="input" name="category" placeholder="Category">
        <select class="input" name="privacy" required>
            <option value="public">Public</option>
            <option value="private">Private</option>
        </select>
        <input class="input" name="access_code" placeholder="Access code for private communities">
        <textarea class="input" rows="5" name="description" placeholder="Description"></textarea>
        <input class="input" type="file" name="cover" accept="image/*">
        <button class="btn btn-primary" type="submit">Create</button>
    </form>
</div>
@endsection
