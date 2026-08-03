@extends('layouts.app')
@section('title', 'Academic Setup')
@section('content')
<h4 class="fw-semibold mb-3">Academic Setup</h4>
<ul class="nav nav-tabs mb-3" role="tablist">
<li class="nav-item"><button class="nav-link active"
data-bs-toggle="tab" data-bs-target="#tab-years">Years &
Terms</button></li>
<li class="nav-item"><button class="nav-link"
data-bs-toggle="tab" data-bs-target="#tab-classes">Classes &
Streams</button></li>
<li class="nav-item"><button class="nav-link"
data-bs-toggle="tab" data-bs-target="#tab-subjects">Subjects &
Allocation</button></li>
</ul>
<div class="tab-content">
{{-- Years & Terms --}}
<div class="tab-pane fade show active" id="tab-years">
<div class="row g-3">
<div class="col-md-5">
<div class="card p-3">
<h6 class="fw-semibold">Add Academic Year</h6>
<form action="{{ route('academic.years.store') }}"
method="POST">
@csrf
<div class="mb-2"><label
class="form-label">Name</label><input class="form-control"
name="name" placeholder="2027" required></div>
<div class="mb-2"><label class="form-label">Start
Date</label><input type="date" class="form-control"
name="start_date" required></div>
<div class="mb-2"><label class="form-label">End
Date</label><input type="date" class="form-control"
name="end_date" required></div>
<div class="form-check mb-2"><input class="form-check-input"
type="checkbox" name="is_current" value="1" id="ycur"><label
class="form-check-label" for="ycur">Set as current
year</label></div>
<button class="btn btn-maroon w-100">Save Year</button>
</form>
</div>
<div class="card p-3 mt-3">
<h6 class="fw-semibold">Add Term</h6>
<form action="{{ route('academic.terms.store') }}"
method="POST">
@csrf
<div class="mb-2">
<label class="form-label">Academic Year</label>
<select class="form-select" name="academic_year_id" required>
@foreach ($years as $year)<option value="{{ $year->id }}">{{
        $year->name }}</option>@endforeach
</select>
</div>
<div class="mb-2"><label class="form-label">Term
Name</label><input class="form-control" name="name"
placeholder="Term 1" required></div>
<div class="mb-2"><label class="form-label">Start
Date</label><input type="date" class="form-control"
name="start_date" required></div>
<div class="mb-2"><label class="form-label">End
Date</label><input type="date" class="form-control"
name="end_date" required></div>
<div class="form-check mb-2"><input class="form-check-input"
type="checkbox" name="is_current" value="1" id="tcur"><label
class="form-check-label" for="tcur">Set as current
term</label></div>
<button class="btn btn-maroon w-100">Save Term</button>
</form>
</div>
</div>
<div class="col-md-7">
<div class="card">
<div class="table-responsive">
<table class="table mb-0">
<thead><tr><th>Year</th><th>Term</th><th>Period</th><th>Status</th></tr></thead>
<tbody>
@forelse ($years as $year)
@forelse ($year->terms as $term)
<tr>
<td>{{ $year->name }} {!! $year->is_current ? '<span
    class="badge badge-gold ms-1">Current</span>' : '' !!}</td>
<td>{{ $term->name }}</td>
<td>{{ $term->start_date->format('d M') }} -- {{
        $term->end_date->format('d M Y') }}</td>
<td>{!! $term->is_current ? '<span class="badge
    text-bg-success">Current</span>' : '' !!}</td>
</tr>
@empty
<tr><td>{{ $year->name }}</td><td colspan="3"
class="text-secondary">No terms yet</td></tr>
@endforelse
@empty
<tr><td colspan="4" class="text-center text-secondary py-4">No
academic years yet.</td></tr>
@endforelse
</tbody>
</table>
</div>
</div>
</div>
</div>
</div>
{{-- Classes & Streams --}}
<div class="tab-pane fade" id="tab-classes">
<div class="row g-3">
<div class="col-md-5">
<div class="card p-3">
<h6 class="fw-semibold">Add Class</h6>
<form action="{{ route('academic.classes.store') }}"
method="POST">
@csrf
<div class="mb-2"><label class="form-label">Class
Name</label><input class="form-control" name="name"
placeholder="Standard 8" required></div>
<div class="mb-2"><label class="form-label">Order (for
    sorting)</label><input type="number" class="form-control"
name="level_order" value="1" required></div>
<button class="btn btn-maroon w-100">Save Class</button>
</form>
</div>
<div class="card p-3 mt-3">
<h6 class="fw-semibold">Add Stream</h6>
<form action="{{ route('academic.streams.store') }}"
method="POST">
@csrf
<div class="mb-2">
<label class="form-label">Class</label>
<select class="form-select" name="school_class_id" required>
@foreach ($classes as $class)<option value="{{ $class->id
}}">{{ $class->name }}</option>@endforeach
</select>
</div>
<div class="mb-2"><label class="form-label">Stream
Name</label><input class="form-control" name="name"
placeholder="Stream C" required></div>
<button class="btn btn-maroon w-100">Save Stream</button>
</form>
</div>
</div>
<div class="col-md-7">
<div class="card p-3">
@foreach ($classes as $class)
<div class="mb-2">
<strong>{{ $class->name }}</strong>
@foreach ($class->streams as $stream)
<span class="badge text-bg-light border ms-1">{{ $stream->name
}}</span>
@endforeach
</div>
@endforeach
</div>
</div>
</div>
</div>
{{-- Subjects & Allocation --}}
<div class="tab-pane fade" id="tab-subjects">
<div class="row g-3">
<div class="col-md-5">
<div class="card p-3">
<h6 class="fw-semibold">Add Subject</h6>
<form action="{{ route('academic.subjects.store') }}"
method="POST">
@csrf
<div class="mb-2"><label class="form-label">Subject
Name</label><input class="form-control" name="name"
required></div>
<div class="mb-2"><label class="form-label">Subject
Code</label><input class="form-control" name="code"
required></div>
<button class="btn btn-maroon w-100">Save Subject</button>
</form>
</div>
</div>
<div class="col-md-7">
<div class="card p-3">
<h6 class="fw-semibold">Allocate Subjects to a Class</h6>
@foreach ($classes as $class)
<form action="{{ route('academic.classes.allocate', $class) }}"
method="POST" class="border rounded p-2 mb-2">
@csrf
<div class="fw-semibold mb-1">{{ $class->name }}</div>
<div class="d-flex flex-wrap gap-2 mb-2">
@foreach ($subjects as $subject)
<div class="form-check">
<input class="form-check-input" type="checkbox"
name="subject_ids[]" value="{{ $subject->id }}"
id="subj{{ $subject->id }}_{{ $class->id }}"
{{ $class->subjects->contains($subject->id) ? 'checked' : ''
}}>
<label class="form-check-label" for="subj{{ $subject->id }}_{{
        $class->id }}">{{ $subject->name }}</label>
</div>
@endforeach
</div>
<button class="btn btn-sm btn-gold">Save Allocation</button>
</form>
@endforeach
</div>
</div>
</div>
</div>
</div>
@endsection
