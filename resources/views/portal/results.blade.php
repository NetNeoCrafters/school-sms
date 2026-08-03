@extends('layouts.app')
@section('title', "My Children's Results")
@section('content')
<h4 class="fw-semibold mb-3">My Children's Results</h4>
@forelse ($results as $studentName => $childResults)
<div class="card mb-3">
<div class="card-header fw-semibold">{{ $studentName }}</div>
<div class="table-responsive">
<table class="table mb-0">
<thead><tr><th>Term</th><th>Total</th><th>Average</th><th>Grade</th><th>Position</th><th
class="text-end">Report Card</th></tr></thead>
<tbody>
@foreach ($childResults as $result)
<tr>
<td>{{ $result->term->name }}</td>
<td>{{ $result->total }}</td>
<td>{{ $result->average }}</td>
<td><span class="badge badge-gold">{{ $result->grade
}}</span></td>
<td>{{ $result->position }}</td>
<td class="text-end">
<a href="{{ route('results.report-card', $result) }}" class="btn
btn-sm btn-outline-secondary">
<i class="bi bi-file-earmark-pdf"></i> Download
</a>
</td>
</tr>
@endforeach
</tbody>
</table>
</div>
</div>
@empty
<div class="alert alert-info">No published results available yet.
Results will appear here once the Head Teacher publishes them.</div>
@endforelse
@endsection
