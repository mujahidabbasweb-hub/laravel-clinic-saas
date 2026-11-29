@extends('layouts.app')
@section('title', 'Book appointment')
@section('heading', 'Book with '.$doctor->user->name)
@section('sub', $doctor->specialization.' · '.\App\Support\Fmt::money($doctor->consultation_fee))
@section('content')
@php $dayNames = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat']; @endphp
<div class="grid gap-6 lg:grid-cols-3">
  <div class="space-y-6 lg:col-span-2">
    <section class="card">
      <h2 class="font-display text-xl font-bold text-forest-800">1. Choose a date</h2>
      <p class="mt-1 text-sm text-stone-500">Works {{ collect($workDays)->map(fn ($d) => $dayNames[$d])->implode(', ') }}.</p>
      <form method="GET" class="mt-3 flex gap-2">
        <input type="hidden" name="symptom" value="{{ $symptom }}">
        <input type="date" name="date" value="{{ $date->toDateString() }}" min="{{ today()->toDateString() }}" max="{{ $maxDate }}" class="input max-w-xs" @change="$el.form.submit()">
        <noscript><button class="btn btn-ghost">Show slots</button></noscript>
      </form>
    </section>

    <form method="POST" action="{{ route('patient.book.store', $doctor) }}" class="space-y-6">
      @csrf
      <input type="hidden" name="date" value="{{ $date->toDateString() }}">
      <section class="card">
        <h2 class="font-display text-xl font-bold text-forest-800">2. Pick a time on {{ $date->format('l d M') }}</h2>
        @if ($slots)
          <div class="mt-4 grid grid-cols-3 gap-2 sm:grid-cols-4 md:grid-cols-5">
            @foreach ($slots as $start => $end)
              <label class="cursor-pointer"><input type="radio" name="start_time" value="{{ $start }}" class="peer sr-only" required @checked(old('start_time')===$start)>
                <span class="block rounded-xl border border-line bg-white py-2 text-center text-sm font-medium transition hover:border-forest-400 peer-checked:border-forest-700 peer-checked:bg-forest-700 peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-gold-400">{{ \App\Support\Fmt::time($start) }}</span></label>
            @endforeach
          </div>
        @else
          <p class="mt-4 rounded-xl border border-dashed border-line p-5 text-sm text-stone-500">No open slots on this date. Try another day.</p>
        @endif
      </section>

      @if ($slots)
      <section class="card space-y-4">
        <h2 class="font-display text-xl font-bold text-forest-800">3. Reason for visit</h2>
        <div><label class="label" for="symptoms">Symptoms / condition</label><input id="symptoms" name="symptoms" class="input" required maxlength="500" value="{{ old('symptoms', $symptom) }}"></div>
        <div><label class="label" for="patient_notes">Anything the doctor should know (optional)</label><textarea id="patient_notes" name="patient_notes" rows="2" maxlength="1000" class="input">{{ old('patient_notes') }}</textarea></div>
        <button class="btn btn-accent px-6" type="submit">Request appointment</button>
      </section>
      @endif
    </form>
  </div>

  <aside class="card h-fit">
    <h2 class="font-semibold text-forest-800">{{ $doctor->user->name }}</h2>
    <p class="mt-1 text-sm text-stone-600">{{ $doctor->clinic_name }}</p>
    <p class="text-sm text-stone-500">{{ $doctor->clinic_address }}, {{ $doctor->city }}</p>
    @if ($doctor->bio)<p class="mt-3 text-sm leading-relaxed text-stone-600">{{ $doctor->bio }}</p>@endif
    <div class="mt-4 flex flex-wrap gap-1.5">@foreach ($doctor->diseases->take(8) as $dz)<span class="rounded-full bg-gold-100 px-2.5 py-0.5 text-xs text-gold-700">{{ $dz->name }}</span>@endforeach</div>
  </aside>
</div>
@endsection
