@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<h1 class="h3 mb-4">Dashboard</h1>
<p class="text-secondary">
This page reads live data from MySQL through Eloquent models ---
confirming the
VS Code + XAMPP + Laravel + MySQL connection is working end-to-end.
</p>
<div class="row g-3 mb-4">
<div class="col-sm-6 col-lg-3">
<div class="card stat-card h-100">
<div class="card-body">
<div class="text-secondary small">Students</div>
<div class="fs-3 fw-semibold">{{ $stats['students'] }}</div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-3">
<div class="card stat-card h-100">
<div class="card-body">
<div class="text-secondary small">Teachers</div>
<div class="fs-3 fw-semibold">{{ $stats['teachers'] }}</div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-3">
<div class="card stat-card h-100">
<div class="card-body">
<div class="text-secondary small">Classes</div>
<div class="fs-3 fw-semibold">{{ $stats['classes'] }}</div>
</div>
</div>
</div>
<div class="col-sm-6 col-lg-3">
<div class="card stat-card h-100">
<div class="card-body">
<div class="text-secondary small">Current Academic Year</div>
<div class="fs-3 fw-semibold">{{ $stats['current_year']
}}</div>
</div>
</div>
</div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-transparent fw-semibold">Students per Class</div>
            <div class="card-body"><canvas id="studentsPerClassChart" height="220"></canvas></div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card h-100">
            <div class="card-header bg-transparent fw-semibold">Gender Split</div>
            <div class="card-body"><canvas id="genderChart" height="220"></canvas></div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card h-100">
            <div class="card-header bg-transparent fw-semibold">Grade Distribution</div>
            <div class="card-body">
                @if ($gradeDistributionChart && collect($gradeDistributionChart['data'])->sum() > 0)
                    <canvas id="gradeDistributionChart" height="220"></canvas>
                @else
                    <p class="text-muted small mb-0">No published results yet for the current term.</p>
                @endif
            </div>
        </div>
    </div>
</div>

@if ($classAveragesChart && count($classAveragesChart['labels']) > 0)
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-transparent fw-semibold">
                Class Average Performance — {{ $currentTerm->name ?? '' }}
            </div>
            <div class="card-body"><canvas id="classAveragesChart" height="90"></canvas></div>
        </div>
    </div>
</div>
@endif

<div class="card">
<div class="card-header">Recently Added Students</div>
<div class="table-responsive">
<table class="table table-hover align-middle mb-0">
<thead>
<tr>
<th>Admission No.</th>
<th>Name</th>
<th>Class</th>
<th>Stream</th>
<th>Status</th>
</tr>
</thead>
<tbody>
@forelse ($recentStudents as $student)
<tr>
<td>{{ $student->admission_no }}</td>
<td>{{ $student->full_name }}</td>
<td>{{ $student->schoolClass->name ?? '---' }}</td>
<td>{{ $student->stream->name ?? '---' }}</td>
<td>
<span class="badge text-bg-{{ $student->status === 'active' ?
        'success' : 'secondary' }}">
{{ ucfirst($student->status) }}
</span>
</td>
</tr>
@empty
<tr>
<td colspan="5" class="text-center text-secondary py-4">
No students yet. Run the seeders or add a student to see data here.
</td>
</tr>
@endforelse
</tbody>
</table>
</div>
</div>

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.4/chart.umd.min.js"></script>
<script>
    const maroon = '#7B1E3A';
    const gold = '#C9A227';
    const palette = ['#7B1E3A', '#C9A227', '#2E7D32', '#1565C0', '#8E24AA', '#EF6C00'];

    new Chart(document.getElementById('studentsPerClassChart'), {
        type: 'bar',
        data: {
            labels: @json($studentsPerClassChart['labels']),
            datasets: [{ label: 'Students', data: @json($studentsPerClassChart['data']), backgroundColor: maroon }],
        },
        options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } },
    });

    new Chart(document.getElementById('genderChart'), {
        type: 'doughnut',
        data: {
            labels: @json($genderChart['labels']),
            datasets: [{ data: @json($genderChart['data']), backgroundColor: [maroon, gold] }],
        },
        options: { plugins: { legend: { position: 'bottom' } } },
    });

    @if ($gradeDistributionChart && collect($gradeDistributionChart['data'])->sum() > 0)
    new Chart(document.getElementById('gradeDistributionChart'), {
        type: 'doughnut',
        data: {
            labels: @json($gradeDistributionChart['labels']),
            datasets: [{ data: @json($gradeDistributionChart['data']), backgroundColor: palette }],
        },
        options: { plugins: { legend: { position: 'bottom' } } },
    });
    @endif

    @if ($classAveragesChart && count($classAveragesChart['labels']) > 0)
    new Chart(document.getElementById('classAveragesChart'), {
        type: 'bar',
        data: {
            labels: @json($classAveragesChart['labels']),
            datasets: [{ label: 'Average Score (%)', data: @json($classAveragesChart['data']), backgroundColor: gold }],
        },
        options: {
            indexAxis: 'y',
            plugins: { legend: { display: false } },
            scales: { x: { beginAtZero: true, max: 100 } },
        },
    });
    @endif
</script>
@endpush
@endsection
