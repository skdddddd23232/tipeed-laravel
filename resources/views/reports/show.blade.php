@extends('layouts.app')

@section('content')
<div class="topbar">
    <div>
        <h1 class="page-title">{{ $report->report_code }}</h1>
        <div class="small">{{ ucfirst($report->status) }}</div>
    </div>
    @if(auth()->user()->role === 'admin')
    <form method="POST" action="{{ route('reports.resolve', $report) }}">
        @csrf
        <button class="btn btn-success" type="submit">Mark resolved</button>
    </form>
    @endif
</div>
<div class="card" style="padding:18px;">
    <div class="small">Reported content</div>
    <p>{{ $report->reported_content }}</p>
    <div class="small">Reason</div>
    <p>{{ $report->description }}</p>
</div>
@endsection
