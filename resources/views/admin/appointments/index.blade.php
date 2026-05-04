@extends('layouts.dashboard')

@section('title', 'Appointments')

@section('content')
<h1 class="h3 mb-3">Appointment schedules</h1>
<form method="GET" class="row g-2 align-items-end mb-3">
    <div class="col-auto">
        <label class="form-label small mb-0">From</label>
        <input type="date" name="from" value="{{ request('from') }}" class="form-control form-control-sm">
    </div>
    <div class="col-auto">
        <label class="form-label small mb-0">To</label>
        <input type="date" name="to" value="{{ request('to') }}" class="form-control form-control-sm">
    </div>
    <div class="col-auto">
        <button class="btn btn-sm btn-outline-secondary" type="submit">Filter</button>
    </div>
</form>
<div class="table-responsive card border-0 shadow-sm">
    <table class="table mb-0 align-middle small">
        <thead class="table-light">
            <tr><th>Date</th><th>Slot</th><th>Resident</th><th>Purpose</th><th>Status</th><th></th></tr>
        </thead>
        <tbody>
            @forelse($appointments as $a)
                <tr>
                    <td>{{ $a->appointment_date->format('M j, Y') }}</td>
                    <td>{{ $a->time_slot }}</td>
                    <td>{{ $a->user->name }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($a->purpose, 60) }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.appointments.update', $a) }}" class="d-flex gap-1 flex-wrap align-items-center">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="form-select form-select-sm" style="min-width: 8rem;">
                                @foreach(['pending','confirmed','cancelled'] as $s)
                                    <option value="{{ $s }}" @selected($a->status === $s)>{{ $s }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-sm btn-outline-primary" type="submit">OK</button>
                        </form>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#appt-{{ $a->id }}">Notes</button>
                    </td>
                </tr>
                <tr class="collapse" id="appt-{{ $a->id }}">
                    <td colspan="6" class="bg-light">
                        <form method="POST" action="{{ route('admin.appointments.update', $a) }}" class="p-2">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="{{ $a->status }}">
                            <label class="form-label small mb-0">Office notes</label>
                            <textarea name="notes" class="form-control form-control-sm mb-1" rows="2">{{ old('notes', $a->notes) }}</textarea>
                            <button class="btn btn-sm btn-secondary" type="submit">Save notes</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-muted py-4">No appointments.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $appointments->withQueryString()->links() }}</div>
@endsection
