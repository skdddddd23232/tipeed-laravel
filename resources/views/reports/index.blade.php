@extends('layouts.app')

@section('content')
<div class="topbar">
    <h1 class="page-title">Reports</h1>
    <a class="btn btn-primary" href="{{ route('reports.create') }}">Submit report</a>
</div>
<div class="card" style="padding:0;overflow:hidden;">
<table class="table">
<thead><tr><th>Code</th><th>Status</th><th>Reporter</th><th>Created</th><th></th></tr></thead>
<tbody>
@foreach($reports as $report)
<tr>
    <td>{{ $report->report_code }}</td>
    <td><span class="badge">{{ ucfirst($report->status) }}</span></td>
    <td>{{ $report->user?->name }}</td>
    <td>{{ optional($report->created_at)->format('M d, Y') }}</td>
    <td><a class="btn" href="{{ route('reports.show', $report) }}">Open</a></td>
</tr>
@endforeach
</tbody>
</table>
</div>
<div style="margin-top:18px;">{{ $reports->links() }}</div>
@endsection
