<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Appointment::with('user')->orderBy('appointment_date');

        if ($request->filled('from')) {
            $query->whereDate('appointment_date', '>=', $request->date('from'));
        }
        if ($request->filled('to')) {
            $query->whereDate('appointment_date', '<=', $request->date('to'));
        }

        $appointments = $query->paginate(20)->withQueryString();

        return view('admin.appointments.index', compact('appointments'));
    }

    public function update(Request $request, Appointment $appointment): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,confirmed,cancelled'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $appointment->update($data);

        return back()->with('success', 'Appointment updated.');
    }
}
