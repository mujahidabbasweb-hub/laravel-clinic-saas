@extends('layouts.app')
@section('title', 'Invoice '.$inv->invoice_number)
@section('content')
@php
$dp = $inv->doctor->doctorProfile;
$me = auth()->user();
$msg = "Invoice {$inv->invoice_number} from {$inv->doctor->name}: ".\App\Support\Fmt::money($inv->total, 2).' ('.strtoupper($inv->status).'). Visit date: '.$inv->appointment->appointment_date->format('d M Y').'.';
@endphp
<div class="mb-4 flex flex-wrap gap-2 print:hidden">
  <button onclick="window.print()" class="btn btn-primary btn-sm">Print or save as PDF</button>
  <a class="btn btn-ghost btn-sm" target="_blank" rel="noopener noreferrer" href="{{ \App\Support\WhatsApp::url($me->isDoctor() ? $inv->patient->phone : null, $msg) }}">Share on WhatsApp</a>
  <a href="{{ url()->previous() }}" class="btn btn-ghost btn-sm">Back</a>
</div>
<article class="card mx-auto max-w-3xl">
  <header class="flex flex-wrap items-start justify-between gap-3 border-b-2 border-forest-700 pb-4">
    <div><h1 class="font-display text-2xl font-bold text-forest-800">{{ $dp?->clinic_name ?: $inv->doctor->name }}</h1><p class="text-sm text-stone-500">{{ $inv->doctor->name }} · {{ $dp?->specialization }}</p><p class="text-xs text-stone-500">{{ $dp?->clinic_address }}, {{ $dp?->city }}</p></div>
    <div class="text-right"><p class="font-display text-xl font-bold text-forest-800">INVOICE</p><p class="text-sm font-medium">{{ $inv->invoice_number }}</p><p class="text-xs text-stone-500">{{ $inv->created_at->format('d M Y') }}</p><div class="mt-2"><x-status-badge :status="$inv->status" /></div></div>
  </header>
  <section class="grid gap-3 py-4 text-sm sm:grid-cols-2">
    <p><span class="text-stone-500">Billed to</span><br><strong>{{ $inv->patient->name }}</strong><br>{{ $inv->patient->phone }}</p>
    <p><span class="text-stone-500">Visit</span><br>{{ $inv->appointment->appointment_date->format('D d M Y') }}, {{ \App\Support\Fmt::time($inv->appointment->start_time) }}<br>Ref {{ $inv->appointment->code }}</p>
  </section>
  <table class="min-w-full text-sm">
    <thead><tr class="border-y border-line bg-alabaster text-left text-xs text-stone-500"><th class="px-3 py-2">Description</th><th class="px-3 py-2 text-right">Amount</th></tr></thead>
    <tbody>
      <tr class="border-b border-line"><td class="px-3 py-3">Consultation{{ $inv->notes ? ' · '.$inv->notes : '' }}</td><td class="px-3 py-3 text-right">{{ \App\Support\Fmt::money($inv->amount, 2) }}</td></tr>
      @if ((float) $inv->discount > 0)<tr class="border-b border-line"><td class="px-3 py-3">Discount</td><td class="px-3 py-3 text-right">- {{ \App\Support\Fmt::money($inv->discount, 2) }}</td></tr>@endif
      <tr><td class="px-3 py-3 text-right font-semibold">Total</td><td class="px-3 py-3 text-right font-display text-xl font-bold text-forest-800">{{ \App\Support\Fmt::money($inv->total, 2) }}</td></tr>
    </tbody>
  </table>
  <section class="mt-4 rounded-xl bg-forest-50 p-4 text-sm print:border print:bg-white">
    @if ($inv->status === 'paid')
      <p><strong>Paid</strong> via {{ $inv->methodLabel() }} on {{ $inv->paid_at?->format('d M Y, h:i A') }}@if($inv->payment_reference) · Ref: {{ $inv->payment_reference }}@endif</p>
    @else
      <p><strong>Payment pending.</strong> Accepted: {{ implode(', ', config('clinic.payment_methods')) }}.</p>
    @endif
  </section>

  @can('markPaid', $inv)
  <form method="POST" action="{{ route('doctor.invoices.pay', $inv) }}" class="mt-4 grid gap-3 rounded-xl border border-line p-4 sm:grid-cols-3 print:hidden">
    @csrf @method('PATCH')
    <div><label class="label" for="pm">Method</label><select id="pm" name="payment_method" class="input" required>@foreach (config('clinic.payment_methods') as $k => $v)<option value="{{ $k }}">{{ $v }}</option>@endforeach</select></div>
    <div><label class="label" for="pr">Reference / TID</label><input id="pr" name="payment_reference" maxlength="80" class="input"></div>
    <div class="flex items-end"><button class="btn btn-accent w-full">Record payment</button></div>
  </form>
  @endcan
  <p class="mt-6 text-center text-xs text-stone-400">Computer-generated invoice. Thank you for choosing {{ config('clinic.name') }}.</p>
</article>
@endsection
