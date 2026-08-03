@extends('layouts.app')
@section('title', 'Results')
@section('content')
@php $role = auth()->user()->role->name; @endphp
<div class="d-flex justify-content-between align-items-center mb-3
flex-wrap gap-2">
<h4 class="fw-semibold mb-0">Results Processing & Approval</h4>
<form method="GET" action="{{ route('results.index') }}"
class="d-flex gap-2">
<select name="term_id" class="form-select"
onchange="this.form.submit()">
@foreach ($terms as $term)
<option value="{{ $term->id }}" {{ $termId == $term->id ?
        'selected' : '' }}>{{ $term->name }} ({{
            $term->academicYear->name ?? '' }})</option>
@endforeach
</select>
</form>
</div>
@if (in_array($role,
        ['super_admin','it_admin','head_teacher']))
<div class="card p-3 mb-3 d-flex flex-row gap-2 align-items-center">
<form action="{{ route('results.process', $termId) }}"
method="POST">
@csrf
<button class="btn btn-maroon"><i class="bi
bi-calculator"></i> Process Results (Auto
    Total/Average/Grade/Position)</button>
</form>
<form action="{{ route('results.publish', $termId) }}"
method="POST">
@csrf
<button class="btn btn-gold"><i class="bi bi-megaphone"></i>
Publish Approved Results</button>
</form>
</div>
@endif
<div class="card">
<div class="table-responsive">
<table class="table table-hover align-middle mb-0">
<thead>
<tr>
<th>Position</th><th>Student</th><th>Class</th><th>Total</th><th>Average</th><th>Grade</th><th>Status</th><th
class="text-end">Actions</th>
</tr>
</thead>
<tbody>
@forelse ($results as $result)
<tr>
<td>{{ $result->position ?? '---' }}</td>
<td>{{ $result->student->full_name }}</td>
<td>{{ $result->student->schoolClass->name ?? '---' }}</td>
<td>{{ $result->total ?? '---' }}</td>
<td>{{ $result->average ?? '---' }}</td>
<td><span class="badge badge-gold">{{ $result->grade ?? '---'
}}</span></td>
<td>
<span class="badge text-bg-{{ $result->status === 'published' ?
        'success' : ($result->status === 'returned' ? 'danger' :
            'secondary') }}">
{{ ucwords(str_replace('_', ' ', $result->status)) }}
</span>
</td>
<td class="text-end">
<a href="{{ route('results.report-card', $result) }}" class="btn
btn-sm btn-outline-secondary" title="Download PDF">
<i class="bi bi-file-earmark-pdf"></i>
</a>
@if (in_array($role, ['class_teacher','assistant_head_teacher'])
    && $result->status === 'under_review')
<button class="btn btn-sm btn-gold" data-bs-toggle="modal"
data-bs-target="#reviewModal{{ $result->id }}">Review</button>
@endif
@if (in_array($role, ['assistant_head_teacher','head_teacher'])
    && $result->status === 'ready_for_approval')
<button class="btn btn-sm btn-maroon" data-bs-toggle="modal"
data-bs-target="#approveModal{{ $result->id }}">Approve</button>
@endif
</td>
</tr>
<!-- Review modal -->
<div class="modal fade" id="reviewModal{{ $result->id }}"
tabindex="-1">
<div class="modal-dialog">
<form action="{{ route('results.review', $result) }}"
method="POST" class="modal-content">
@csrf
<div class="modal-header"><h5 class="modal-title">Review --- {{
        $result->student->full_name }}</h5>
<button type="button" class="btn-close"
data-bs-dismiss="modal"></button></div>
<div class="modal-body">
<label class="form-label">Comment (mandatory)</label>
<textarea name="comment" class="form-control" rows="3"
required></textarea>
</div>
<div class="modal-footer">
<button name="decision" value="returned" class="btn
btn-outline-danger">Return for Correction</button>
<button name="decision" value="approved" class="btn
btn-maroon">Send Forward</button>
</div>
</form>
</div>
</div>
<!-- Approve modal -->
<div class="modal fade" id="approveModal{{ $result->id }}"
tabindex="-1">
<div class="modal-dialog">
<form action="{{ route('results.approve', $result) }}"
method="POST" class="modal-content">
@csrf
<input type="hidden" name="level" value="{{ $role ===
        'head_teacher' ? 3 : 2 }}">
<div class="modal-header"><h5 class="modal-title">Approve --- {{
        $result->student->full_name }}</h5>
<button type="button" class="btn-close"
data-bs-dismiss="modal"></button></div>
<div class="modal-body">
<label class="form-label">Comment (optional)</label>
<textarea name="comment" class="form-control"
rows="3"></textarea>
</div>
<div class="modal-footer">
<button name="decision" value="rejected" class="btn
btn-outline-danger">Reject</button>
<button name="decision" value="approved" class="btn
btn-maroon">Approve</button>
</div>
</form>
</div>
</div>
@empty
<tr><td colspan="8" class="text-center text-secondary py-4">No
results yet for this term. Click "Process Results" above once marks
are entered.</td></tr>
@endforelse
</tbody>
</table>
</div>
<div class="card-footer bg-transparent">{{ $results->links()
}}</div>
</div>
@endsection
