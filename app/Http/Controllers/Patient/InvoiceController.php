<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $invoices = Invoice::visibleTo($request->user())->with('doctor:id,name')->latest()->paginate(12);

        return view('patient.invoices', compact('invoices'));
    }
}
