@extends('layouts.app')
@section('title', 'Write prescription')
@section('heading', 'Write prescription')
@section('sub', $a->patient->name.' · '.$a->appointment_date->format('d M Y').' · Reason: '.\Illuminate\Support\Str::limit($a->symptoms, 80))
@section('content')
<form method="POST" action="{{ route('doctor.prescriptions.store', $a) }}" class="space-y-5"
  x-data="{ items: @js(old('items', [['medicine'=>'','dosage'=>'','frequency'=>'','duration'=>'','instructions'=>'']])) }">
  @csrf
  <div class="card space-y-4">
    <div><label class="label" for="diagnosis">Diagnosis / clinical impression</label><input id="diagnosis" name="diagnosis" class="input" maxlength="500" required value="{{ old('diagnosis') }}"></div>
    <div><label class="label" for="advice">Advice and precautions</label><textarea id="advice" name="advice" rows="3" maxlength="2000" class="input">{{ old('advice') }}</textarea></div>
    <div class="max-w-xs"><label class="label" for="follow_up_date">Follow-up date (optional)</label><input id="follow_up_date" type="date" name="follow_up_date" min="{{ today()->toDateString() }}" class="input" value="{{ old('follow_up_date') }}"></div>
  </div>

  <div class="card">
    <h2 class="font-display text-xl font-bold text-forest-800">Medicines</h2>
    <div class="mt-4 space-y-4">
      <template x-for="(it, i) in items" :key="i">
        <div class="grid gap-2 rounded-xl border border-line p-3 sm:grid-cols-6">
          <input class="input sm:col-span-2" :name="`items[${i}][medicine]`" x-model="it.medicine" placeholder="Medicine" maxlength="120" required>
          <input class="input" :name="`items[${i}][dosage]`" x-model="it.dosage" placeholder="Dose" maxlength="60">
          <input class="input" :name="`items[${i}][frequency]`" x-model="it.frequency" placeholder="Frequency" maxlength="60">
          <input class="input" :name="`items[${i}][duration]`" x-model="it.duration" placeholder="Duration" maxlength="60">
          <button type="button" class="btn btn-ghost btn-sm" @click="items.length > 1 && items.splice(i,1)">Remove</button>
          <input class="input sm:col-span-6" :name="`items[${i}][instructions]`" x-model="it.instructions" placeholder="Instructions (e.g. after meals)" maxlength="200">
        </div>
      </template>
    </div>
    <button type="button" class="btn btn-ghost btn-sm mt-3" @click="items.length < 20 && items.push({medicine:'',dosage:'',frequency:'',duration:'',instructions:''})">Add medicine</button>
  </div>

  <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="mark_completed" value="1" checked class="h-4 w-4 rounded accent-forest-700"> Mark this visit as completed</label>
  <div class="flex gap-3"><button class="btn btn-primary" type="submit">Save prescription</button><a href="{{ route('doctor.appointments.index') }}" class="btn btn-ghost">Cancel</a></div>
</form>
@endsection
