@extends('layouts.dashboard')

@section('title', $documentRequest->reference_code)

@section('content')
<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1">{{ $documentRequest->reference_code }}</h1>
        <p class="text-muted small mb-0">{{ $documentRequest->document_type }}</p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        @if($documentRequest->document)
            <a class="btn btn-sm btn-outline-success" href="{{ route('resident.document-requests.receipt', $documentRequest) }}">Download receipt (PDF)</a>
        @endif
        <span class="badge fs-6 bg-secondary">{{ $documentRequest->status }}</span>
    </div>
</div>
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <h2 class="h6 text-muted">Details</h2>
                <p class="mb-1"><strong>Name:</strong> {{ $documentRequest->full_name }}</p>
                <p class="mb-1"><strong>Address:</strong> {{ $documentRequest->address }}</p>
                <p class="mb-1"><strong>Purpose:</strong> {{ $documentRequest->purpose }}</p>
                <p class="mb-0"><strong>Date needed:</strong> {{ $documentRequest->date_needed->format('M j, Y') }}</p>
                @if($documentRequest->admin_notes)
                    <hr>
                    <p class="mb-0 small"><strong>Barangay notes:</strong> {{ $documentRequest->admin_notes }}</p>
                @endif
            </div>
        </div>
        @if($documentRequest->payments->count())
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h2 class="h6 text-muted">Linked payments</h2>
                    <ul class="mb-0 small">
                        @foreach($documentRequest->payments as $p)
                            <li>{{ strtoupper($p->method) }} — {{ $p->reference_number }} ({{ $p->status }})</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif
    </div>
    <div class="col-lg-5">
        @if($qrDataUri && $verifyUrl)
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h2 class="h6 text-muted">Verification QR</h2>
                    <p class="small">Shown when your request is approved. Scanning opens public verification.</p>
                    <img src="{{ $qrDataUri }}" alt="QR" class="img-fluid mb-2" style="max-width: 220px;">
                    <p class="small text-break"><a href="{{ $verifyUrl }}" target="_blank">{{ $verifyUrl }}</a></p>
                </div>
            </div>
        @else
            <div class="alert alert-info small">A QR code will be available after the barangay approves your request.</div>
        @endif
    </div>
</div>
<p class="mt-3"><a href="{{ route('resident.document-requests.index') }}">← Back to list</a></p>
@endsection
