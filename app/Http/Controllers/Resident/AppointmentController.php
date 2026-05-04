<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Services\SmsMockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function index(): View
    {
        $appointments = Appointment::where('user_id', Auth::id())
            ->orderByDesc('appointment_date')
            ->paginate(12);

        return view('resident.appointments.index', compact('appointments'));
    }

    public function create(): View
    {
        $slots = config('brgyexpress.time_slots');

        return view('resident.appointments.create', compact('slots'));
    }

    public function store(Request $request, SmsMockService $sms): RedirectResponse
    {
        $data = $request->validate([
            'purpose' => ['required', 'string', 'max:1000'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'time_slot' => ['required', 'string', 'max:40'],
        ]);

        $data['user_id'] = Auth::id();
        $data['status'] = 'pending';

        $appointment = Appointment::create($data);

        $sms->send(Auth::user(), Auth::user()->phone, 'BrgyExpress: Appointment scheduled on '.$appointment->appointment_date->format('M j, Y').' ('.$appointment->time_slot.'). Pending barangay confirmation.');

        return redirect()->route('resident.appointments.index')->with('success', 'Appointment request submitted.');
    }
}
