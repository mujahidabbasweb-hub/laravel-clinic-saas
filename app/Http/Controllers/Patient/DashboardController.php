<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\Prescription;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $me = auth()->user()->load('patientProfile');

        $upcoming = Appointment::visibleTo($me)->with('doctor.doctorProfile')
            ->where('appointment_date', '>=', today())
            ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
            ->orderBy('appointment_date')->orderBy('start_time')->take(5)->get();

        $stats = [
            'upcoming' => $upcoming->count(),
            'visits' => Appointment::visibleTo($me)->where('status', 'completed')->count(),
            'prescriptions' => Prescription::visibleTo($me)->count(),
            'due' => Invoice::visibleTo($me)->where('status', 'unpaid')->sum('total'),
        ];

        return view('patient.dashboard', compact('me', 'upcoming', 'stats'));
    }
}
