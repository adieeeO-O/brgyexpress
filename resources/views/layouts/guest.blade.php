<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'BrgyExpress') — BrgyExpress Digital Services</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --brgy-primary: #0d6b4a; }
        .bg-hero { background: linear-gradient(120deg, #0d6b4a 0%, #0a4d6b 55%, #0b5a7a 100%); color: #fff; }
    </style>
    @stack('head')
</head>
<body>
<nav class="navbar navbar-expand-lg bg-white border-bottom">
    <div class="container">
        <a class="navbar-brand fw-bold text-success" href="{{ route('home') }}">BrgyExpress</a>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-success btn-sm" href="{{ route('login') }}">Login</a>
            <a class="btn btn-success btn-sm text-white" href="{{ route('register') }}">Register</a>
        </div>
    </div>
</nav>
<main>
    @yield('content')
</main>
<footer class="border-top py-4 mt-5 bg-light">
    <div class="container small text-muted">
        BrgyExpress Digital Services — barangay document requests & appointments (prototype).
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
