@php $g = $guardian ?? null; $linkedIds = $g ?
$g->students->pluck('id')->toArray() : []; @endphp
<div class="row g-3">
<div class="col-md-6">
<label class="form-label">Full Name</label>
<input type="text" name="name" class="form-control" value="{{
        old('name', $g->name ?? '') }}" required>
</div>
<div class="col-md-6">
<label class="form-label">Email (portal login)</label>
<input type="email" name="email" class="form-control" value="{{
        old('email', $g->email ?? '') }}" required>
</div>
<div class="col-md-6">
<label class="form-label">Phone</label>
<input type="text" name="phone" class="form-control" value="{{
        old('phone', $g->phone ?? '') }}" required>
</div>
<div class="col-md-6">
<label class="form-label">Relationship</label>
<input type="text" name="relationship" class="form-control"
placeholder="Father / Mother / Guardian" value="{{
        old('relationship', $g->relationship ?? '') }}">
</div>
<div class="col-12">
<label class="form-label">Linked Children (supports
    multiple)</label>
<div class="border rounded p-2" style="max-height: 180px;
overflow-y: auto;">
@foreach ($students as $student)
<div class="form-check">
<input class="form-check-input" type="checkbox"
name="student_ids[]" value="{{ $student->id }}"
id="student{{ $student->id }}_{{ $g->id ?? 'new' }}"
{{ in_array($student->id, old('student_ids', $linkedIds)) ?
        'checked' : '' }}>
<label class="form-check-label" for="student{{ $student->id }}_{{
        $g->id ?? 'new' }}">
{{ $student->full_name }} ({{ $student->admission_no }})
</label>
</div>
@endforeach
</div>
</div>
@if (!$g)
<div class="col-12">
<div class="alert alert-info small mb-0">
A parent portal login will be created automatically with default
password <strong>Parent@123</strong>.
</div>
</div>
@endif
</div>
