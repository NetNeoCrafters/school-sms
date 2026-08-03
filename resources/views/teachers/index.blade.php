@extends('layouts.app')
@section('title', 'Teachers')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
<div>
<h4 class="fw-semibold mb-0">Teachers</h4>
<div class="text-secondary small">Manage teaching staff accounts and
roles.</div>
</div>
<button class="btn btn-maroon" data-bs-toggle="modal"
data-bs-target="#createTeacherModal">
<i class="bi bi-plus-lg"></i> Add Teacher
</button>
</div>
<div class="card">
<div class="table-responsive">
<table class="table table-hover align-middle mb-0">
<thead>
<tr>
<th>Staff
No.</th><th>Name</th><th>Email</th><th>Role</th><th
class="text-end">Actions</th>
</tr>
</thead>
<tbody>
@forelse ($teachers as $teacher)
<tr>
<td>{{ $teacher->staff_no }}</td>
<td>{{ $teacher->user->name }}</td>
<td>{{ $teacher->user->email }}</td>
<td><span class="badge badge-gold">{{
        $teacher->user->role->label ?? '---' }}</span></td>
<td class="text-end">
<button class="btn btn-sm btn-outline-secondary"
data-bs-toggle="modal" data-bs-target="#editTeacherModal{{
        $teacher->id }}">
<i class="bi bi-pencil"></i>
</button>
<form action="{{ route('teachers.destroy', $teacher) }}"
method="POST" class="d-inline" onsubmit="return confirm('Remove
    this teacher?');">
@csrf @method('DELETE')
<button class="btn btn-sm btn-outline-danger"><i class="bi
bi-trash"></i></button>
</form>
</td>
</tr>
<div class="modal fade" id="editTeacherModal{{ $teacher->id }}"
tabindex="-1">
<div class="modal-dialog modal-lg">
<form action="{{ route('teachers.update', $teacher) }}"
method="POST" class="modal-content">
@csrf @method('PUT')
<div class="modal-header">
<h5 class="modal-title">Edit Teacher --- {{ $teacher->user->name
}}</h5>
<button type="button" class="btn-close"
data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">@include('teachers._form', ['roles'
        => $roles, 'teacher' => $teacher])</div>
<div class="modal-footer">
<button type="button" class="btn btn-outline-secondary"
data-bs-dismiss="modal">Cancel</button>
<button class="btn btn-maroon">Save Changes</button>
</div>
</form>
</div>
</div>
@empty
<tr><td colspan="5" class="text-center text-secondary py-4">No
teachers added yet.</td></tr>
@endforelse
</tbody>
</table>
</div>
<div class="card-footer bg-transparent">{{ $teachers->links()
}}</div>
</div>
<div class="modal fade" id="createTeacherModal" tabindex="-1">
<div class="modal-dialog modal-lg">
<form action="{{ route('teachers.store') }}" method="POST"
class="modal-content">
@csrf
<div class="modal-header">
<h5 class="modal-title">Add New Teacher</h5>
<button type="button" class="btn-close"
data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">@include('teachers._form', ['roles'
        => $roles, 'teacher' => null])</div>
<div class="modal-footer">
<button type="button" class="btn btn-outline-secondary"
data-bs-dismiss="modal">Cancel</button>
<button class="btn btn-maroon">Add Teacher</button>
</div>
</form>
</div>
</div>
@endsection
