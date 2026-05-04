@extends('layouts.dashboard')

@section('title', 'New request')

@section('content')
<h1 class="h3 mb-3">New document request</h1>
<form method="POST" action="{{ route('resident.document-requests.store') }}" class="card border-0 shadow-sm" style="max-width: 640px;">
    @csrf
    <div class="card-body p-4">
        <div class="mb-3">
            <label class="form-label">Full name</label>
            <input type="text" name="full_name" value="{{ old('full_name', auth()->user()->name) }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Address</label>
            <textarea name="address" class="form-control" rows="2" required>{{ old('address', auth()->user()->address) }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Document type</label>
            <select name="document_type" class="form-select" required>
                <option value="">— Select —</option>
                @foreach($types as $t)
                    <option value="{{ $t }}" @selected(old('document_type') === $t)>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Purpose</label>
            <textarea name="purpose" class="form-control" rows="3" required>{{ old('purpose') }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Date needed</label>
            <input type="date" name="date_needed" value="{{ old('date_needed') }}" class="form-control" required>
        </div>
        <button class="btn btn-success" type="submit">Submit request</button>
        <a class="btn btn-link" href="{{ route('resident.document-requests.index') }}">Cancel</a>
    </div>
</form>
@endsection
