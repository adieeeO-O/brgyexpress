@extends('layouts.dashboard')

@section('title', 'Admin')

@section('content')
<h1 class="h3 mb-3">Barangay office dashboard</h1>
<div class="row g-3 mb-4">
    <div class="col-6 col-md-2">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body py-3">
                <div class="text-muted small">Total (active)</div>
                <div class="fs-3 fw-bold">{{ $summary['total'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body py-3">
                <div class="text-muted small">Pending</div>
                <div class="fs-3 fw-bold text-warning">{{ $summary['pending'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body py-3">
                <div class="text-muted small">Approved</div>
                <div class="fs-3 fw-bold text-primary">{{ $summary['approved'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body py-3">
                <div class="text-muted small">Released</div>
                <div class="fs-3 fw-bold text-success">{{ $summary['released'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body py-3">
                <div class="text-muted small">Rejected</div>
                <div class="fs-3 fw-bold text-danger">{{ $summary['rejected'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body py-3">
                <div class="text-muted small">Residents</div>
                <div class="fs-3 fw-bold">{{ $residentsCount }}</div>
            </div>
        </div>
    </div>
</div>
<div class="row g-3">
    <div class="col-lg-7">
        <h2 class="h5">Recent document activity</h2>
        <div class="table-responsive card border-0 shadow-sm">
            <table class="table mb-0 align-middle small">
                <thead class="table-light"><tr><th>Ref</th><th>Resident</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @foreach($recentRequests as $r)
                        <tr>
                            <td>{{ $r->reference_code }}</td>
                            <td>{{ $r->user->name }}</td>
                            <td><span class="badge bg-secondary">{{ $r->status }}</span></td>
                            <td><a href="{{ route('admin.document-requests.show', $r) }}">Open</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            <a class="btn btn-success btn-sm" href="{{ route('admin.document-requests.index') }}">Process requests</a>
        </div>
    </div>
    <div class="col-lg-5">
        <h2 class="h5">Payments awaiting verification</h2>
        @forelse($pendingPayments as $p)
            <div class="card border-0 shadow-sm mb-2">
                <div class="card-body py-2 small">
                    <strong>{{ $p->user->name }}</strong> — ₱{{ number_format($p->amount, 2) }} ({{ strtoupper($p->method) }})<br>
                    <code>{{ $p->reference_number }}</code>
                    <div class="mt-2">
                        <form action="{{ route('admin.payments.verify', $p) }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-success">Verify</button>
                        </form>
                        <form action="{{ route('admin.payments.reject', $p) }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-outline-danger">Reject</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted small">No pending payments.</p>
        @endforelse
        <a class="btn btn-outline-secondary btn-sm" href="{{ route('admin.payments.index') }}">All payments</a>
    </div>
</div>
@endsection
