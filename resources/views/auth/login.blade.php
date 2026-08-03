<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,
initial-scale=1.0">
<title>Login | School Management System</title>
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
    --sms-maroon: #7B1E3A; --sms-maroon-dark: #591328;
    --sms-gold: #C9A227; --sms-beige: #F5EFE6;
}
body {
    font-family: 'Inter', sans-serif;
    min-height: 100vh;
    background: linear-gradient(135deg, var(--sms-maroon) 0%,
        var(--sms-maroon-dark) 100%);
    display: flex; align-items: center; justify-content: center;
}
.login-card {
    background: var(--sms-beige); border-radius: .9rem; overflow: hidden;
    box-shadow: 0 20px 50px rgba(0,0,0,.3); max-width: 900px; width: 100%;
}
.login-side {
    background: linear-gradient(160deg, var(--sms-maroon) 0%,
        var(--sms-maroon-dark) 100%);
    color: #fff; padding: 3rem 2.5rem;
}
.login-side .gold-line { width: 48px; height: 4px; background:
    var(--sms-gold); border-radius: 2px; }
.btn-maroon { background-color: var(--sms-maroon); border-color:
    var(--sms-maroon); color: #fff; }
.btn-maroon:hover { background-color: var(--sms-maroon-dark);
    border-color: var(--sms-maroon-dark); color:#fff; }
.form-control:focus { border-color: var(--sms-gold); box-shadow: 0 0 0
    .2rem rgba(201,162,39,.25); }
</style>
</head>
<body>
<div class="login-card">
<div class="row g-0">
<div class="col-md-5 login-side d-none d-md-flex flex-column
justify-content-center">
<div class="gold-line mb-3"></div>
<h2 class="fw-bold mb-3"><i class="bi
bi-mortarboard-fill"></i> School SMS</h2>
<p class="mb-0 opacity-75">Primary School Management System ---
Students, Academics, Examinations, Results Approval & Parent Portal, all
in one place.</p>
</div>
<div class="col-md-7">
<div class="p-5">
<h4 class="fw-semibold mb-4">Sign in to your account</h4>
@if ($errors->any())
<div class="alert alert-danger">
@foreach ($errors->all() as $error)
<div>{{ $error }}</div>
@endforeach
</div>
@endif
<form method="POST" action="{{ route('login') }}">
@csrf
<div class="mb-3">
<label class="form-label">Email address</label>
<input type="email" name="email" class="form-control" value="{{
        old('email') }}" required autofocus>
</div>
<div class="mb-3">
<label class="form-label">Password</label>
<input type="password" name="password" class="form-control"
required>
</div>
<div class="form-check mb-3">
<input class="form-check-input" type="checkbox" name="remember"
id="remember">
<label class="form-check-label" for="remember">Remember
me</label>
</div>
<button type="submit" class="btn btn-maroon w-100 py-2">
<i class="bi bi-box-arrow-in-right"></i> Login
</button>
</form>
</div>
</div>
</div>
</div>
</body>
</html>
