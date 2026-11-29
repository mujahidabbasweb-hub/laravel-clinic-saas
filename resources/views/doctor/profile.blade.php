@extends('layouts.app')
@section('title', 'My profile')
@section('heading', 'My professional profile')
@section('sub', 'Patients are matched to you using the conditions and schedule you set here.')
@section('content')
@php $days = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday']; @endphp
@unless ($profile->is_complete)
  <div class="mb-6 rounded-xl border border-gold-300 bg-gold-50 px-4 py-3 text-sm text-gold-700">Your profile is not live yet. Fill every required field, add at least one condition and one working day.</div>
@endunless

<form method="POST" action="{{ route('doctor.profile.update') }}" class="space-y-6">
  @csrf @method('PUT')

  <section class="card grid gap-4 sm:grid-cols-2">
    <h2 class="font-display text-xl font-bold text-forest-800 sm:col-span-2">Professional details</h2>
    <div><label class="label" for="specialization">Specialization</label>
      <input id="specialization" name="specialization" list="specs" class="input" required value="{{ old('specialization', $profile->specialization) }}">
      <datalist id="specs">@foreach (config('clinic.specializations') as $s)<option value="{{ $s }}">@endforeach</datalist></div>
    <div><label class="label" for="qualification">Qualification</label><input id="qualification" name="qualification" class="input" value="{{ old('qualification', $profile->qualification) }}" placeholder="MBBS, FCPS"></div>
    <div><label class="label" for="experience_years">Years of experience</label><input id="experience_years" type="number" min="0" max="70" name="experience_years" class="input" value="{{ old('experience_years', $profile->experience_years) }}"></div>
    <div><label class="label" for="consultation_fee">Consultation fee ({{ config('clinic.currency') }})</label><input id="consultation_fee" type="number" min="0" step="1" name="consultation_fee" class="input" required value="{{ old('consultation_fee', $profile->consultation_fee !== null ? (float) $profile->consultation_fee : '') }}"></div>
    <div class="sm:col-span-2"><label class="label" for="phone">Clinic phone / WhatsApp</label><input id="phone" name="phone" class="input" required value="{{ old('phone', $user->phone) }}" placeholder="0300 1234567"><p class="hint">Used for WhatsApp click-to-chat with your patients.</p></div>
    <div class="sm:col-span-2"><label class="label" for="bio">Short bio</label><textarea id="bio" name="bio" rows="3" maxlength="1500" class="input">{{ old('bio', $profile->bio) }}</textarea></div>
  </section>

  <section class="card grid gap-4 sm:grid-cols-2">
    <h2 class="font-display text-xl font-bold text-forest-800 sm:col-span-2">Clinic location</h2>
    <div class="sm:col-span-2"><label class="label" for="clinic_name">Clinic name</label><input id="clinic_name" name="clinic_name" class="input" value="{{ old('clinic_name', $profile->clinic_name) }}"></div>
    <div class="sm:col-span-2"><label class="label" for="clinic_address">Address</label><input id="clinic_address" name="clinic_address" class="input" required value="{{ old('clinic_address', $profile->clinic_address) }}"></div>
    <div><label class="label" for="city">City</label><input id="city" name="city" class="input" required value="{{ old('city', $profile->city) }}"></div>
    <div><label class="label" for="area">Area / neighbourhood</label><input id="area" name="area" class="input" value="{{ old('area', $profile->area) }}"></div>
  </section>

  <section class="card" x-data="{
      tags: @js(old('diseases', $selected)),
      custom: '',
      suggestions: @js(config('clinic.suggested_diseases')),
      has(t){ return this.tags.some(x => x.toLowerCase() === t.toLowerCase()) },
      add(t){ t = t.trim(); if (t.length < 2 || t.length > 60 || this.has(t) || this.tags.length >= 30) return; this.tags.push(t) },
      toggle(t){ this.has(t) ? this.tags = this.tags.filter(x => x.toLowerCase() !== t.toLowerCase()) : this.add(t) },
      addCustom(){ this.custom.split(',').forEach(p => this.add(p)); this.custom = '' }
    }">
    <h2 class="font-display text-xl font-bold text-forest-800">Diseases and conditions you treat</h2>
    <p class="mt-1 text-sm text-stone-500">Tap to select, or type your own and press Enter. Patients searching these words will see you first.</p>
    <div class="mt-4 flex flex-wrap gap-2">
      <template x-for="s in suggestions" :key="s">
        <button type="button" @click="toggle(s)" :class="has(s) ? 'border-forest-700 bg-forest-700 text-white' : 'border-line bg-white text-forest-800 hover:border-forest-300'" class="rounded-full border px-3 py-1.5 text-sm transition" x-text="s"></button>
      </template>
    </div>
    <div class="mt-4 flex gap-2">
      <input type="text" x-model="custom" @keydown.enter.prevent="addCustom()" @keydown.comma.prevent="addCustom()" class="input" placeholder="Add your own, e.g. Psoriasis, Vertigo" maxlength="60">
      <button type="button" class="btn btn-ghost" @click="addCustom()">Add</button>
    </div>
    <div class="mt-4 flex min-h-[2.5rem] flex-wrap gap-2" aria-live="polite">
      <template x-for="(t, i) in tags" :key="t">
        <span class="inline-flex items-center gap-1.5 rounded-full bg-gold-100 px-3 py-1 text-sm font-medium text-gold-700 ring-1 ring-gold-300"><span x-text="t"></span><button type="button" @click="tags.splice(i,1)" class="text-gold-700 hover:text-ink" aria-label="Remove">&times;</button></span>
      </template>
      <p x-show="tags.length === 0" class="text-sm text-stone-400">No conditions selected yet.</p>
    </div>
    <template x-for="t in tags" :key="'h'+t"><input type="hidden" name="diseases[]" :value="t"></template>
  </section>

  <section class="card">
    <h2 class="font-display text-xl font-bold text-forest-800">Weekly schedule</h2>
    <p class="mt-1 text-sm text-stone-500">One working window per day. Slots are generated automatically from the slot length.</p>
    <div class="mt-4 divide-y divide-line">
      @foreach ($days as $i => $name)
      @php $row = old("schedule.$i", $schedule[$i]); @endphp
      <div class="grid items-center gap-3 py-3 sm:grid-cols-[9rem_1fr_1fr_8rem]" x-data="{ on: {{ ! empty($row['enabled']) ? 'true' : 'false' }} }">
        <label class="flex items-center gap-2 text-sm font-semibold"><input type="checkbox" name="schedule[{{ $i }}][enabled]" value="1" x-model="on" class="h-4 w-4 rounded accent-forest-700"> {{ $name }}</label>
        <div :class="on ? '' : 'opacity-40'"><label class="sr-only" for="s{{ $i }}">Start</label><input id="s{{ $i }}" type="time" name="schedule[{{ $i }}][start]" value="{{ $row['start'] ?? '10:00' }}" class="input" :disabled="!on"></div>
        <div :class="on ? '' : 'opacity-40'"><label class="sr-only" for="e{{ $i }}">End</label><input id="e{{ $i }}" type="time" name="schedule[{{ $i }}][end]" value="{{ $row['end'] ?? '14:00' }}" class="input" :disabled="!on"></div>
        <div :class="on ? '' : 'opacity-40'"><label class="sr-only" for="m{{ $i }}">Slot length</label>
          <select id="m{{ $i }}" name="schedule[{{ $i }}][slot_minutes]" class="input" :disabled="!on">@foreach (config('clinic.slot_options') as $m)<option value="{{ $m }}" @selected((int) ($row['slot_minutes'] ?? 20) === $m)>{{ $m }} min</option>@endforeach</select></div>
      </div>
      @endforeach
    </div>
  </section>

  <div class="flex gap-3"><button class="btn btn-accent px-6" type="submit">Save profile</button></div>
</form>
@endsection
