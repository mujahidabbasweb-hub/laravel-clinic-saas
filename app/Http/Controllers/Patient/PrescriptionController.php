<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Prescription;
use Illuminate\Http\Request;

class PrescriptionController extends Controller
{
    public function index(Request $request)
    {
        $prescriptions = Prescription::visibleTo($request->user())
            ->with(['doctor.doctorProfile', 'appointment', 'items'])
            ->latest()->paginate(12);

        return view('patient.prescriptions', compact('prescriptions'));
    }
}
