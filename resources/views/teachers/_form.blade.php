@php $t = $teacher; $u = $t->user ?? null; @endphp
<div class="row g-3">
<div class="col-md-6">
<label class="form-label">Full Name</label>
<input type="text" name="name" class="form-control" value="{{
        old('name', $u->name ?? '') }}" required>
</div>
<div class="col-md-6">
<label class="form-label">Email (used for login)</label>
<input type="email" name="email" class="form-control" value="{{
        old('email', $u->email ?? '') }}" required>
</div>
<div class="col-md-6">
<label class="form-label">Phone</label>
<input type="text" name="phone" class="form-control" value="{{
        old('phone', $u->phone ?? '') }}">
</div>
<div class="col-md-6">
<label class="form-label">Staff Number</label>
<input type="text" name="staff_no" class="form-control"
value="{{ old('staff_no', $t->staff_no ?? '') }}" required>
</div>
<div class="col-md-6">
<label class="form-label">Role</label>
<select name="role_id" class="form-select" required>
<option value="">-- Select --</option>
@foreach ($roles as $role)
<option value="{{ $role->id }}" {{ old('role_id', $u->role_id
            ?? '') == $role->id ? 'selected' : '' }}>
{{ $role->label }}
</option>
@endforeach
</select>
</div>
<div class="col-md-6">
<label class="form-label">Qualification</label>
<input type="text" name="qualification" class="form-control"
value="{{ old('qualification', $t->qualification ?? '') }}">
</div>
@if (!$t)
<div class="col-12">
<div class="alert alert-info small mb-0">
A login account will be created automatically with the default password
<strong>Teacher@123</strong>. Please ask the teacher to change it
after first login.
</div>
</div>
@endif
</div>
