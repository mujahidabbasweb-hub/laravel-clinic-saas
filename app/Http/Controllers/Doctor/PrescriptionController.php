<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\PrescriptionRequest;
use App\Models\Appointment;
use App\Models\Prescription;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class PrescriptionController extends Controller
{
    public function create(Appointment $appointment)
    {
        Gate::authorize('create', [Prescription::class, $appointment]);

        if ($appointment->prescription) {
            return redirect()->route('records.prescription', $appointment->prescription);
        }

        $appointment->load('patient.patientProfile');

        return view('doctor.prescription-create', ['a' => $appointment]);
    }

    public function store(PrescriptionRequest $request, Appointment $appointment)
    {
        Gate::authorize('create', [Prescription::class, $appointment]);

        if ($appointment->prescription()->exists()) {
            return redirect()->route('records.prescription', $appointment->prescription)->with('warning', 'A prescription already exists for this visit.');
        }

        $d = $request->validated();

        $rx = DB::transaction(function () use ($d, $appointment, $request) {
            $rx = Prescription::create([
                'appointment_id' => $appointment->id,
                'doctor_id' => $appointment->doctor_id,
                'patient_id' => $appointment->patient_id,
                'diagnosis' => $d['diagnosis'],
                'advice' => $d['advice'] ?? null,
                'follow_up_date' => $d['follow_up_date'] ?? null,
            ]);

            foreach ($d['items'] as $item) {
                $rx->items()->create($item);
            }

            if ($request->boolean('mark_completed') && $appointment->canTransitionTo('completed')) {
                $appointment->transitionTo('completed', $request->user()->id, 'Prescription issued');
            }

            return $rx;
        });

        return redirect()->route('records.prescription', $rx)->with('success', 'Prescription saved.');
    }
}
