<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $me = $request->user();
        $q = trim((string) $request->query('q', ''));

        // Only patients who have booked with THIS doctor.
        $patients = User::whereIn('id', Appointment::where('doctor_id', $me->id)->select('patient_id'))
            ->with('patientProfile')
            ->withCount(['patientAppointments as visits' => fn ($a) => $a->where('doctor_id', $me->id)])
            ->withMax(['patientAppointments as last_visit' => fn ($a) => $a->where('doctor_id', $me->id)], 'appointment_date')
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('phone', 'like', "%{$q}%")))
            ->orderBy('name')->paginate(20)->withQueryString();

        return view('doctor.patients', compact('patients', 'q'));
    }
}
