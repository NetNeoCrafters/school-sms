@extends('layouts.app')
@section('title', 'Exams')
@section('content')
<div class="row g-3">
<div class="col-md-4">
<div class="card p-3 mb-3">
<h6 class="fw-semibold">Add Exam Category</h6>
<form action="{{ route('exams.categories.store') }}"
method="POST">
@csrf
<div class="mb-2"><label
class="form-label">Name</label><input class="form-control"
name="name" placeholder="Mid-Term" required></div>
<div class="mb-2"><label class="form-label">Weight
(%)</label><input type="number" class="form-control"
name="weight_percent" value="100" required></div>
<button class="btn btn-maroon w-100">Save Category</button>
</form>
</div>
<div class="card p-3">
<h6 class="fw-semibold">Create Exam</h6>
<form action="{{ route('exams.store') }}" method="POST">
@csrf
<div class="mb-2"><label class="form-label">Exam
Name</label><input class="form-control" name="name"
placeholder="Term 1 Mid-Term Exam" required></div>
<div class="mb-2">
<label class="form-label">Category</label>
<select class="form-select" name="exam_category_id" required>
@foreach ($categories as $cat)<option value="{{ $cat->id }}">{{
        $cat->name }}</option>@endforeach
</select>
</div>
<div class="mb-2">
<label class="form-label">Academic Year</label>
<select class="form-select" name="academic_year_id" required>
@foreach ($years as $year)<option value="{{ $year->id }}" {{
        $year->is_current ? 'selected' : '' }}>{{ $year->name
}}</option>@endforeach
</select>
</div>
<div class="mb-2">
<label class="form-label">Term</label>
<select class="form-select" name="term_id" required>
@foreach ($terms as $term)<option value="{{ $term->id }}" {{
        $term->is_current ? 'selected' : '' }}>{{ $term->name }} ({{
            $term->academicYear->name }})</option>@endforeach
</select>
</div>
<div class="mb-2"><label class="form-label">Exam
Date</label><input type="date" class="form-control"
name="exam_date"></div>
<button class="btn btn-maroon w-100">Create Exam</button>
</form>
</div>
</div>
<div class="col-md-8">
<div class="card">
<div class="table-responsive">
<table class="table table-hover mb-0">
<thead><tr><th>Exam</th><th>Category</th><th>Term</th><th>Date</th><th
class="text-end">Actions</th></tr></thead>
<tbody>
@forelse ($exams as $exam)
<tr>
<td>{{ $exam->name }}</td>
<td>{{ $exam->category->name }}</td>
<td>{{ $exam->term->name }} ({{ $exam->academicYear->name
}})</td>
<td>{{ optional($exam->exam_date)->format('d M Y') ?? '---'
}}</td>
<td class="text-end">
<a href="{{ route('marks.entry', ['exam' => $exam->id]) }}"
class="btn btn-sm btn-gold">Enter Marks</a>
<form action="{{ route('exams.destroy', $exam) }}" method="POST"
class="d-inline" onsubmit="return confirm('Delete this exam?');">
@csrf @method('DELETE')
<button class="btn btn-sm btn-outline-danger"><i class="bi
bi-trash"></i></button>
</form>
</td>
</tr>
@empty
<tr><td colspan="5" class="text-center text-secondary py-4">No
exams created yet.</td></tr>
@endforelse
</tbody>
</table>
</div>
<div class="card-footer bg-transparent">{{ $exams->links()
}}</div>
</div>
</div>
</div>
@endsection
