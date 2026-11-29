@extends('layouts.app')
@section('title', 'Appointment '.$a->code)
@section('heading', 'Appointment '.$a->code)
@section('actions')<x-status-badge :status="$a->status" />@endsection
@section('content')
@php
$me = auth()->user();
$docWa = \App\Support\WhatsApp::url($a->doctor->phone, "Hello {$a->doctor->name}, regarding my appointment {$a->code} on ".$a->appointment_date->format('D d M Y').' at '.\App\Support\Fmt::time($a->start_time).'.');
@endphp
<div class="grid gap-6 lg:grid-cols-3">
  <section class="card lg:col-span-2">
    <dl class="grid gap-x-6 gap-y-4 sm:grid-cols-2">
      <div><dt class="text-xs text-stone-500">Date and time</dt><dd class="font-medium">{{ $a->appointment_date->format('l d M Y') }}, {{ \App\Support\Fmt::time($a->start_time) }} to {{ \App\Support\Fmt::time($a->end_time) }}</dd></div>
      <div><dt class="text-xs text-stone-500">Queue number</dt><dd class="font-medium">{{ $a->queue_number ? '#'.$a->queue_number : 'Assigned at check-in' }}</dd></div>
      <div><dt class="text-xs text-stone-500">Doctor</dt><dd class="font-medium">{{ $a->doctor->name }}<span class="block text-sm font-normal text-stone-500">{{ $a->doctor->doctorProfile?->specialization }}</span></dd></div>
      <div><dt class="text-xs text-stone-500">Patient</dt><dd class="font-medium">{{ $a->patient->name }}</dd></div>
      @unless ($me->isAdmin())
      <div class="sm:col-span-2"><dt class="text-xs text-stone-500">Reason for visit</dt><dd>{{ $a->symptoms }}</dd></div>
      @if ($a->patient_notes)<div class="sm:col-span-2"><dt class="text-xs text-stone-500">Patient notes</dt><dd>{{ $a->patient_notes }}</dd></div>@endif
      @endunless
      @if ($a->doctor->doctorProfile?->clinic_address)<div class="sm:col-span-2"><dt class="text-xs text-stone-500">Clinic</dt><dd>{{ $a->doctor->doctorProfile->clinic_name }} {{ $a->doctor->doctorProfile->clinic_address }}, {{ $a->doctor->doctorProfile->city }}</dd></div>@endif
    </dl>
    <div class="mt-6 flex flex-wrap gap-2 border-t border-line pt-4">
      @if ($a->prescription && ! $me->isAdmin())<a class="btn btn-ghost btn-sm" href="{{ route('records.prescription', $a->prescription) }}">Prescription</a>@endif
      @if ($a->invoice)<a class="btn btn-ghost btn-sm" href="{{ route('records.invoice', $a->invoice) }}">Invoice</a>@endif
      @if ($me->isPatient() && $a->doctor->phone)<a class="btn btn-ghost btn-sm" target="_blank" rel="noopener noreferrer" href="{{ $docWa }}">Message clinic on WhatsApp</a>@endif
    </div>
  </section>

  <section class="card h-fit">
    <h2 class="font-semibold text-forest-800">Status history</h2>
    <ol class="mt-4 space-y-4 border-l-2 border-forest-200 pl-4">
      @foreach ($a->histories as $h)
      <li class="relative"><span class="absolute -left-[1.4rem] top-1 h-2.5 w-2.5 rounded-full bg-gold-400 ring-4 ring-white"></span>
        <x-status-badge :status="$h->status" /><p class="mt-1 text-xs text-stone-500">{{ $h->created_at->format('d M Y, h:i A') }}{{ $h->author ? ' · '.$h->author->name : '' }}</p>@if($h->note)<p class="text-xs text-stone-500">{{ $h->note }}</p>@endif</li>
      @endforeach
    </ol>
  </section>
</div>
@endsection
