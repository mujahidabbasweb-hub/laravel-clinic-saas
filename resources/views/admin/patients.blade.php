@extends('layouts.app')
@section('title', 'Patients')
@section('heading', 'Patients')
@section('content')
<form method="GET" class="mb-4 flex gap-2"><input name="q" value="{{ $q }}" class="input max-w-sm" placeholder="Search name, email or phone"><button class="btn btn-ghost">Search</button></form>
<div class="overflow-x-auto rounded-2xl border border-line bg-white">
  <table class="min-w-full divide-y divide-line">
    <thead class="bg-alabaster"><tr><th class="th">Patient</th><th class="th">Phone</th><th class="th">Area</th><th class="th">Bookings</th><th class="th">Joined</th></tr></thead>
    <tbody class="divide-y divide-line">
      @forelse ($patients as $p)
      <tr><td class="td"><p class="font-medium">{{ $p->name }}</p><p class="text-xs text-stone-500">{{ $p->email }}</p></td><td class="td">{{ $p->phone }}</td><td class="td">{{ $p->patientProfile?->area }}{{ $p->patientProfile?->city ? ', '.$p->patientProfile->city : '' }}</td><td class="td">{{ $p->patient_appointments_count }}</td><td class="td">{{ $p->created_at->format('d M Y') }}</td></tr>
      @empty
      <tr><td class="td text-stone-500" colspan="5">No patients found.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
{{ $patients->links() }}
@endsection
