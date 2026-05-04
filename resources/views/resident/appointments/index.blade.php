@extends('layouts.dashboard')

@section('title', 'Appointments')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Appointments</h1>
    <a class="btn btn-success btn-sm" href="{{ route('resident.appointments.create') }}">Schedule</a>
</div>
<div class="table-responsive card border-0 shadow-sm">
    <table class="table mb-0 align-middle">
        <thead class="table-light">
            <tr><th>Date</th><th>Slot</th><th>Status</th><th>Purpose</th></tr>
        </thead>
        <tbody>
            @forelse($appointments as $a)
                <tr>
                    <td>{{ $a->appointment_date->format('M j, Y') }}</td>
                    <td>{{ $a->time_slot }}</td>
                    <td><span class="badge bg-secondary">{{ $a->status }}</span></td>
                    <td class="small">{{ \Illuminate\Support\Str::limit($a->purpose, 80) }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-muted py-4">No appointments yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $appointments->links() }}</div>
@endsection
