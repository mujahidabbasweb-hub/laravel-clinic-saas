<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Http\Request;

class OverviewController extends Controller
{
    public function patients(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $patients = User::where('role', 'patient')
            ->with('patientProfile')->withCount('patientAppointments')
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")->orWhere('phone', 'like', "%{$q}%")))
            ->latest()->paginate(15)->withQueryString();

        return view('admin.patients', compact('patients', 'q'));
    }

    public function appointments(Request $request)
    {
        $f = $request->validate([
            'status' => ['nullable', 'in:'.implode(',', Appointment::STATUSES)],
            'date' => ['nullable', 'date'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $appointments = Appointment::with(['patient:id,name', 'doctor:id,name'])
            ->when($f['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($f['date'] ?? null, fn ($q, $v) => $q->whereDate('appointment_date', $v))
            ->when($f['q'] ?? null, fn ($q, $v) => $q->where(fn ($w) => $w->where('code', 'like', "%{$v}%")
                ->orWhereHas('patient', fn ($p) => $p->where('name', 'like', "%{$v}%"))
                ->orWhereHas('doctor', fn ($d) => $d->where('name', 'like', "%{$v}%"))))
            ->orderByDesc('appointment_date')->orderByDesc('start_time')
            ->paginate(15)->withQueryString();

        return view('admin.appointments', ['appointments' => $appointments, 'f' => $f]);
    }

    public function invoices(Request $request)
    {
        $f = $request->validate(['status' => ['nullable', 'in:unpaid,paid,cancelled'], 'q' => ['nullable', 'string', 'max:100']]);

        $invoices = Invoice::with(['patient:id,name', 'doctor:id,name'])
            ->when($f['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($f['q'] ?? null, fn ($q, $v) => $q->where('invoice_number', 'like', "%{$v}%"))
            ->latest()->paginate(15)->withQueryString();

        $totals = [
            'paid' => Invoice::where('status', 'paid')->sum('total'),
            'unpaid' => Invoice::where('status', 'unpaid')->sum('total'),
        ];

        return view('admin.invoices', compact('invoices', 'f', 'totals'));
    }
}
