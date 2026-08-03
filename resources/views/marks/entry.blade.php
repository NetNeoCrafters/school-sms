@extends('layouts.app')
@section('title', 'Marks Entry')
@section('content')
<h4 class="fw-semibold mb-3">Marks Entry</h4>
<div class="card p-3 mb-3">
<form method="GET" action="{{ route('marks.entry') }}"
class="row g-2 align-items-end">
<div class="col-md-4">
<label class="form-label">Exam</label>
<select class="form-select" name="exam">
<option value="">-- Select Exam --</option>
@foreach ($exams as $exam)
<option value="{{ $exam->id }}" {{ $examId == $exam->id ?
        'selected' : '' }}>{{ $exam->name }} ({{ $exam->term->name
}})</option>
@endforeach
</select>
</div>
<div class="col-md-3">
<label class="form-label">Class</label>
<select class="form-select" name="school_class_id">
<option value="">-- Select Class --</option>
@foreach ($classes as $class)
<option value="{{ $class->id }}" {{ $classId == $class->id ?
        'selected' : '' }}>{{ $class->name }}</option>
@endforeach
</select>
</div>
<div class="col-md-3">
<label class="form-label">Subject</label>
<select class="form-select" name="subject_id">
<option value="">-- Select Subject --</option>
@foreach ($subjects as $subject)
<option value="{{ $subject->id }}" {{ $subjectId == $subject->id
        ? 'selected' : '' }}>{{ $subject->name }}</option>
@endforeach
</select>
</div>
<div class="col-md-2">
<button class="btn btn-maroon w-100">Load Students</button>
</div>
</form>
</div>
@if ($students->count())
<form action="{{ route('marks.store') }}" method="POST">
@csrf
<input type="hidden" name="exam_id" value="{{ $examId }}">
<input type="hidden" name="subject_id" value="{{ $subjectId
}}">
<div class="card">
<div class="table-responsive">
<table class="table align-middle mb-0">
<thead><tr><th>Admission No.</th><th>Student Name</th><th
style="width:160px;">Score (0--100)</th></tr></thead>
<tbody>
@foreach ($students as $student)
<tr>
<td>{{ $student->admission_no }}</td>
<td>{{ $student->full_name }}</td>
<td>
<input type="number" step="0.01" min="0" max="100"
class="form-control"
name="scores[{{ $student->id }}]"
value="{{ $existingMarks[$student->id] ?? '' }}">
</td>
</tr>
@endforeach
</tbody>
</table>
</div>
<div class="card-footer bg-transparent text-end">
<button class="btn btn-maroon"><i class="bi bi-save"></i> Save
Marks</button>
</div>
</div>
</form>
@elseif ($examId || $classId || $subjectId)
<div class="alert alert-warning">No active students found for this
selection, or the selection is incomplete.</div>
@endif
@endsection
