@extends('layouts.dashboard')

@section('title', 'My requests')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h1 class="h3 mb-0">Document requests</h1>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary btn-sm" href="{{ request('archived') ? route('resident.document-requests.index') : route('resident.document-requests.index', ['archived' => 1]) }}">
            {{ request('archived') ? 'Active only' : 'Show archived' }}
        </a>
        <a class="btn btn-success btn-sm" href="{{ route('resident.document-requests.create') }}">New request</a>
    </div>
</div>
<div class="table-responsive card border-0 shadow-sm">
    <table class="table mb-0 align-middle">
        <thead class="table-light">
            <tr><th>Reference</th><th>Type</th><th>Date needed</th><th>Status</th><th></th></tr>
        </thead>
        <tbody>
            @forelse($requests as $r)
                <tr>
                    <td>{{ $r->reference_code }}</td>
                    <td>{{ $r->document_type }}</td>
                    <td>{{ $r->date_needed->format('M j, Y') }}</td>
                    <td><span class="badge bg-secondary">{{ $r->status }}</span></td>
                    <td><a href="{{ route('resident.document-requests.show', $r) }}">View</a></td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-muted py-4">No requests found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $requests->withQueryString()->links() }}</div>
@endsection
