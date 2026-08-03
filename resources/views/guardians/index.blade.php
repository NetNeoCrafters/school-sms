@extends('layouts.app')
@section('title', 'Parents / Guardians')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
<div>
<h4 class="fw-semibold mb-0">Parents / Guardians</h4>
<div class="text-secondary small">Manage guardian accounts and link
them to their children.</div>
</div>
<button class="btn btn-maroon" data-bs-toggle="modal"
data-bs-target="#createGuardianModal">
<i class="bi bi-plus-lg"></i> Add Guardian
</button>
</div>
<div class="card">
<div class="table-responsive">
<table class="table table-hover align-middle mb-0">
<thead><tr><th>Name</th><th>Phone</th><th>Email</th><th>Children</th><th
class="text-end">Actions</th></tr></thead>
<tbody>
@forelse ($guardians as $guardian)
<tr>
<td>{{ $guardian->name }}</td>
<td>{{ $guardian->phone }}</td>
<td>{{ $guardian->email }}</td>
<td>
@foreach ($guardian->students as $child)
<span class="badge text-bg-light border">{{ $child->full_name
}}</span>
@endforeach
</td>
<td class="text-end">
<button class="btn btn-sm btn-outline-secondary"
data-bs-toggle="modal" data-bs-target="#editGuardianModal{{
        $guardian->id }}">
<i class="bi bi-pencil"></i>
</button>
<form action="{{ route('guardians.destroy', $guardian) }}"
method="POST" class="d-inline" onsubmit="return confirm('Remove
    this guardian?');">
@csrf @method('DELETE')
<button class="btn btn-sm btn-outline-danger"><i class="bi
bi-trash"></i></button>
</form>
</td>
</tr>
<div class="modal fade" id="editGuardianModal{{ $guardian->id }}"
tabindex="-1">
<div class="modal-dialog modal-lg">
<form action="{{ route('guardians.update', $guardian) }}"
method="POST" class="modal-content">
@csrf @method('PUT')
<div class="modal-header">
<h5 class="modal-title">Edit Guardian --- {{ $guardian->name
}}</h5>
<button type="button" class="btn-close"
data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">@include('guardians._form',
    ['students' => $students, 'guardian' => $guardian])</div>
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
guardians added yet.</td></tr>
@endforelse
</tbody>
</table>
</div>
<div class="card-footer bg-transparent">{{ $guardians->links()
}}</div>
</div>
<div class="modal fade" id="createGuardianModal" tabindex="-1">
<div class="modal-dialog modal-lg">
<form action="{{ route('guardians.store') }}" method="POST"
class="modal-content">
@csrf
<div class="modal-header">
<h5 class="modal-title">Add New Guardian</h5>
<button type="button" class="btn-close"
data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">@include('guardians._form',
    ['students' => $students, 'guardian' => null])</div>
<div class="modal-footer">
<button type="button" class="btn btn-outline-secondary"
data-bs-dismiss="modal">Cancel</button>
<button class="btn btn-maroon">Add Guardian</button>
</div>
</form>
</div>
</div>
@endsection
