@extends('layouts.dashboard')

@section('title', 'Record payment')

@section('content')
<h1 class="h3 mb-3">Record payment (simulated)</h1>
<form method="POST" action="{{ route('resident.payments.store') }}" class="card border-0 shadow-sm" style="max-width: 560px;">
    @csrf
    <div class="card-body p-4">
        <div class="mb-3">
            <label class="form-label">Link to request (optional)</label>
            <select name="document_request_id" class="form-select">
                <option value="">— General / not linked —</option>
                @foreach($requestIds as $dr)
                    <option value="{{ $dr->id }}" @selected((string) old('document_request_id', $prefill) === (string) $dr->id)>
                        {{ $dr->reference_code }} — {{ \Illuminate\Support\Str::limit($dr->document_type, 40) }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Channel</label>
            <select name="method" class="form-select" required>
                <option value="gcash" @selected(old('method') === 'gcash')>GCash</option>
                <option value="paymaya" @selected(old('method') === 'paymaya')>PayMaya / Maya</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Reference number</label>
            <input type="text" name="reference_number" value="{{ old('reference_number') }}" class="form-control" required placeholder="As shown on receipt">
        </div>
        <div class="mb-3">
            <label class="form-label">Amount (PHP)</label>
            <input type="number" step="0.01" min="0" name="amount" value="{{ old('amount', '50') }}" class="form-control" required>
        </div>
        <button class="btn btn-success" type="submit">Submit for verification</button>
        <a class="btn btn-link" href="{{ route('resident.payments.index') }}">Cancel</a>
    </div>
</form>
@endsection
