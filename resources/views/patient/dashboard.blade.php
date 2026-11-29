@extends('layouts.app')
@section('title', 'Home')
@section('heading', 'Hello, '.\Illuminate\Support\Str::before($me->name, ' '))
@section('sub', 'Describe how you feel and we will suggest doctors near you.')
@section('content')
<form method="GET" action="{{ route('patient.find') }}" class="card grid gap-3 sm:grid-cols-6">
  <div class="sm:col-span-6"><label class="label" for="symptom">What is troubling you?</label><input id="symptom" name="symptom" class="input" required minlength="3" maxlength="200" placeholder="e.g. chest pain, skin rash, diabetes check-up"></div>
  <div class="sm:col-span-2"><label class="label" for="city">City</label><input id="city" name="city" class="input" value="{{ $me->patientProfile?->city }}"></div>
  <div class="sm:col-span-2"><label class="label" for="area">Area</label><input id="area" name="area" class="input" value="{{ $me->patientProfile?->area }}"></div>
  <div class="flex items-end sm:col-span-2"><button class="btn btn-accent w-full">Find doctors</button></div>
</form>

<div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
  @foreach ([['Upcoming', $stats['upcoming']], ['Completed visits', $stats['visits']], ['Prescriptions', $stats['prescriptions']], ['Amount due', \App\Support\Fmt::money($stats['due'])]] as $s)
  <div class="card !p-4"><p class="text-xs text-stone-500">{{ $s[0] }}</p><p class="mt-1 font-display text-2xl font-bold text-forest-800">{{ $s[1] }}</p></div>
  @endforeach
</div>

<h2 class="mb-3 mt-10 font-display text-xl font-bold text-forest-800">Upcoming appointments</h2>
<div class="space-y-3">
  @forelse ($upcoming as $a)
  <a href="{{ route('records.appointment', $a) }}" class="card flex flex-wrap items-center justify-between gap-3 !p-4 transition hover:border-forest-300">
    <div><p class="font-semibold">{{ $a->doctor->name }} <span class="font-normal text-forest-700">· {{ $a->doctor->doctorProfile?->specialization }}</span></p><p class="text-sm text-stone-500">{{ $a->appointment_date->format('D d M') }}, {{ \App\Support\Fmt::time($a->start_time) }}</p></div>
    <x-status-badge :status="$a->status" />
  </a>
  @empty
  <p class="rounded-xl border border-dashed border-line bg-white p-6 text-sm text-stone-500">Nothing booked yet. Use the search above to find a doctor.</p>
  @endforelse
</div>
@endsection
