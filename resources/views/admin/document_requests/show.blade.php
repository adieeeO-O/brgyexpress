@extends('layouts.dashboard')

@section('title', $documentRequest->reference_code)

@section('content')
<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1">{{ $documentRequest->reference_code }}</h1>
        <p class="text-muted small mb-0">{{ $documentRequest->user->name }} · {{ $documentRequest->user->email }}</p>
    </div>
    <div class="d-flex flex-wrap gap-2 align-items-center">
        <span class="badge fs-6 bg-secondary">{{ $documentRequest->status }}</span>
        @if($documentRequest->archived_at)
            <span class="badge bg-dark">Archived {{ $documentRequest->archived_at->format('M j, Y') }}</span>
        @endif
    </div>
</div>

@if(!$documentRequest->archived_at)
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <h2 class="h6 text-muted">Quick actions</h2>
        <div class="d-flex flex-wrap gap-2">
            @if($documentRequest->status === 'pending')
                <form action="{{ route('admin.document-requests.approve', $documentRequest) }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-primary btn-sm" type="submit">Approve</button>
                </form>
                <form action="{{ route('admin.document-requests.reject', $documentRequest) }}" method="POST" class="d-inline" onsubmit="return confirm('Reject this request?');">
                    @csrf
                    <button class="btn btn-outline-danger btn-sm" type="submit">Reject</button>
                </form>
            @endif
            @if($documentRequest->status === 'approved')
                <form action="{{ route('admin.document-requests.release', $documentRequest) }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-success btn-sm" type="submit">Mark released</button>
                </form>
            @endif
            @if($documentRequest->document)
                <a class="btn btn-outline-secondary btn-sm" href="{{ route('admin.document-requests.pdf', $documentRequest) }}" target="_blank">Download PDF</a>
            @endif
            <form action="{{ route('admin.document-requests.archive', $documentRequest) }}" method="POST" class="d-inline" onsubmit="return confirm('Archive this transaction?');">
                @csrf
                <button class="btn btn-outline-dark btn-sm" type="submit">Archive</button>
            </form>
        </div>
    </div>
</div>
@endif

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <h2 class="h6 text-muted">Request details</h2>
                <p class="mb-1"><strong>Type:</strong> {{ $documentRequest->document_type }}</p>
                <p class="mb-1"><strong>Full name:</strong> {{ $documentRequest->full_name }}</p>
                <p class="mb-1"><strong>Address:</strong> {{ $documentRequest->address }}</p>
                <p class="mb-1"><strong>Purpose:</strong> {{ $documentRequest->purpose }}</p>
                <p class="mb-0"><strong>Date needed:</strong> {{ $documentRequest->date_needed->format('M j, Y') }}</p>
            </div>
        </div>
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h2 class="h6 text-muted">Internal notes</h2>
                <form method="POST" action="{{ route('admin.document-requests.notes', $documentRequest) }}">
                    @csrf
                    @method('PATCH')
                    <textarea name="admin_notes" class="form-control mb-2" rows="3" placeholder="Notes visible to resident when emailed">{{ old('admin_notes', $documentRequest->admin_notes) }}</textarea>
                    <button class="btn btn-sm btn-outline-primary" type="submit">Save notes</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        @if($documentRequest->document)
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body small">
                    <h2 class="h6 text-muted">Generated document</h2>
                    <p class="mb-1">Public ID: <code>{{ $documentRequest->document->public_id }}</code></p>
                    @if($qrDataUri && $verifyUrl)
                        <div class="text-center my-2">
                            <img src="{{ $qrDataUri }}" alt="Verification QR" class="img-fluid" style="max-width: 180px;">
                        </div>
                        <p class="mb-0 text-break">Verification: <a href="{{ $verifyUrl }}" target="_blank">{{ $verifyUrl }}</a></p>
                    @else
                        <p class="mb-0">Verification: <a href="{{ route('verify.show', $documentRequest->document->public_id) }}" target="_blank">{{ route('verify.show', $documentRequest->document->public_id) }}</a></p>
                    @endif
                </div>
            </div>
        @endif
        @if($documentRequest->payments->count())
            <div class="card border-0 shadow-sm">
                <div class="card-body small">
                    <h2 class="h6 text-muted">Payments</h2>
                    <ul class="mb-0 ps-3">
                        @foreach($documentRequest->payments as $p)
                            <li>{{ strtoupper($p->method) }} · {{ $p->reference_number }} · {{ $p->status }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif
    </div>
</div>

<p class="mt-3"><a href="{{ route('admin.document-requests.index') }}">← Back to list</a></p>
@endsection
