@extends('layouts.app')
@section('title', 'My profile')
@section('heading', 'My profile')
@section('sub', 'Your area is used to suggest nearby doctors.')
@section('content')
<form method="POST" action="{{ route('patient.profile.update') }}" class="card grid max-w-2xl gap-4 sm:grid-cols-2">
  @csrf @method('PUT')
  <div class="sm:col-span-2"><label class="label" for="name">Full name</label><input id="name" name="name" class="input" required value="{{ old('name', $user->name) }}"></div>
  <div><label class="label" for="phone">Mobile / WhatsApp</label><input id="phone" name="phone" class="input" required value="{{ old('phone', $user->phone) }}"></div>
  <div><label class="label" for="gender">Gender</label><select id="gender" name="gender" class="input"><option value="">Prefer not to say</option>@foreach (['male','female','other'] as $g)<option value="{{ $g }}" @selected(old('gender', $profile->gender)===$g)>{{ ucfirst($g) }}</option>@endforeach</select></div>
  <div><label class="label" for="date_of_birth">Date of birth</label><input id="date_of_birth" type="date" name="date_of_birth" max="{{ today()->subDay()->toDateString() }}" class="input" value="{{ old('date_of_birth', $profile->date_of_birth?->toDateString()) }}"></div>
  <div></div>
  <div><label class="label" for="city">City</label><input id="city" name="city" class="input" required value="{{ old('city', $profile->city) }}"></div>
  <div><label class="label" for="area">Area</label><input id="area" name="area" class="input" required value="{{ old('area', $profile->area) }}"></div>
  <div class="sm:col-span-2"><label class="label" for="address">Address</label><input id="address" name="address" class="input" required value="{{ old('address', $profile->address) }}"></div>
  <div class="sm:col-span-2"><button class="btn btn-primary">Save changes</button></div>
</form>
@endsection
