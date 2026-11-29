<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\DoctorProfile;
use App\Models\Invoice;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'doctors' => User::where('role', 'doctor')->count(),
            'patients' => User::where('role', 'patient')->count(),
            'today' => Appointment::whereDate('appointment_date', today())->count(),
            'revenue' => Invoice::where('status', 'paid')->sum('total'),
            'outstanding' => Invoice::where('status', 'unpaid')->sum('total'),
            'incomplete' => DoctorProfile::where('is_complete', false)->count(),
        ];

        $recent = Appointment::with(['patient:id,name', 'doctor:id,name'])->latest()->take(8)->get();

        return view('admin.dashboard', compact('stats', 'recent'));
    }
}
