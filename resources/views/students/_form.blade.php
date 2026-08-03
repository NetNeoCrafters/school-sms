@php $s = $student; @endphp

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Admission Number</label>
        <input type="text" name="admission_no" class="form-control"
               value="{{ old('admission_no', $s->admission_no ?? '') }}" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Gender</label>
        <select name="gender" class="form-select" required>
            <option value="male" {{ old('gender', $s->gender ?? '') === 'male' ? 'selected' : '' }}>Male</option>
            <option value="female" {{ old('gender', $s->gender ?? '') === 'female' ? 'selected' : '' }}>Female</option>
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">First Name</label>
        <input type="text" name="first_name" class="form-control"
               value="{{ old('first_name', $s->first_name ?? '') }}" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Last Name</label>
        <input type="text" name="last_name" class="form-control"
               value="{{ old('last_name', $s->last_name ?? '') }}" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Date of Birth</label>
        <input type="date" name="date_of_birth" class="form-control"
               value="{{ old('date_of_birth', optional($s->date_of_birth ?? null)->format('Y-m-d')) }}">
    </div>

    <div class="col-md-6">
        <label class="form-label">Admission Date</label>
        <input type="date" name="admission_date" class="form-control"
               value="{{ old('admission_date', optional($s->admission_date ?? now())->format('Y-m-d')) }}" required>
    </div>

    <div class="col-md-4">
        <label class="form-label">Class</label>
        <select name="school_class_id" class="form-select" required>
            <option value="">-- Select --</option>
            @foreach ($classes as $class)
                <option value="{{ $class->id }}" {{ old('school_class_id', $s->school_class_id ?? '') == $class->id ? 'selected' : '' }}>
                    {{ $class->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label">Stream</label>
        <select name="stream_id" class="form-select">
            <option value="">-- None --</option>
            @foreach ($classes as $class)
                @foreach ($class->streams as $stream)
                    <option value="{{ $stream->id }}" {{ old('stream_id', $s->stream_id ?? '') == $stream->id ? 'selected' : '' }}>
                        {{ $class->name }} - {{ $stream->name }}
                    </option>
                @endforeach
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label">Status</label>
        <select name="status" class="form-select" required>
            @foreach (['active', 'suspended', 'transferred', 'graduated'] as $status)
                <option value="{{ $status }}" {{ old('status', $s->status ?? 'active') === $status ? 'selected' : '' }}>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-12">
        <label class="form-label">Medical Information (optional)</label>
        <textarea name="medical_info" class="form-control" rows="2">{{ old('medical_info', $s->medical_info ?? '') }}</textarea>
    </div>
</div>