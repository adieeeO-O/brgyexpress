<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'BrgyExpress') — BrgyExpress Digital Services</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --brgy-primary: #0d6b4a; --brgy-primary-dark: #094a33; }
        .bg-brg { background: linear-gradient(135deg, var(--brgy-primary) 0%, #0a4d6b 100%); }
        .sidebar { min-height: 100vh; }
        .sidebar a { color: rgba(255,255,255,.9); text-decoration: none; display: block; padding: .5rem .75rem; border-radius: .35rem; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,.12); color: #fff; }
        .brand { font-weight: 700; letter-spacing: .02em; }
    </style>
    @stack('head')
</head>
<body class="bg-light">
@php
    $isOfficial = auth()->user()?->isOfficial() ?? false;
@endphp
<div class="d-flex">
    <aside class="sidebar bg-brg text-white p-3 d-none d-md-block" style="width: 240px;">
        <div class="mb-4">
            <div class="brand">BrgyExpress</div>
            <small class="text-white-50">Digital Services</small>
        </div>
        @if($isOfficial)
            <nav class="d-flex flex-column gap-1 small">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('admin.document-requests.index') }}" class="{{ request()->routeIs('admin.document-requests.*') ? 'active' : '' }}">Document requests</a>
                <a href="{{ route('admin.appointments.index') }}" class="{{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}">Appointments</a>
                <a href="{{ route('admin.payments.index') }}" class="{{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">Payments</a>
                <a href="{{ route('admin.residents.index') }}" class="{{ request()->routeIs('admin.residents.*') ? 'active' : '' }}">Residents</a>
                <a href="{{ route('admin.sms-log.index') }}" class="{{ request()->routeIs('admin.sms-log.*') ? 'active' : '' }}">SMS (mock)</a>
            </nav>
        @else
            <nav class="d-flex flex-column gap-1 small">
                <a href="{{ route('resident.dashboard') }}" class="{{ request()->routeIs('resident.dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('resident.document-requests.index') }}" class="{{ request()->routeIs('resident.document-requests.*') ? 'active' : '' }}">My requests</a>
                <a href="{{ route('resident.appointments.index') }}" class="{{ request()->routeIs('resident.appointments.*') ? 'active' : '' }}">Appointments</a>
                <a href="{{ route('resident.payments.index') }}" class="{{ request()->routeIs('resident.payments.*') ? 'active' : '' }}">Payments</a>
            </nav>
        @endif
    </aside>
    <div class="flex-grow-1 d-flex flex-column min-vh-100">
        <header class="border-bottom bg-white py-2 px-3 d-flex align-items-center justify-content-between">
            <div class="d-md-none">
                <span class="fw-bold text-success">BrgyExpress</span>
            </div>
            <div class="d-flex align-items-center gap-2 ms-auto">
                <span class="small text-muted d-none d-sm-inline">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button class="btn btn-sm btn-outline-secondary" type="submit">Logout</button>
                </form>
            </div>
        </header>
        <div class="d-md-none bg-brg text-white px-3 py-2 small">
            @if($isOfficial)
                <a class="text-white me-2" href="{{ route('admin.dashboard') }}">Home</a>
                <a class="text-white me-2" href="{{ route('admin.document-requests.index') }}">Requests</a>
            @else
                <a class="text-white me-2" href="{{ route('resident.dashboard') }}">Home</a>
                <a class="text-white me-2" href="{{ route('resident.document-requests.index') }}">Requests</a>
            @endif
        </div>
        <main class="p-3 p-md-4 flex-grow-1">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
