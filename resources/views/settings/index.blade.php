@extends('layouts.app')
@section('title', 'Settings')
@section('content')
<h4 class="fw-semibold mb-3">School Settings</h4>
<div class="card p-4" style="max-width: 700px;">
<form action="{{ route('settings.update') }}" method="POST"
enctype="multipart/form-data">
@csrf
<div class="row g-3">
<div class="col-md-6">
<label class="form-label">School Name</label>
<input class="form-control" name="name" value="{{ old('name',
            $school->name) }}" required>
</div>
<div class="col-md-6">
<label class="form-label">Phone</label>
<input class="form-control" name="phone" value="{{ old('phone',
            $school->phone) }}">
</div>
<div class="col-md-6">
<label class="form-label">Email</label>
<input type="email" class="form-control" name="email" value="{{
        old('email', $school->email) }}">
</div>
<div class="col-md-6">
<label class="form-label">Default Theme for New Users</label>
<select class="form-select" name="default_theme">
<option value="light" {{ $school->default_theme === 'light' ?
        'selected' : '' }}>White (Light)</option>
<option value="dark" {{ $school->default_theme === 'dark' ?
        'selected' : '' }}>Dark</option>
</select>
</div>
<div class="col-12">
<label class="form-label">Address</label>
<input class="form-control" name="address" value="{{
        old('address', $school->address) }}">
</div>
<div class="col-md-6">
<label class="form-label">School Logo</label>
<input type="file" class="form-control" name="logo"
accept="image/*">
@if ($school->logo_path)
<img src="{{ asset('storage/' . $school->logo_path) }}"
class="mt-2" height="60">
@endif
</div>
<div class="col-md-6">
<label class="form-label">Head Teacher's Stamp</label>
<input type="file" class="form-control" name="stamp"
accept="image/*">
@if ($school->stamp_path)
<img src="{{ asset('storage/' . $school->stamp_path) }}"
class="mt-2" height="60">
@endif
</div>
</div>
<button class="btn btn-maroon mt-4"><i class="bi bi-save"></i>
Save Settings</button>
</form>
</div>
@endsection
