@extends('layouts.app')
@section('title', 'Certificates')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-semibold mb-0"><i class="bi bi-award"></i> Certificate Templates</h4>
    <a href="{{ route('certificates.best-students.form') }}" class="btn btn-maroon">
        <i class="bi bi-trophy"></i> Generate Best Student Certificates
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card mb-4">
    <div class="card-header bg-transparent fw-semibold">Upload a New Template</div>
    <div class="card-body">
        <p class="text-muted small">
            Upload a blank sample of your school's certificate (Leaving Certificate,
            Award Certificate, or Best Student Certificate). After uploading, you will
            click on the image to mark where each piece of text (student name, class,
            date, etc.) should be printed.
        </p>
        <form method="POST" action="{{ route('certificates.templates.store') }}" enctype="multipart/form-data" class="row g-3">
            @csrf
            <div class="col-md-4">
                <label class="form-label">Template Name</label>
                <input type="text" name="name" class="form-control" placeholder="e.g. Leaving Certificate" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Type</label>
                <select name="type" class="form-select" required>
                    <option value="leaving">Leaving Certificate</option>
                    <option value="award">Award Certificate</option>
                    <option value="best_student">Best Academic Student</option>
                    <option value="custom">Custom</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Certificate Image (JPG/PNG)</label>
                <input type="file" name="image" class="form-control" accept="image/*" required>
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <button type="submit" class="btn btn-maroon w-100"><i class="bi bi-upload"></i></button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header bg-transparent fw-semibold">Existing Templates</div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Preview</th>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Fields Positioned</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($templates as $t)
                    <tr>
                        <td><img src="{{ Storage::url($t->image_path) }}" style="height:60px;border:1px solid #ddd;"></td>
                        <td>{{ $t->name }}</td>
                        <td><span class="badge bg-secondary">{{ $t->type }}</span></td>
                        <td>{{ count($t->fields ?? []) }}</td>
                        <td>
                            <a href="{{ route('certificates.positioner', $t) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-crosshair"></i> Position Fields
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No templates uploaded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
