@extends('layouts.dashboard')

@section('title', 'Payments')

@section('content')
<h1 class="h3 mb-3">Payment verification</h1>
<form method="GET" class="mb-3">
    <label class="form-label small">Status</label>
    <select name="status" class="form-select form-select-sm d-inline-block w-auto" onchange="this.form.submit()">
        <option value="">All</option>
        @foreach(['pending','verified','rejected'] as $s)
            <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
        @endforeach
    </select>
</form>
<div class="table-responsive card border-0 shadow-sm">
    <table class="table mb-0 align-middle small">
        <thead class="table-light">
            <tr><th>Date</th><th>Resident</th><th>Method</th><th>Reference</th><th>Amount</th><th>Request</th><th>Status</th><th></th></tr>
        </thead>
        <tbody>
            @forelse($payments as $p)
                <tr>
                    <td>{{ $p->created_at->format('M j, Y') }}</td>
                    <td>{{ $p->user->name }}</td>
                    <td>{{ strtoupper($p->method) }}</td>
                    <td><code>{{ $p->reference_number }}</code></td>
                    <td>₱{{ number_format($p->amount, 2) }}</td>
                    <td>{{ $p->documentRequest?->reference_code ?? '—' }}</td>
                    <td><span class="badge bg-secondary">{{ $p->status }}</span></td>
                    <td>
                        @if($p->status === 'pending')
                            <form action="{{ route('admin.payments.verify', $p) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-success" type="submit">Verify</button>
                            </form>
                            <form action="{{ route('admin.payments.reject', $p) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-outline-danger" type="submit">Reject</button>
                            </form>
                        @else
                            <span class="text-muted">{{ $p->verified_at?->format('M j') }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-muted py-4">No payments.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $payments->withQueryString()->links() }}</div>
@endsection
