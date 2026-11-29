<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\InvoiceRequest;
use App\Http\Requests\MarkPaidRequest;
use App\Models\Appointment;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $f = $request->validate(['status' => ['nullable', 'in:unpaid,paid,cancelled']]);

        $invoices = Invoice::visibleTo($request->user())->with('patient:id,name')
            ->when($f['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->latest()->paginate(15)->withQueryString();

        $totals = [
            'paid' => Invoice::visibleTo($request->user())->where('status', 'paid')->sum('total'),
            'unpaid' => Invoice::visibleTo($request->user())->where('status', 'unpaid')->sum('total'),
        ];

        return view('doctor.invoices', ['invoices' => $invoices, 'status' => $f['status'] ?? null, 'totals' => $totals]);
    }

    public function create(Appointment $appointment)
    {
        Gate::authorize('create', [Invoice::class, $appointment]);

        if ($appointment->invoice) {
            return redirect()->route('records.invoice', $appointment->invoice);
        }

        $appointment->load('patient');
        $fee = auth()->user()->doctorProfile?->consultation_fee ?? 0;

        return view('doctor.invoice-create', ['a' => $appointment, 'fee' => $fee]);
    }

    public function store(InvoiceRequest $request, Appointment $appointment)
    {
        Gate::authorize('create', [Invoice::class, $appointment]);

        if ($appointment->invoice()->exists()) {
            return redirect()->route('records.invoice', $appointment->invoice)->with('warning', 'An invoice already exists for this visit.');
        }

        $d = $request->validated();
        $discount = (float) ($d['discount'] ?? 0);
        $paid = $request->boolean('mark_paid');

        $invoice = DB::transaction(fn () => Invoice::create([
            'invoice_number' => 'INV-'.now()->format('Ymd').'-'.strtoupper(Str::random(5)),
            'appointment_id' => $appointment->id,
            'doctor_id' => $appointment->doctor_id,
            'patient_id' => $appointment->patient_id,
            'amount' => $d['amount'],
            'discount' => $discount,
            'total' => max(0, (float) $d['amount'] - $discount),
            'status' => $paid ? 'paid' : 'unpaid',
            'payment_method' => $paid ? $d['payment_method'] : null,
            'payment_reference' => $paid ? ($d['payment_reference'] ?? null) : null,
            'paid_at' => $paid ? now() : null,
            'notes' => $d['notes'] ?? null,
        ]));

        return redirect()->route('records.invoice', $invoice)->with('success', 'Invoice created.');
    }

    public function markPaid(MarkPaidRequest $request, Invoice $invoice)
    {
        Gate::authorize('markPaid', $invoice);

        $invoice->update([
            'status' => 'paid',
            'payment_method' => $request->validated('payment_method'),
            'payment_reference' => $request->validated('payment_reference'),
            'paid_at' => now(),
        ]);

        return back()->with('success', 'Payment recorded.');
    }
}
