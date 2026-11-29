@extends('layouts.app')
@section('title', 'Today')
@section('heading', 'Today, '.now()->format('l d M'))
@section('sub', 'Your queue and numbers. Only your own patients appear here.')
@section('actions')<a href="{{ route('doctor.appointments.index', ['view' => 'upcoming']) }}" class="btn btn-ghost">Upcoming</a>@endsection
@section('content')
<div class="grid grid-cols-2 gap-4 lg:grid-cols-5">
  @foreach ([['Today', $stats['today']], ['Waiting now', $stats['waiting']], ['To confirm', $stats['pending']], ['Unpaid', \App\Support\Fmt::money($stats['unpaid'])], ['Collected this month', \App\Support\Fmt::money($stats['month'])]] as $s)
  <div class="card !p-4"><p class="text-xs text-stone-500">{{ $s[0] }}</p><p class="mt-1 font-display text-2xl font-bold text-forest-800">{{ $s[1] }}</p></div>
  @endforeach
</div>

<h2 class="mb-3 mt-10 font-display text-xl font-bold text-forest-800">Today's queue</h2>
<div class="space-y-3">
  @forelse ($today as $a)
  <div class="card flex flex-wrap items-center justify-between gap-3 !p-4">
    <div class="flex items-center gap-4">
      <div class="grid h-12 w-12 place-items-center rounded-xl bg-forest-50 font-display text-lg font-bold text-forest-700">{{ $a->queue_number ?? '·' }}</div>
      <div><p class="font-semibold">{{ $a->patient->name }}</p><p class="text-sm text-stone-500">{{ \App\Support\Fmt::time($a->start_time) }} · {{ \Illuminate\Support\Str::limit($a->symptoms, 60) }}</p></div>
    </div>
    <div class="flex items-center gap-2"><x-status-badge :status="$a->status" /><a class="btn btn-ghost btn-sm" href="{{ route('doctor.appointments.index', ['date' => $a->appointment_date->toDateString()]) }}">Manage</a></div>
  </div>
  @empty
  <p class="rounded-xl border border-dashed border-line bg-white p-6 text-sm text-stone-500">Nobody is booked today.</p>
  @endforelse
</div>
@endsection
