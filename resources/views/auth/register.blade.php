@extends('layouts.public')
@section('title', 'Register as a patient | '.config('clinic.name'))
@section('no_modal', '1')
@section('content')
<div class="mx-auto max-w-2xl px-4 py-12 sm:py-16">
  <div class="card shadow-sm">
    <h1 class="font-display text-3xl font-bold text-forest-800">Create your patient account</h1>
    <p class="mb-6 mt-1 text-sm text-stone-500">Your area helps us suggest doctors close to you. It takes about a minute.</p>
    @include('partials.flash')
    <form method="POST" action="{{ route('register.store') }}" class="grid gap-4 sm:grid-cols-2">
      @csrf
      <div class="sm:col-span-2"><label class="label" for="name">Full name</label><input id="name" name="name" class="input" value="{{ old('name') }}" required autocomplete="name"></div>
      <div><label class="label" for="email">Email</label><input id="email" type="email" name="email" class="input" value="{{ old('email') }}" required autocomplete="email"></div>
      <div><label class="label" for="phone">Mobile / WhatsApp</label><input id="phone" name="phone" class="input" value="{{ old('phone') }}" required placeholder="0300 1234567" autocomplete="tel"></div>
      <div><label class="label" for="password">Password</label><input id="password" type="password" name="password" class="input" required autocomplete="new-password"><p class="hint">At least 8 characters with letters and numbers.</p></div>
      <div><label class="label" for="password_confirmation">Confirm password</label><input id="password_confirmation" type="password" name="password_confirmation" class="input" required autocomplete="new-password"></div>
      <div><label class="label" for="gender">Gender (optional)</label>
        <select id="gender" name="gender" class="input"><option value="">Prefer not to say</option>@foreach (['male','female','other'] as $g)<option value="{{ $g }}" @selected(old('gender')===$g)>{{ ucfirst($g) }}</option>@endforeach</select></div>
      <div><label class="label" for="city">City</label><input id="city" name="city" class="input" value="{{ old('city') }}" required placeholder="Rawalpindi"></div>
      <div><label class="label" for="area">Area / neighbourhood</label><input id="area" name="area" class="input" value="{{ old('area') }}" required placeholder="Satellite Town"></div>
      <div class="sm:col-span-2"><label class="label" for="address">Address</label><input id="address" name="address" class="input" value="{{ old('address') }}" required></div>
      <label class="flex items-start gap-2 text-sm text-stone-600 sm:col-span-2"><input type="checkbox" name="accept_terms" value="1" class="mt-0.5 h-4 w-4 rounded accent-forest-700" @checked(old('accept_terms'))> <span>I understand that doctor matching supports scheduling and does not replace medical advice or emergency care, and I agree to the handling of my data for booking and billing.</span></label>
      <div class="sm:col-span-2"><button class="btn btn-accent w-full" type="submit">Create account</button></div>
    </form>
    <p class="mt-5 text-center text-sm text-stone-500">Already registered? <a class="link" href="{{ route('login') }}">Sign in</a></p>
  </div>
</div>
@endsection
