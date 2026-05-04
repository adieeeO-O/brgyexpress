@extends('layouts.guest')

@section('title', 'Register')

@section('content')
<div class="container py-5" style="max-width: 520px;">
    <h1 class="h3 mb-3">Resident registration</h1>
    <p class="text-muted small">Barangay staff accounts are created by the administrator. This form is for residents only.</p>
    <form method="POST" action="{{ route('register') }}" class="card border-0 shadow-sm">
        @csrf
        <div class="card-body p-4">
            <div class="mb-3">
                <label class="form-label">Full name</label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Phone (for SMS mock)</label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="09xx xxx xxxx">
            </div>
            <div class="mb-3">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="2" required>{{ old('address') }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required minlength="8">
            </div>
            <div class="mb-3">
                <label class="form-label">Confirm password</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
            <button class="btn btn-success w-100" type="submit">Register</button>
        </div>
    </form>
    <p class="small text-center mt-3">
        Already have an account? <a href="{{ route('login') }}">Login</a>
    </p>
</div>
@endsection
