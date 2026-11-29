@extends('layouts.app')
@section('title', 'My appointments')
@section('heading', 'My appointments')
@section('actions')<a href="{{ route('patient.find') }}" class="btn btn-accent">Book new</a>@endsection
@section('content')
<div class="space-y-3">
@forelse ($appointments as $a)
  <article class="card !p-4">
    <div class="flex flex-wrap items-start justify-between gap-3">
      <div>
        <p class="font-semibold">{{ $a->doctor->name }} <span class="font-normal text-forest-700">· {{ $a->doctor->doctorProfile?->specialization }}</span></p>
        <p class="text-sm text-stone-600">{{ $a->appointment_date->format('D d M Y') }}, {{ \App\Support\Fmt::time($a->start_time) }}@if($a->queue_number) · Your queue number: #{{ $a->queue_number }}@endif</p>
        <p class="text-xs text-stone-400">{{ $a->code }}</p>
      </div>
      <x-status-badge :status="$a->status" />
    </div>
    <div class="mt-3 flex flex-wrap gap-2 border-t border-line pt-3">
      <a class="btn btn-ghost btn-sm" href="{{ route('records.appointment', $a) }}">Details</a>
      @if ($a->prescription)<a class="btn btn-ghost btn-sm" href="{{ route('records.prescription', $a->prescription) }}">Prescription</a>@endif
      @if ($a->invoice)<a class="btn btn-ghost btn-sm" href="{{ route('records.invoice', $a->invoice) }}">Invoice</a>@endif
      @can('cancel', $a)
        <form method="POST" action="{{ route('patient.appointments.cancel', $a) }}" onsubmit="return confirm('Cancel this appointment?')">@csrf @method('PATCH')<button class="btn btn-ghost btn-sm">Cancel</button></form>
      @endcan
    </div>
  </article>
@empty
  <p class="rounded-xl border border-dashed border-line bg-white p-6 text-sm text-stone-500">No appointments yet.</p>
@endforelse
</div>
{{ $appointments->links() }}
@endsection
