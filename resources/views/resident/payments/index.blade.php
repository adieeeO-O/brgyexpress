@extends('layouts.dashboard')

@section('title', 'Payments')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Payment records</h1>
    <a class="btn btn-success btn-sm" href="{{ route('resident.payments.create') }}">Add payment</a>
</div>
<p class="text-muted small">Enter GCash or PayMaya reference numbers for manual verification by the barangay.</p>
<div class="table-responsive card border-0 shadow-sm">
    <table class="table mb-0 align-middle">
        <thead class="table-light">
            <tr><th>Date</th><th>Method</th><th>Reference</th><th>Amount</th><th>Status</th></tr>
        </thead>
        <tbody>
            @forelse($payments as $p)
                <tr>
                    <td>{{ $p->created_at->format('M j, Y') }}</td>
                    <td>{{ strtoupper($p->method) }}</td>
                    <td><code>{{ $p->reference_number }}</code></td>
                    <td>₱{{ number_format($p->amount, 2) }}</td>
                    <td><span class="badge bg-secondary">{{ $p->status }}</span></td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-muted py-4">No payments recorded.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $payments->links() }}</div>
@endsection
