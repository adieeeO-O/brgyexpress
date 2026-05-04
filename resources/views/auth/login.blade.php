@extends('layouts.guest')

@section('title', 'Login')

@section('content')
<div class="container py-5" style="max-width: 440px;">
    <h1 class="h3 mb-3">Login</h1>
    <p class="text-muted small">Residents and barangay officials use the same login page. You will be routed to the correct dashboard.</p>
    <form method="POST" action="{{ route('login') }}" class="card border-0 shadow-sm">
        @csrf
        <div class="card-body p-4">
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">Remember me</label>
            </div>
            <button class="btn btn-success w-100" type="submit">Sign in</button>
        </div>
    </form>
    <p class="small text-center mt-3">
        New resident? <a href="{{ route('register') }}">Create an account</a>
    </p>
</div>
@endsection
