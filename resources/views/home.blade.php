@extends('layouts.guest')

@section('title', 'Home')

@section('content')
<section class="bg-hero py-5">
    <div class="container py-lg-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <h1 class="display-5 fw-bold">BrgyExpress Digital Services</h1>
                <p class="lead opacity-75">Request barangay documents, book office visits, and track your status online—paperless, simple, and barangay-scale.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-light btn-lg" href="{{ route('register') }}">Get started</a>
                    <a class="btn btn-outline-light btn-lg" href="{{ route('login') }}">Track request</a>
                </div>
            </div>
            <div class="col-lg-5 text-center">
                <img src="{{ asset('barangay.jpg') }}" class="img-fluid rounded-3 shadow" alt="Barangay" style="max-height: 320px; object-fit: cover; width: 100%;" onerror="this.style.display='none'">
            </div>
        </div>
    </div>
</section>
<div class="container py-5">
    <h2 class="h4 mb-3">How it works</h2>
    <div class="row g-3">
        <div class="col-md-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-success fw-bold">1</div>
                    <p class="mb-0">Register as a resident and sign in.</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-success fw-bold">2</div>
                    <p class="mb-0">Submit a document request or schedule an appointment.</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-success fw-bold">3</div>
                    <p class="mb-0">Record payment with a reference number (simulated e-wallet).</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-success fw-bold">4</div>
                    <p class="mb-0">Track status, verify release with QR, and pick up at the barangay.</p>
                </div>
            </div>
        </div>
    </div>
    <p class="mt-4 text-muted small">Officials use the admin panel to process requests, confirm payments, and print PDF barangay issuances.</p>
</div>
@endsection
