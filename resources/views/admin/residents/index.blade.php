@extends('layouts.dashboard')

@section('title', 'Residents')

@section('content')
<h1 class="h3 mb-3">Residents</h1>
<form method="GET" class="row g-2 align-items-end mb-3">
    <div class="col-auto">
        <label class="form-label small mb-0">Search</label>
        <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Name or email">
    </div>
    <div class="col-auto">
        <label class="form-label small mb-0">Active</label>
        <select name="active" class="form-select form-select-sm">
            <option value="">Any</option>
            <option value="1" @selected(request('active') === '1')>Active</option>
            <option value="0" @selected(request('active') === '0')>Inactive</option>
        </select>
    </div>
    <div class="col-auto">
        <button class="btn btn-sm btn-outline-secondary" type="submit">Filter</button>
    </div>
</form>
<div class="table-responsive card border-0 shadow-sm">
    <table class="table mb-0 align-middle">
        <thead class="table-light">
            <tr><th>Name</th><th>Email</th><th>Phone</th><th>Status</th><th></th></tr>
        </thead>
        <tbody>
            @foreach($residents as $r)
                <tr>
                    <td>{{ $r->name }}</td>
                    <td>{{ $r->email }}</td>
                    <td>{{ $r->phone ?? '—' }}</td>
                    <td>
                        @if($r->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
                    <td><a href="{{ route('admin.residents.edit', $r) }}">Edit</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $residents->withQueryString()->links() }}</div>
@endsection
