<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\Prescription;
use Illuminate\Support\Facades\Gate;

class RecordController extends Controller
{
    public function appointment(Appointment $appointment)
    {
        Gate::authorize('view', $appointment);
        $appointment->load(['patient.patientProfile', 'doctor.doctorProfile', 'prescription', 'invoice', 'histories.author:id,name']);

        return view('records.appointment', ['a' => $appointment]);
    }

    public function prescription(Prescription $prescription)
    {
        Gate::authorize('view', $prescription);
        $prescription->load(['items', 'appointment', 'patient.patientProfile', 'doctor.doctorProfile']);

        return view('records.prescription', ['rx' => $prescription]);
    }

    public function invoice(Invoice $invoice)
    {
        Gate::authorize('view', $invoice);
        $invoice->load(['appointment', 'patient', 'doctor.doctorProfile']);

        return view('records.invoice', ['inv' => $invoice]);
    }
}
