@extends('layouts.app')
@section('title', 'Students')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
<div>
<h4 class="fw-semibold mb-0">Students</h4>
<div class="text-secondary small">Manage student registration, class
placement and status.</div>
</div>
<button class="btn btn-maroon" data-bs-toggle="modal"
data-bs-target="#createStudentModal">
<i class="bi bi-plus-lg"></i> Register Student
</button>
</div>
<div class="card">
<div class="table-responsive">
<table class="table table-hover align-middle mb-0">
<thead>
<tr>
<th>Admission No.</th>
<th>Name</th>
<th>Gender</th>
<th>Class</th>
<th>Stream</th>
<th>Status</th>
<th class="text-end">Actions</th>
</tr>
</thead>
<tbody>
@forelse ($students as $student)
<tr>
<td>{{ $student->admission_no }}</td>
<td>{{ $student->full_name }}</td>
<td>{{ ucfirst($student->gender) }}</td>
<td>{{ $student->schoolClass->name ?? '---' }}</td>
<td>{{ $student->stream->name ?? '---' }}</td>
<td>
<span class="badge text-bg-{{ $student->status === 'active' ?
        'success' : 'secondary' }}">
{{ ucfirst($student->status) }}
</span>
</td>
<td class="text-end">
@php $leavingTemplate = $leavingTemplate ?? \App\Models\CertificateTemplate::where('type', 'leaving')->where('is_active', true)->first(); @endphp
@if ($leavingTemplate)
<form action="{{ route('certificates.generate', $leavingTemplate) }}"
method="POST" class="d-inline">
@csrf
<input type="hidden" name="student_id" value="{{ $student->id }}">
<button class="btn btn-sm btn-outline-dark" title="Download Certificate">
<i class="bi bi-award"></i>
</button>
</form>
@endif
<button class="btn btn-sm btn-outline-secondary"
data-bs-toggle="modal" data-bs-target="#editStudentModal{{
        $student->id }}">
<i class="bi bi-pencil"></i>
</button>
<form action="{{ route('students.destroy', $student) }}"
method="POST" class="d-inline"
onsubmit="return confirm('Remove this student record?');">
@csrf @method('DELETE')
<button class="btn btn-sm btn-outline-danger"><i class="bi
bi-trash"></i></button>
</form>
</td>
</tr>
<!-- Edit modal for this student -->
<div class="modal fade" id="editStudentModal{{ $student->id }}"
tabindex="-1">
<div class="modal-dialog modal-lg">
<form action="{{ route('students.update', $student) }}"
method="POST" class="modal-content">
@csrf @method('PUT')
<div class="modal-header">
<h5 class="modal-title">Edit Student --- {{ $student->full_name
}}</h5>
<button type="button" class="btn-close"
data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
@include('students._form', ['classes' => $classes, 'student'
        => $student])
</div>
<div class="modal-footer">
<button type="button" class="btn btn-outline-secondary"
data-bs-dismiss="modal">Cancel</button>
<button class="btn btn-maroon">Save Changes</button>
</div>
</form>
</div>
</div>
@empty
<tr><td colspan="7" class="text-center text-secondary py-4">No
students registered yet.</td></tr>
@endforelse
</tbody>
</table>
</div>
<div class="card-footer bg-transparent">{{ $students->links()
}}</div>
</div>
<!-- Create modal -->
<div class="modal fade" id="createStudentModal" tabindex="-1">
<div class="modal-dialog modal-lg">
<form action="{{ route('students.store') }}" method="POST"
class="modal-content">
@csrf
<div class="modal-header">
<h5 class="modal-title">Register New Student</h5>
<button type="button" class="btn-close"
data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
@include('students._form', ['classes' => $classes, 'student'
        => null])
</div>
<div class="modal-footer">
<button type="button" class="btn btn-outline-secondary"
data-bs-dismiss="modal">Cancel</button>
<button class="btn btn-maroon">Register</button>
</div>
</form>
</div>
</div>
@endsection