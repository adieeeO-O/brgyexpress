@extends('layouts.dashboard')

@section('title', 'SMS (mock)')

@section('content')
<h1 class="h3 mb-3">Simulated SMS log</h1>
<p class="text-muted small">No live SMS gateway—messages are stored here for demo and audit.</p>
<div class="table-responsive card border-0 shadow-sm">
    <table class="table mb-0 align-middle small">
        <thead class="table-light">
            <tr><th>Time</th><th>Phone</th><th>User</th><th>Message</th></tr>
        </thead>
        <tbody>
            @forelse($logs as $log)
                <tr>
                    <td>{{ $log->created_at->format('M j, Y g:i A') }}</td>
                    <td>{{ $log->phone ?? '—' }}</td>
                    <td>{{ $log->user?->name ?? '—' }}</td>
                    <td>{{ $log->message }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-muted py-4">No simulated SMS yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $logs->links() }}</div>
@endsection
