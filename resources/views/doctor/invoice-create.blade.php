@extends('layouts.app')
@section('title', 'Create invoice')
@section('heading', 'Create invoice')
@section('sub', $a->patient->name.' · '.$a->appointment_date->format('d M Y').' · '.$a->code)
@section('content')
<form method="POST" action="{{ route('doctor.invoices.store', $a) }}" class="card max-w-lg space-y-4" x-data="{ paid: {{ old('mark_paid') ? 'true' : 'false' }} }">
  @csrf
  <div class="grid gap-4 sm:grid-cols-2">
    <div><label class="label" for="amount">Consultation / service amount</label><input id="amount" type="number" step="0.01" min="0" name="amount" class="input" required value="{{ old('amount', (float) $fee) }}"></div>
    <div><label class="label" for="discount">Discount</label><input id="discount" type="number" step="0.01" min="0" name="discount" class="input" value="{{ old('discount', 0) }}"></div>
  </div>
  <div><label class="label" for="notes">Notes (optional)</label><input id="notes" name="notes" maxlength="500" class="input" value="{{ old('notes') }}"></div>
  <label class="flex items-center gap-2 text-sm font-medium"><input type="checkbox" name="mark_paid" value="1" x-model="paid" class="h-4 w-4 rounded accent-forest-700"> Payment received now</label>
  <div x-show="paid" x-cloak class="grid gap-4 rounded-xl bg-forest-50 p-4 sm:grid-cols-2">
    <div><label class="label" for="payment_method">Method</label><select id="payment_method" name="payment_method" class="input" :required="paid">@foreach (config('clinic.payment_methods') as $k => $v)<option value="{{ $k }}" @selected(old('payment_method')===$k)>{{ $v }}</option>@endforeach</select></div>
    <div><label class="label" for="payment_reference">Reference / TID</label><input id="payment_reference" name="payment_reference" maxlength="80" class="input" value="{{ old('payment_reference') }}" placeholder="Optional"></div>
  </div>
  <div class="flex gap-3"><button class="btn btn-primary" type="submit">Create invoice</button><a href="{{ route('doctor.appointments.index') }}" class="btn btn-ghost">Cancel</a></div>
</form>
@endsection
