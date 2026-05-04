@extends('layouts.dashboard')

@section('title', 'Book appointment')

@section('content')
<h1 class="h3 mb-3">Schedule an appointment</h1>
<form method="POST" action="{{ route('resident.appointments.store') }}" class="card border-0 shadow-sm" style="max-width: 560px;">
    @csrf
    <div class="card-body p-4">
        <div class="mb-3">
            <label class="form-label">Purpose of visit</label>
            <textarea name="purpose" class="form-control" rows="3" required>{{ old('purpose') }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Preferred date</label>
            <input type="date" name="appointment_date" value="{{ old('appointment_date') }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Time slot</label>
            <select name="time_slot" class="form-select" required>
                @foreach($slots as $s)
                    <option value="{{ $s }}" @selected(old('time_slot') === $s)>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-success" type="submit">Submit</button>
        <a class="btn btn-link" href="{{ route('resident.appointments.index') }}">Cancel</a>
    </div>
</form>
@endsection
