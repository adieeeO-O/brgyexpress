@extends('layouts.dashboard')

@section('title', 'Edit resident')

@section('content')
<h1 class="h3 mb-3">Edit resident</h1>
<form method="POST" action="{{ route('admin.residents.update', $resident) }}" class="card border-0 shadow-sm" style="max-width: 560px;">
    @csrf
    @method('PUT')
    <div class="card-body p-4">
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" value="{{ old('name', $resident->name) }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email', $resident->email) }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" value="{{ old('phone', $resident->phone) }}" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Address</label>
            <textarea name="address" class="form-control" rows="2">{{ old('address', $resident->address) }}</textarea>
        </div>
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $resident->is_active))>
            <label class="form-check-label" for="is_active">Account active</label>
        </div>
        <button class="btn btn-success" type="submit">Save</button>
        <a class="btn btn-link" href="{{ route('admin.residents.index') }}">Cancel</a>
    </div>
</form>
@endsection
