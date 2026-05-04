@extends('layouts.dashboard')

@section('title', 'Document requests')

@section('content')
<h1 class="h3 mb-3">Document requests</h1>
<form method="GET" class="row g-2 align-items-end mb-3">
    <div class="col-auto">
        <label class="form-label small mb-0">Search</label>
        <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Ref or name">
    </div>
    <div class="col-auto">
        <label class="form-label small mb-0">Status</label>
        <select name="status" class="form-select form-select-sm">
            <option value="">All</option>
            @foreach(['pending','approved','released','rejected'] as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto">
        <div class="form-check mt-4">
            <input class="form-check-input" type="checkbox" name="archived" value="1" id="archived" @checked(request('archived'))>
            <label class="form-check-label small" for="archived">Archived only</label>
        </div>
    </div>
    <div class="col-auto">
        <button class="btn btn-sm btn-outline-secondary" type="submit">Filter</button>
    </div>
</form>
<div class="table-responsive card border-0 shadow-sm">
    <table class="table mb-0 align-middle small">
        <thead class="table-light">
            <tr><th>Reference</th><th>Resident</th><th>Type</th><th>Status</th><th>Date</th><th></th></tr>
        </thead>
        <tbody>
            @forelse($requests as $r)
                <tr>
                    <td>{{ $r->reference_code }}</td>
                    <td>{{ $r->user->name }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($r->document_type, 24) }}</td>
                    <td><span class="badge bg-secondary">{{ $r->status }}</span></td>
                    <td>{{ $r->created_at->format('M j') }}</td>
                    <td><a href="{{ route('admin.document-requests.show', $r) }}">Process</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-muted py-4">No requests.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $requests->withQueryString()->links() }}</div>
@endsection
