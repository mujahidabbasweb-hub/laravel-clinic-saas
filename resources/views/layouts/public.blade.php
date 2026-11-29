@extends('layouts.base')
@section('body')
<div x-data="{ menu:false, login: {{ ($errors->has('email') && old('role') && ! View::hasSection('no_modal')) ? 'true' : 'false' }} }" @keydown.escape.window="login=false; menu=false">
  <header class="sticky top-0 z-40 border-b border-line bg-alabaster/90 backdrop-blur">
    <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6">
      <a href="{{ route('home') }}" aria-label="{{ config('clinic.name') }} home">@include('partials.logo')</a>
      <nav class="hidden items-center gap-7 text-sm font-medium text-stone-600 md:flex" aria-label="Primary">
        <a href="{{ route('home') }}#how" class="hover:text-forest-800">How it works</a>
        <a href="{{ route('home') }}#features" class="hover:text-forest-800">Features</a>
        <a href="{{ route('home') }}#doctors" class="hover:text-forest-800">Doctors</a>
        <a href="{{ route('home') }}#security" class="hover:text-forest-800">Privacy</a>
      </nav>
      <div class="flex items-center gap-2">
        @auth
          <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm">Open dashboard</a>
        @else
          <a href="{{ route('register') }}" class="btn btn-ghost btn-sm hidden sm:inline-flex">Register as patient</a>
          @if (View::hasSection('no_modal'))
            <a href="{{ route('login') }}" class="btn btn-accent btn-sm">Login</a>
          @else
            <button type="button" @click="login=true" class="btn btn-accent btn-sm">Login</button>
          @endif
        @endauth
        <button type="button" class="btn btn-ghost btn-sm md:hidden" @click="menu=!menu" :aria-expanded="menu" aria-label="Menu">Menu</button>
      </div>
    </div>
    <div x-show="menu" x-cloak class="border-t border-line bg-white px-4 py-3 text-sm md:hidden">
      <div class="flex flex-col gap-3 font-medium">
        <a href="{{ route('home') }}#how" @click="menu=false">How it works</a>
        <a href="{{ route('home') }}#features" @click="menu=false">Features</a>
        <a href="{{ route('home') }}#doctors" @click="menu=false">Doctors</a>
        <a href="{{ route('home') }}#security" @click="menu=false">Privacy</a>
        @guest<a href="{{ route('register') }}" class="text-forest-700">Register as patient</a>@endguest
      </div>
    </div>
  </header>

  <main>@yield('content')</main>

  <footer class="mt-24 bg-forest-900 text-forest-100">
    <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6">
      <div class="grid gap-8 md:grid-cols-3">
        <div>@include('partials.logo', ['dark' => true])<p class="mt-3 max-w-xs text-sm text-forest-200">Clinic scheduling, smart doctor matching, records and billing in one calm workspace.</p></div>
        <div class="text-sm"><p class="font-semibold text-white">Get started</p>
          <ul class="mt-3 space-y-2 text-forest-200"><li><a class="hover:text-gold-300" href="{{ route('register') }}">Register as a patient</a></li><li><a class="hover:text-gold-300" href="{{ route('login', ['role' => 'doctor']) }}">Doctor login</a></li><li><a class="hover:text-gold-300" href="{{ route('login', ['role' => 'admin']) }}">Admin login</a></li></ul></div>
        <div class="text-xs leading-relaxed text-forest-200"><p class="text-sm font-semibold text-white">Medical disclaimer</p><p class="mt-3">{{ config('clinic.disclaimer') }}</p></div>
      </div>
      <div class="mt-10 flex flex-col gap-2 border-t border-forest-700 pt-6 text-xs sm:flex-row sm:items-center sm:justify-between">
        <p class="text-forest-300">&copy; {{ date('Y') }} {{ config('clinic.name') }}. No paid third-party APIs. Your data stays on your server.</p>
        <a href="https://mujahidtech.infinityfreeapp.com" target="_blank" rel="noopener noreferrer" class="text-gold-300 transition-colors hover:text-white">Created by Mujahid Abbas</a>
      </div>
    </div>
  </footer>

  @guest
  @unless (View::hasSection('no_modal'))
  <div x-show="login" x-cloak class="fixed inset-0 z-50 grid place-items-center overflow-y-auto bg-forest-900/60 p-4" role="dialog" aria-modal="true" aria-label="Login">
    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl sm:p-8" @click.outside="login=false">
      <div class="mb-5 flex items-start justify-between">
        <div><h2 class="font-display text-2xl font-bold text-forest-800">Welcome back</h2><p class="mt-1 text-sm text-stone-500">Choose how you sign in.</p></div>
        <button type="button" class="text-stone-400 hover:text-ink" @click="login=false" aria-label="Close">&times;</button>
      </div>
      @include('auth._login-form', ['role' => old('role', 'patient')])
    </div>
  </div>
  @endunless
  @endguest
</div>
@endsection
