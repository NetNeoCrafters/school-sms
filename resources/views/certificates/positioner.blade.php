@extends('layouts.app')
@section('title', 'Position Fields — '.$template->name)

@section('content')
<h4 class="fw-semibold mb-1"><i class="bi bi-crosshair"></i> Position Fields — {{ $template->name }}</h4>
<p class="text-muted small mb-3">
    Choose a field below, then click on the image where that text should appear.
    Drag a marker to fine-tune it. Click "Save Positions" when done.
</p>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row g-4">
    <div class="col-lg-8">
        <div id="cert-image-wrap" style="position:relative; display:inline-block; border:1px solid #ccc; max-width:100%;">
            <img id="cert-image" src="{{ Storage::url($template->image_path) }}"
                 data-natural-width="{{ $template->image_width }}"
                 data-natural-height="{{ $template->image_height }}"
                 style="max-width:100%; display:block; cursor:crosshair;">
            <!-- markers get injected here by JS -->
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-transparent fw-semibold">Add a Field</div>
            <div class="card-body">
                <label class="form-label">Field</label>
                <select id="field-select" class="form-select mb-2">
                    @foreach ($availableFields as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small">Font Size</label>
                        <input type="number" id="field-size" class="form-control form-control-sm" value="32">
                    </div>
                    <div class="col-6">
                        <label class="form-label small">Color</label>
                        <input type="color" id="field-color" class="form-control form-control-sm form-control-color" value="#2B2320">
                    </div>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small">Align</label>
                        <select id="field-align" class="form-select form-select-sm">
                            <option value="center" selected>Center</option>
                            <option value="left">Left</option>
                            <option value="right">Right</option>
                        </select>
                    </div>
                    <div class="col-6 d-flex align-items-end">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="field-bold">
                            <label class="form-check-label small" for="field-bold">Bold</label>
                        </div>
                    </div>
                </div>
                <p class="small text-muted mb-0">Click anywhere on the image (left) to drop this field there.</p>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header bg-transparent fw-semibold">Placed Fields</div>
            <ul id="fields-list" class="list-group list-group-flush"></ul>
        </div>

        <button id="save-btn" class="btn btn-maroon w-100 mt-3"><i class="bi bi-save"></i> Save Positions</button>
    </div>
</div>

<script>
const templateFields = @json($template->fields ?? []);
const saveUrl = "{{ route('certificates.fields.save', $template) }}";
const csrfToken = "{{ csrf_token() }}";

const imgEl = document.getElementById('cert-image');
const wrap = document.getElementById('cert-image-wrap');
const fieldsListEl = document.getElementById('fields-list');
let fields = Array.isArray(templateFields) ? [...templateFields] : [];

function naturalToDisplayRatio() {
    const naturalW = parseInt(imgEl.dataset.naturalWidth, 10);
    return imgEl.clientWidth / naturalW;
}

function renderMarkers() {
    wrap.querySelectorAll('.field-marker').forEach(el => el.remove());
    const ratio = naturalToDisplayRatio();
    fields.forEach((f, idx) => {
        const marker = document.createElement('div');
        marker.className = 'field-marker';
        marker.textContent = f.key;
        marker.style.position = 'absolute';
        marker.style.left = (f.x * ratio) + 'px';
        marker.style.top = (f.y * ratio) + 'px';
        marker.style.transform = 'translate(-50%, -100%)';
        marker.style.background = '#7B1E3A';
        marker.style.color = '#fff';
        marker.style.fontSize = '11px';
        marker.style.padding = '2px 6px';
        marker.style.borderRadius = '4px';
        marker.style.cursor = 'move';
        marker.dataset.index = idx;
        wrap.appendChild(marker);
    });
    renderFieldsList();
}

function renderFieldsList() {
    fieldsListEl.innerHTML = '';
    fields.forEach((f, idx) => {
        const li = document.createElement('li');
        li.className = 'list-group-item d-flex justify-content-between align-items-center py-2';
        li.innerHTML = `<span class="small">${f.key} <span class="text-muted">(${f.font_size}px)</span></span>
            <button type="button" class="btn btn-sm btn-outline-danger" data-remove="${idx}"><i class="bi bi-trash"></i></button>`;
        fieldsListEl.appendChild(li);
    });
}

fieldsListEl.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-remove]');
    if (!btn) return;
    fields.splice(parseInt(btn.dataset.remove, 10), 1);
    renderMarkers();
});

imgEl.addEventListener('click', (e) => {
    const rect = imgEl.getBoundingClientRect();
    const ratio = naturalToDisplayRatio();
    const displayX = e.clientX - rect.left;
    const displayY = e.clientY - rect.top;
    const naturalX = Math.round(displayX / ratio);
    const naturalY = Math.round(displayY / ratio);

    fields.push({
        key: document.getElementById('field-select').value,
        label: document.getElementById('field-select').selectedOptions[0].text,
        x: naturalX,
        y: naturalY,
        font_size: parseInt(document.getElementById('field-size').value, 10),
        color: document.getElementById('field-color').value.replace('#', ''),
        align: document.getElementById('field-align').value,
        bold: document.getElementById('field-bold').checked,
    });
    renderMarkers();
});

document.getElementById('save-btn').addEventListener('click', async () => {
    const res = await fetch(saveUrl, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
        body: JSON.stringify({ fields }),
    });
    if (res.ok) {
        alert('Positions saved successfully.');
    } else {
        alert('Could not save positions. Please check each field and try again.');
    }
});

window.addEventListener('load', renderMarkers);
window.addEventListener('resize', renderMarkers);
</script>
@endsection
