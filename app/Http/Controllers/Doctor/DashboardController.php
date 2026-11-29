<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Invoice;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $me = auth()->user();

        $today = Appointment::visibleTo($me)->with('patient:id,name,phone')
            ->whereDate('appointment_date', today())
            ->whereNotIn('status', ['cancelled'])
            ->orderBy('start_time')->get();

        $stats = [
            'today' => $today->count(),
            'waiting' => $today->where('status', 'checked_in')->count(),
            'pending' => Appointment::visibleTo($me)->where('status', 'pending')->where('appointment_date', '>=', today())->count(),
            'unpaid' => Invoice::visibleTo($me)->where('status', 'unpaid')->sum('total'),
            'month' => Invoice::visibleTo($me)->where('status', 'paid')->where('paid_at', '>=', now()->startOfMonth())->sum('total'),
        ];

        return view('doctor.dashboard', compact('today', 'stats'));
    }
}
