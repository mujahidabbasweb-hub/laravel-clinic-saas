@extends('layouts.app')
@section('title', 'Appointments')
@section('heading', 'Appointments and queue')
@section('content')
@php
$labels = ['confirmed' => 'Confirm', 'checked_in' => 'Check in', 'completed' => 'Complete', 'no_show' => 'No-show', 'cancelled' => 'Cancel'];
@endphp
<form method="GET" class="mb-4 grid gap-2 sm:grid-cols-5">
  <select name="view" class="input"><option value="day" @selected($view==='day')>A single day</option><option value="upcoming" @selected($view==='upcoming')>All upcoming</option><option value="all" @selected($view==='all')>Full history</option></select>
  <input type="date" name="date" value="{{ $date }}" class="input">
  <select name="status" class="input sm:col-span-2"><option value="">Any status</option>@foreach (\App\Models\Appointment::STATUSES as $s)<option value="{{ $s }}" @selected($status===$s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>@endforeach</select>
  <button class="btn btn-primary">Apply</button>
</form>

<div class="space-y-3">
@forelse ($appointments as $a)
  @php
    $wa = \App\Support\WhatsApp::url($a->patient->phone, "Hello {$a->patient->name}, this is a reminder of your appointment with ".auth()->user()->name.' on '.$a->appointment_date->format('D d M Y').' at '.\App\Support\Fmt::time($a->start_time).". Ref: {$a->code}.");
  @endphp
  <article class="card !p-4">
    <div class="flex flex-wrap items-start justify-between gap-3">
      <div>
        <p class="font-semibold">{{ $a->patient->name }} <span class="ml-1 text-xs font-normal text-stone-500">{{ $a->code }}</span></p>
        <p class="text-sm text-stone-600">{{ $a->appointment_date->format('D d M') }}, {{ \App\Support\Fmt::time($a->start_time) }} to {{ \App\Support\Fmt::time($a->end_time) }}@if($a->queue_number) · Queue #{{ $a->queue_number }}@endif</p>
        <p class="mt-1 text-sm text-stone-500">{{ $a->symptoms }}</p>
      </div>
      <x-status-badge :status="$a->status" />
    </div>
    <div class="mt-3 flex flex-wrap items-center gap-2 border-t border-line pt-3">
      @foreach (\App\Models\Appointment::TRANSITIONS[$a->status] as $next)
        <form method="POST" action="{{ route('doctor.appointments.status', $a) }}" @if(in_array($next, ['cancelled','no_show'])) onsubmit="return confirm('Are you sure?')" @endif>
          @csrf @method('PATCH')<input type="hidden" name="status" value="{{ $next }}">
          <button class="btn btn-sm {{ in_array($next, ['confirmed','checked_in']) ? 'btn-primary' : 'btn-ghost' }}">{{ $labels[$next] }}</button>
        </form>
      @endforeach
      <a class="btn btn-ghost btn-sm" href="{{ route('records.appointment', $a) }}">Details</a>
      @if ($a->prescription)
        <a class="btn btn-ghost btn-sm" href="{{ route('records.prescription', $a->prescription) }}">Prescription</a>
      @elseif (in_array($a->status, ['confirmed','checked_in','completed']))
        <a class="btn btn-accent btn-sm" href="{{ route('doctor.prescriptions.create', $a) }}">Write prescription</a>
      @endif
      @if ($a->invoice)
        <a class="btn btn-ghost btn-sm" href="{{ route('records.invoice', $a->invoice) }}">Invoice</a>
      @elseif (in_array($a->status, ['confirmed','checked_in','completed']))
        <a class="btn btn-accent btn-sm" href="{{ route('doctor.invoices.create', $a) }}">Create invoice</a>
      @endif
      <a class="btn btn-ghost btn-sm" href="{{ $wa }}" target="_blank" rel="noopener noreferrer">WhatsApp patient</a>
    </div>
  </article>
@empty
  <p class="rounded-xl border border-dashed border-line bg-white p-6 text-sm text-stone-500">No appointments for this selection.</p>
@endforelse
</div>
{{ $appointments->links() }}
@endsection
