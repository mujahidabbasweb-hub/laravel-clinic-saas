@extends('layouts.app')
@section('title', 'Find a doctor')
@section('heading', 'Find the right doctor')
@section('sub', 'Matched by condition, specialty, your area and open slots.')
@section('content')
<form method="GET" action="{{ route('patient.find') }}" class="card grid gap-3 sm:grid-cols-6">
  <div class="sm:col-span-6"><label class="label" for="symptom">Disease or symptom</label><input id="symptom" name="symptom" class="input" required minlength="3" maxlength="200" value="{{ $input['symptom'] }}" placeholder="e.g. migraine, back pain, child fever"></div>
  <div class="sm:col-span-2"><label class="label" for="city">City</label><input id="city" name="city" class="input" value="{{ $input['city'] }}"></div>
  <div class="sm:col-span-2"><label class="label" for="area">Area</label><input id="area" name="area" class="input" value="{{ $input['area'] }}"></div>
  <div class="flex items-end sm:col-span-2"><button class="btn btn-accent w-full">Search</button></div>
</form>

@if ($searched)
  <div class="mt-6">
    @if ($fallback && $results->isNotEmpty())
      <div class="mb-4 rounded-xl border border-gold-300 bg-gold-50 px-4 py-3 text-sm text-gold-700">No doctor lists "{{ $input['symptom'] }}" exactly. These general practitioners are a good first stop.</div>
    @endif
    @if ($results->isEmpty())
      <div class="rounded-xl border border-dashed border-line bg-white p-8 text-center"><p class="font-semibold text-forest-800">No matching doctors yet</p><p class="mt-1 text-sm text-stone-500">Try a simpler word (for example "fever" or "skin") or another area.</p></div>
    @else
      <p class="mb-3 text-sm text-stone-500">{{ $results->count() }} doctor{{ $results->count() > 1 ? 's' : '' }} found, best match first.</p>
      <div class="space-y-4">
      @foreach ($results as $r)
        @php $d = $r['doctor']; @endphp
        <article class="card transition hover:border-forest-300">
          <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="flex gap-4">
              <div class="grid h-14 w-14 shrink-0 place-items-center rounded-full bg-forest-700 font-display text-xl font-bold text-white">{{ mb_strtoupper(mb_substr(ltrim(str_replace(['Dr.', 'Dr '], '', $d->user->name)), 0, 1)) }}</div>
              <div>
                <h2 class="text-lg font-semibold">{{ $d->user->name }}</h2>
                <p class="text-sm font-medium text-forest-700">{{ $d->specialization }}@if($d->qualification) · {{ $d->qualification }}@endif</p>
                <p class="mt-1 text-sm text-stone-500">{{ $d->clinic_name ? $d->clinic_name.', ' : '' }}{{ $d->area ? $d->area.', ' : '' }}{{ $d->city }}</p>
              </div>
            </div>
            <div class="text-right">
              <span class="inline-block rounded-full bg-gold-400 px-3 py-1 text-sm font-bold text-forest-900">{{ $r['percent'] }}% match</span>
              <p class="mt-2 text-sm font-semibold">{{ \App\Support\Fmt::money($d->consultation_fee) }}</p>
            </div>
          </div>
          <div class="mt-4 h-1.5 overflow-hidden rounded-full bg-forest-100"><div class="h-full rounded-full bg-forest-600" style="width: {{ $r['percent'] }}%"></div></div>
          <ul class="mt-3 flex flex-wrap gap-2">
            @foreach ($r['reasons'] as $reason)<li class="rounded-full bg-forest-50 px-3 py-1 text-xs text-forest-800">{{ $reason }}</li>@endforeach
          </ul>
          <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-line pt-4">
            <p class="text-sm text-stone-500">{{ $r['next'] ? 'Next opening: '.$r['next']['date']->format('D d M').', '.\App\Support\Fmt::time($r['next']['time']) : 'No openings in the next 14 days' }}</p>
            <a class="btn btn-accent" href="{{ route('patient.book', ['doctor' => $d->id, 'symptom' => $input['symptom']]) }}">Book appointment</a>
          </div>
        </article>
      @endforeach
      </div>
    @endif
  </div>
@endif
@endsection
