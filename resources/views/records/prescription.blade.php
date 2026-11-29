@extends('layouts.app')
@section('title', 'Prescription')
@section('content')
@php $dp = $rx->doctor->doctorProfile; @endphp
<div class="mb-4 flex gap-2 print:hidden"><button onclick="window.print()" class="btn btn-primary btn-sm">Print or save as PDF</button><a href="{{ url()->previous() }}" class="btn btn-ghost btn-sm">Back</a></div>
<article class="card mx-auto max-w-3xl">
  <header class="border-b-2 border-forest-700 pb-4">
    <div class="flex flex-wrap items-start justify-between gap-3">
      <div><h1 class="font-display text-2xl font-bold text-forest-800">{{ $rx->doctor->name }}</h1><p class="text-sm font-medium text-forest-700">{{ $dp?->specialization }}@if($dp?->qualification) · {{ $dp->qualification }}@endif</p>
        <p class="text-xs text-stone-500">{{ $dp?->clinic_name }} {{ $dp?->clinic_address }}, {{ $dp?->city }}@if($rx->doctor->phone) · {{ $rx->doctor->phone }}@endif</p></div>
      <div class="text-right text-xs text-stone-500"><p class="font-semibold">Prescription</p><p>{{ $rx->created_at->format('d M Y') }}</p><p>Ref {{ $rx->appointment->code }}</p></div>
    </div>
  </header>
  <section class="grid gap-3 border-b border-line py-4 text-sm sm:grid-cols-3">
    <p><span class="text-stone-500">Patient</span><br><strong>{{ $rx->patient->name }}</strong></p>
    <p><span class="text-stone-500">Gender / DOB</span><br>{{ ucfirst($rx->patient->patientProfile?->gender ?? '—') }} / {{ $rx->patient->patientProfile?->date_of_birth?->format('d M Y') ?? '—' }}</p>
    <p><span class="text-stone-500">Diagnosis</span><br><strong>{{ $rx->diagnosis }}</strong></p>
  </section>
  <section class="py-4">
    <h2 class="mb-2 font-display text-lg font-bold text-forest-800">Rx</h2>
    <table class="min-w-full text-sm"><thead><tr class="border-b border-line text-left text-xs text-stone-500"><th class="py-2 pr-3">#</th><th class="py-2 pr-3">Medicine</th><th class="py-2 pr-3">Dose</th><th class="py-2 pr-3">Frequency</th><th class="py-2">Duration</th></tr></thead>
    <tbody>@foreach ($rx->items as $i => $it)<tr class="border-b border-line align-top"><td class="py-2 pr-3">{{ $i + 1 }}</td><td class="py-2 pr-3 font-medium">{{ $it->medicine }}@if($it->instructions)<span class="block text-xs font-normal text-stone-500">{{ $it->instructions }}</span>@endif</td><td class="py-2 pr-3">{{ $it->dosage }}</td><td class="py-2 pr-3">{{ $it->frequency }}</td><td class="py-2">{{ $it->duration }}</td></tr>@endforeach</tbody></table>
  </section>
  @if ($rx->advice)<section class="pb-4 text-sm"><h2 class="font-semibold text-forest-800">Advice</h2><p class="mt-1 whitespace-pre-line">{{ $rx->advice }}</p></section>@endif
  @if ($rx->follow_up_date)<p class="pb-4 text-sm"><strong>Follow-up:</strong> {{ $rx->follow_up_date->format('D d M Y') }}</p>@endif
  <footer class="mt-6 flex items-end justify-between border-t border-line pt-4 text-xs text-stone-500"><p class="max-w-md">Issued through {{ config('clinic.name') }}. Not valid for emergencies. Follow your doctor's instructions.</p><p class="border-t border-ink px-6 pt-1">Doctor's signature</p></footer>
</article>
@endsection
