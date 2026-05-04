@extends('layouts.guest')

@section('title', 'Verify document')

@section('content')
<div class="container py-5" style="max-width: 560px;">
    <h1 class="h4 mb-3">Document verification</h1>
    @if($document)
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <p class="mb-1"><span class="badge {{ $valid ? 'bg-success' : 'bg-danger' }}">{{ $valid ? 'Valid' : 'Invalid' }}</span></p>
                <h2 class="h5">{{ $document->resident_name }}</h2>
                <p class="text-muted small mb-0">Document ID: <code>{{ $document->public_id }}</code></p>
                <p class="text-muted small">Type: {{ $document->document_type }}</p>
                <hr>
                <p class="small mb-0">Request status: <strong>{{ $document->documentRequest->status ?? 'n/a' }}</strong></p>
                @if(! $valid)
                    <p class="small text-danger mt-2 mb-0">This record is not valid for use. The request may be pending, not yet released, rejected, or archived.</p>
                @endif
            </div>
        </div>
    @else
        <div class="alert alert-warning">No document found for this code.</div>
    @endif
    <p class="mt-3 small"><a href="{{ route('home') }}">Back to home</a></p>
</div>
@endsection
