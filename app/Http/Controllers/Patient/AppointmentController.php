<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $appointments = Appointment::visibleTo($request->user())
            ->with(['doctor.doctorProfile', 'prescription:id,appointment_id', 'invoice:id,appointment_id,status'])
            ->orderByDesc('appointment_date')->orderByDesc('start_time')
            ->paginate(12);

        return view('patient.appointments', compact('appointments'));
    }

    public function cancel(Request $request, Appointment $appointment)
    {
        Gate::authorize('cancel', $appointment);
        $appointment->transitionTo('cancelled', $request->user()->id, 'Cancelled by patient');

        return back()->with('success', 'Appointment cancelled. The slot is open again.');
    }
}
