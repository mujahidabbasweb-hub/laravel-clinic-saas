@extends('layouts.app')
@section('title', 'Admin overview')
@section('heading', 'Clinic overview')
@section('sub', 'Accounts, appointments and billing at a glance.')
@section('actions')<a href="{{ route('admin.doctors.create') }}" class="btn btn-accent">Add doctor</a>@endsection
@section('content')
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
  @foreach ([['Doctors', $stats['doctors']], ['Patients', $stats['patients']], ['Appointments today', $stats['today']], ['Collected', \App\Support\Fmt::money($stats['revenue'])], ['Outstanding', \App\Support\Fmt::money($stats['outstanding'])], ['Doctor profiles to finish', $stats['incomplete']]] as $s)
  <div class="card"><p class="text-sm text-stone-500">{{ $s[0] }}</p><p class="mt-2 font-display text-3xl font-bold text-forest-800">{{ $s[1] }}</p></div>
  @endforeach
</div>

<h2 class="mb-3 mt-10 font-display text-xl font-bold text-forest-800">Latest appointments</h2>
<div class="overflow-x-auto rounded-2xl border border-line bg-white">
  <table class="min-w-full divide-y divide-line">
    <thead class="bg-alabaster"><tr><th class="th">Code</th><th class="th">Patient</th><th class="th">Doctor</th><th class="th">When</th><th class="th">Status</th></tr></thead>
    <tbody class="divide-y divide-line">
      @forelse ($recent as $a)
      <tr><td class="td font-medium"><a class="link" href="{{ route('records.appointment', $a) }}">{{ $a->code }}</a></td><td class="td">{{ $a->patient->name }}</td><td class="td">{{ $a->doctor->name }}</td><td class="td">{{ $a->appointment_date->format('d M Y') }}, {{ \App\Support\Fmt::time($a->start_time) }}</td><td class="td"><x-status-badge :status="$a->status" /></td></tr>
      @empty
      <tr><td class="td text-stone-500" colspan="5">No appointments yet.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
