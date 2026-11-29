<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateAppointmentStatusRequest;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $f = $request->validate([
            'date' => ['nullable', 'date'],
            'status' => ['nullable', 'in:'.implode(',', Appointment::STATUSES)],
            'view' => ['nullable', 'in:day,upcoming,all'],
        ]);

        $view = $f['view'] ?? 'day';
        $date = $f['date'] ?? today()->toDateString();

        $appointments = Appointment::visibleTo($request->user())
            ->with(['patient:id,name,phone', 'prescription:id,appointment_id', 'invoice:id,appointment_id,status'])
            ->when($view === 'day', fn ($q) => $q->whereDate('appointment_date', $date))
            ->when($view === 'upcoming', fn ($q) => $q->where('appointment_date', '>=', today())->whereIn('status', ['pending', 'confirmed', 'checked_in']))
            ->when($f['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->orderBy('appointment_date')->orderBy('start_time')
            ->paginate(20)->withQueryString();

        return view('doctor.appointments', ['appointments' => $appointments, 'date' => $date, 'view' => $view, 'status' => $f['status'] ?? null]);
    }

    public function updateStatus(UpdateAppointmentStatusRequest $request, Appointment $appointment)
    {
        Gate::authorize('updateStatus', $appointment);

        $appointment->transitionTo($request->validated('status'), $request->user()->id, $request->validated('note'));

        return back()->with('success', 'Appointment marked as '.str_replace('_', ' ', $appointment->status).'.');
    }
}
