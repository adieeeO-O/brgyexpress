@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
<h1 class="h3 mb-3">Resident dashboard</h1>
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Pending</div>
                <div class="fs-4 fw-bold text-warning">{{ $counts['pending'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Approved</div>
                <div class="fs-4 fw-bold text-primary">{{ $counts['approved'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Released</div>
                <div class="fs-4 fw-bold text-success">{{ $counts['released'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Rejected</div>
                <div class="fs-4 fw-bold text-danger">{{ $counts['rejected'] }}</div>
            </div>
        </div>
    </div>
</div>
<div class="d-flex flex-wrap gap-2 mb-4">
    <a class="btn btn-success" href="{{ route('resident.document-requests.create') }}">New document request</a>
    <a class="btn btn-outline-success" href="{{ route('resident.appointments.create') }}">Book appointment</a>
    <a class="btn btn-outline-secondary" href="{{ route('resident.payments.create') }}">Record payment</a>
</div>
<h2 class="h5">Recent requests</h2>
<div class="table-responsive card border-0 shadow-sm">
    <table class="table mb-0 align-middle">
        <thead class="table-light"><tr><th>Reference</th><th>Type</th><th>Status</th><th></th></tr></thead>
        <tbody>
            @forelse($recentRequests as $r)
                <tr>
                    <td>{{ $r->reference_code }}</td>
                    <td>{{ $r->document_type }}</td>
                    <td><span class="badge bg-secondary">{{ $r->status }}</span></td>
                    <td><a href="{{ route('resident.document-requests.show', $r) }}">View</a></td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-muted py-4">No requests yet. Start with a new document request.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
