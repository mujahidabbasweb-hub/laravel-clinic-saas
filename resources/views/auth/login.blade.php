@extends('layouts.public')
@section('title', 'Login | '.config('clinic.name'))
@section('no_modal', '1')
@section('content')
<div class="mx-auto max-w-md px-4 py-14 sm:py-20">
  <div class="card shadow-sm">
    <h1 class="font-display text-3xl font-bold text-forest-800">Sign in</h1>
    <p class="mb-6 mt-1 text-sm text-stone-500">Pick your role, then enter your details.</p>
    @include('auth._login-form', ['id' => 'p'])
  </div>
</div>
@endsection
