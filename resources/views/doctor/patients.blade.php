@extends('layouts.app')
@section('title', 'My patients')
@section('heading', 'My patients')
@section('sub', 'Patients who have booked with you.')
@section('content')
<form method="GET" class="mb-4 flex gap-2"><input name="q" value="{{ $q }}" class="input max-w-sm" placeholder="Search name or phone"><button class="btn btn-ghost">Search</button></form>
<div class="overflow-x-auto rounded-2xl border border-line bg-white">
  <table class="min-w-full divide-y divide-line">
    <thead class="bg-alabaster"><tr><th class="th">Patient</th><th class="th">Phone</th><th class="th">Area</th><th class="th">Visits</th><th class="th">Last visit</th><th class="th"></th></tr></thead>
    <tbody class="divide-y divide-line">
      @forelse ($patients as $p)
      <tr><td class="td font-medium">{{ $p->name }}</td><td class="td">{{ $p->phone }}</td><td class="td">{{ $p->patientProfile?->area }}</td><td class="td">{{ $p->visits }}</td><td class="td">{{ $p->last_visit ? \Carbon\Carbon::parse($p->last_visit)->format('d M Y') : '—' }}</td>
      <td class="td text-right"><a class="btn btn-ghost btn-sm" target="_blank" rel="noopener noreferrer" href="{{ \App\Support\WhatsApp::url($p->phone, 'Hello '.$p->name.',') }}">WhatsApp</a></td></tr>
      @empty
      <tr><td class="td text-stone-500" colspan="6">No patients yet.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
{{ $patients->links() }}
@endsection
