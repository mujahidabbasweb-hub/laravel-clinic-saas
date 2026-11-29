@extends('layouts.app')
@section('title', 'Appointments')
@section('heading', 'All appointments')
@section('sub', 'Scheduling overview. Clinical notes and prescriptions are not visible to admins.')
@section('content')
<form method="GET" class="mb-4 grid gap-2 sm:grid-cols-4">
  <input name="q" value="{{ $f['q'] ?? '' }}" class="input" placeholder="Code, patient or doctor">
  <input type="date" name="date" value="{{ $f['date'] ?? '' }}" class="input">
  <select name="status" class="input"><option value="">Any status</option>@foreach (\App\Models\Appointment::STATUSES as $s)<option value="{{ $s }}" @selected(($f['status'] ?? '')===$s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>@endforeach</select>
  <button class="btn btn-primary">Filter</button>
</form>
<div class="overflow-x-auto rounded-2xl border border-line bg-white">
  <table class="min-w-full divide-y divide-line">
    <thead class="bg-alabaster"><tr><th class="th">Code</th><th class="th">Patient</th><th class="th">Doctor</th><th class="th">When</th><th class="th">Status</th></tr></thead>
    <tbody class="divide-y divide-line">
      @forelse ($appointments as $a)
      <tr><td class="td"><a class="link" href="{{ route('records.appointment', $a) }}">{{ $a->code }}</a></td><td class="td">{{ $a->patient->name }}</td><td class="td">{{ $a->doctor->name }}</td><td class="td">{{ $a->appointment_date->format('d M Y') }}, {{ \App\Support\Fmt::time($a->start_time) }}</td><td class="td"><x-status-badge :status="$a->status" /></td></tr>
      @empty
      <tr><td class="td text-stone-500" colspan="5">No appointments match.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
{{ $appointments->links() }}
@endsection
