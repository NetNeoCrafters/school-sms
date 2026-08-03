<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,
initial-scale=1.0">
<title>@yield('title', 'Dashboard') | School Management
System</title>
<link
href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css"
rel="stylesheet">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
<link
href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
rel="stylesheet">
<style>
:root {
    --sms-maroon: #7B1E3A;
    --sms-maroon-dark: #591328;
    --sms-gold: #C9A227;
    --sms-beige: #F5EFE6;
    --sms-beige-dark: #EDE4D3;
    --sms-text: #2B2320;
    --sms-sidebar-w: 260px;
}
[data-theme="dark"] {
    --sms-beige: #1E1712;
    --sms-beige-dark: #14100D;
    --sms-text: #F1E9DC;
    --sms-maroon: #9C2C4C;
    --sms-maroon-dark: #6E1423;
}
* { font-family: 'Inter', sans-serif; }
body {
    background-color: var(--sms-beige-dark);
    color: var(--sms-text);
}
.sms-sidebar {
    position: fixed; top: 0; left: 0; bottom: 0; width:
    var(--sms-sidebar-w);
    background: linear-gradient(180deg, var(--sms-maroon) 0%,
        var(--sms-maroon-dark) 100%);
    color: #fff; z-index: 1030; overflow-y: auto;
}
.sms-sidebar .brand {
    padding: 1.25rem 1.25rem; font-weight: 700; font-size: 1.15rem;
    border-bottom: 1px solid rgba(255,255,255,.15); color: var(--sms-gold);
    display: flex; align-items: center; gap: .5rem;
}
.sms-sidebar .nav-link {
    color: rgba(255,255,255,.85); padding: .65rem 1.25rem; border-left: 3px
    solid transparent;
    display: flex; align-items: center; gap: .6rem; font-size: .92rem;
}
.sms-sidebar .nav-link:hover, .sms-sidebar .nav-link.active {
    background: rgba(255,255,255,.08); border-left-color: var(--sms-gold);
    color: #fff;
}
.sms-sidebar .nav-section-title {
    color: rgba(255,255,255,.5); text-transform: uppercase; font-size:
    .7rem;
    letter-spacing: .06em; padding: 1rem 1.25rem .3rem;
}
.sms-content { margin-left: var(--sms-sidebar-w); min-height: 100vh; }
.sms-topbar {
    background-color: var(--sms-beige); border-bottom: 1px solid
    rgba(0,0,0,.08);
    padding: .75rem 1.5rem; display: flex; align-items: center;
    justify-content: space-between;
}
.sms-main { padding: 1.75rem 1.75rem 3rem; }
.card {
    background-color: var(--sms-beige); border: 1px solid rgba(0,0,0,.06);
    border-radius: .6rem;
}
.stat-card { border-left: 4px solid var(--sms-gold); }
.btn-maroon {
    background-color: var(--sms-maroon); border-color: var(--sms-maroon);
    color: #fff;
}
.btn-maroon:hover { background-color: var(--sms-maroon-dark);
    border-color: var(--sms-maroon-dark); color: #fff; }
.btn-gold {
    background-color: var(--sms-gold); border-color: var(--sms-gold);
    color: #2B2320;
}
.btn-gold:hover { filter: brightness(0.92); color: #2B2320; }
.badge-gold { background-color: var(--sms-gold); color: #2B2320; }
.table thead { background-color: var(--sms-beige-dark); }
a { color: var(--sms-maroon); }
.theme-toggle-btn { border-color: var(--sms-maroon); color:
    var(--sms-maroon); }
@media (max-width: 991.98px) {
    .sms-sidebar { transform: translateX(-100%); transition: transform .2s
        ease; }
    .sms-sidebar.show { transform: translateX(0); }
    .sms-content { margin-left: 0; }
}
</style>
@stack('styles')
</head>
<body>
@php
$currentRole = auth()->user()?->role?->name;
$canManageAcademics = in_array($currentRole, ['super_admin',
        'it_admin', 'head_teacher']);
$canManagePeople = in_array($currentRole, ['super_admin',
        'it_admin', 'head_teacher', 'assistant_head_teacher']);
$canEnterMarks = in_array($currentRole, ['super_admin',
        'it_admin', 'subject_teacher', 'class_teacher',
        'academic_teacher']);
$canReview = in_array($currentRole, ['class_teacher',
        'assistant_head_teacher']);
$canApprove = in_array($currentRole, ['assistant_head_teacher',
        'head_teacher']);
$canPublish = in_array($currentRole, ['head_teacher',
        'super_admin']);
$isParent = $currentRole === 'parent';
@endphp
<aside class="sms-sidebar" id="smsSidebar">
<div class="brand">
<i class="bi bi-mortarboard-fill"></i> School SMS
</div>
<nav class="nav flex-column py-2">
<a href="{{ route('dashboard') }}" class="nav-link {{
        request()->routeIs('dashboard') ? 'active' : '' }}">
<i class="bi bi-speedometer2"></i> Dashboard
</a>
@if($isParent)
<div class="nav-section-title">Parent Portal</div>
<a href="{{ route('portal.results') }}" class="nav-link {{
        request()->routeIs('portal.*') ? 'active' : '' }}">
