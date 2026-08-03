@extends('layouts.app')
@section('title', 'Best Academic Student Certificates')

@section('content')
<h4 class="fw-semibold mb-3"><i class="bi bi-trophy"></i> Generate Best Academic Student Certificates</h4>
<p class="text-muted small">
    This finds the student with the highest average score (one boy, one girl) for
    the selected term, and generates a certificate for each automatically.
</p>

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
        @foreach (session('generated', []) as $cert)
            <div><a href="{{ route('certificates.download', $cert) }}">Download: {{ $cert->student->first_name }} {{ $cert->student->last_name }} ({{ $cert->meta['label'] ?? '' }})</a></div>
        @endforeach
    </div>
@endif

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('certificates.best-students.generate') }}" class="row g-3">
            @csrf
            <div class="col-md-4">
                <label class="form-label">Academic Year</label>
                <select name="academic_year_id" class="form-select" required>
                    @foreach (\App\Models\AcademicYear::orderByDesc('id')->get() as $year)
                        <option value="{{ $year->id }}">{{ $year->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Term</label>
                <select name="term_id" class="form-select" required>
                    @foreach (\App\Models\Term::orderByDesc('id')->get() as $term)
                        <option value="{{ $term->id }}">{{ $term->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Certificate Template</label>
                <select name="certificate_template_id" class="form-select" required>
                    @foreach ($templates as $t)
                        <option value="{{ $t->id }}">{{ $t->name }}</option>
                    @endforeach
                </select>
                @if ($templates->isEmpty())
                    <div class="form-text text-danger">
                        No "Award" or "Best Student" template found yet.
                        <a href="{{ route('certificates.index') }}">Upload one first.</a>
                    </div>
                @endif
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-maroon" {{ $templates->isEmpty() ? 'disabled' : '' }}>
                    <i class="bi bi-magic"></i> Generate Certificates
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