<i class="bi bi-journal-check"></i> My Children's Results
</a>
@else
<div class="nav-section-title">People</div>
@if($canManagePeople)
<a href="{{ route('students.index') }}" class="nav-link {{
        request()->routeIs('students.*') ? 'active' : '' }}">
<i class="bi bi-people"></i> Students
</a>
<a href="{{ route('teachers.index') }}" class="nav-link {{
        request()->routeIs('teachers.*') ? 'active' : '' }}">
<i class="bi bi-person-workspace"></i> Teachers
</a>
<a href="{{ route('guardians.index') }}" class="nav-link {{
        request()->routeIs('guardians.*') ? 'active' : '' }}">
<i class="bi bi-person-hearts"></i> Parents / Guardians
</a>
@endif
<div class="nav-section-title">Academics</div>
@if($canManageAcademics)
<a href="{{ route('academic.index') }}" class="nav-link {{
        request()->routeIs('academic.*') ? 'active' : '' }}">
<i class="bi bi-calendar3"></i> Academic Setup
</a>
@endif
<a href="{{ route('exams.index') }}" class="nav-link {{
        request()->routeIs('exams.*') ? 'active' : '' }}">
<i class="bi bi-file-earmark-text"></i> Exams
</a>
@if($canEnterMarks)
<a href="{{ route('marks.entry') }}" class="nav-link {{
        request()->routeIs('marks.*') ? 'active' : '' }}">
<i class="bi bi-pencil-square"></i> Marks Entry
</a>
@endif
<a href="{{ route('results.index') }}" class="nav-link {{
        request()->routeIs('results.*') ? 'active' : '' }}">
<i class="bi bi-clipboard-data"></i> Results
</a>
@if(in_array($currentRole, ['super_admin', 'it_admin',
            'head_teacher']))
<div class="nav-section-title">System</div>
<a href="{{ route('settings.index') }}" class="nav-link {{
        request()->routeIs('settings.*') ? 'active' : '' }}">
<i class="bi bi-gear"></i> Settings
</a>
@endif
@endif
</nav>
</aside>
<div class="sms-content">
<header class="sms-topbar">
<div class="d-flex align-items-center gap-3">
<button class="btn btn-sm btn-outline-secondary d-lg-none"
id="sidebarToggleBtn"><i class="bi bi-list"></i></button>
<span class="fw-semibold">@yield('title', 'Dashboard')</span>
</div>
<div class="d-flex align-items-center gap-2">
<button class="btn btn-sm theme-toggle-btn" id="themeToggleBtn"
type="button">🌙 Dark Mode</button>
<div class="dropdown">
<button class="btn btn-sm btn-maroon dropdown-toggle"
data-bs-toggle="dropdown">
<i class="bi bi-person-circle"></i> {{ auth()->user()?->name }}
</button>
<ul class="dropdown-menu dropdown-menu-end">
<li><span class="dropdown-item-text text-secondary small">{{
        auth()->user()?->role?->label }}</span></li>
<li><hr class="dropdown-divider"></li>
<li>
<form method="POST" action="{{ route('logout') }}">
@csrf
<button type="submit" class="dropdown-item">
<i class="bi bi-box-arrow-right"></i> Logout
</button>
</form>
</li>
</ul>
</div>
</div>
</header>
<main class="sms-main">
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show"
role="alert">
{{ session('success') }}
<button type="button" class="btn-close"
data-bs-dismiss="alert"></button>
</div>
@endif
@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show"
role="alert">
{{ session('error') }}
<button type="button" class="btn-close"
data-bs-dismiss="alert"></button>
</div>
@endif
@yield('content')
</main>
</div>
<script
src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
<script>
const htmlEl = document.documentElement;
const toggleBtn = document.getElementById('themeToggleBtn');
function applyTheme(theme) {
    htmlEl.setAttribute('data-theme', theme);
    toggleBtn.textContent = theme === 'dark' ? '☀️ Light Mode' : '🌙
    Dark Mode';
    localStorage.setItem('sms_theme', theme);
}
applyTheme(localStorage.getItem('sms_theme') || 'light');
toggleBtn.addEventListener('click', () => {
        applyTheme(htmlEl.getAttribute('data-theme') === 'dark' ? 'light'
            : 'dark');
});
document.getElementById('sidebarToggleBtn')?.addEventListener('click',
    () => {
        document.getElementById('smsSidebar').classList.toggle('show');
});
</script>
@stack('scripts')
</body>
</html>
