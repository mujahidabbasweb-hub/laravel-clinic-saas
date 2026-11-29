@extends('layouts.base')
@section('body')
@php
$u = auth()->user();
$nav = match ($u->role) {
  'admin' => [['admin.dashboard', 'Overview', 'admin.dashboard'], ['admin.doctors.index', 'Doctors', 'admin.doctors.*'], ['admin.patients', 'Patients', 'admin.patients'], ['admin.appointments', 'Appointments', 'admin.appointments'], ['admin.invoices', 'Invoices', 'admin.invoices']],
  'doctor' => [['doctor.dashboard', 'Today', 'doctor.dashboard'], ['doctor.appointments.index', 'Appointments', 'doctor.appointments.*'], ['doctor.patients.index', 'My patients', 'doctor.patients.*'], ['doctor.invoices.index', 'Invoices', 'doctor.invoices.*'], ['doctor.profile.edit', 'My profile', 'doctor.profile.*']],
  default => [['patient.dashboard', 'Home', 'patient.dashboard'], ['patient.find', 'Find a doctor', 'patient.find'], ['patient.appointments.index', 'Appointments', 'patient.appointments.*'], ['patient.prescriptions.index', 'Prescriptions', 'patient.prescriptions.*'], ['patient.invoices.index', 'Invoices', 'patient.invoices.*'], ['patient.profile.edit', 'My profile', 'patient.profile.*']],
};
@endphp
<div x-data="{ open:false }" class="min-h-screen lg:flex">
  <header class="sticky top-0 z-30 flex h-14 items-center justify-between border-b border-line bg-white px-4 lg:hidden print:hidden">
    <a href="{{ route('dashboard') }}">@include('partials.logo')</a>
    <button type="button" class="btn btn-ghost btn-sm" @click="open=!open" :aria-expanded="open">Menu</button>
  </header>

  <aside :class="open ? 'block' : 'hidden'" class="z-20 w-full shrink-0 border-r border-line bg-white lg:sticky lg:top-0 lg:block lg:h-screen lg:w-64 print:hidden">
    <div class="flex h-full flex-col p-4">
      <a href="{{ route('dashboard') }}" class="mb-6 hidden px-2 pt-2 lg:block">@include('partials.logo')</a>
      <nav class="space-y-1" aria-label="Main">
        @foreach ($nav as [$route, $label, $pattern])
          <a href="{{ route($route) }}" @class(['block rounded-xl px-3 py-2.5 text-sm font-medium transition', 'bg-forest-700 text-white' => request()->routeIs($pattern), 'text-stone-600 hover:bg-forest-50 hover:text-forest-800' => ! request()->routeIs($pattern)])>{{ $label }}</a>
        @endforeach
      </nav>
      <div class="mt-auto border-t border-line pt-4">
        <p class="truncate px-2 text-sm font-semibold">{{ $u->name }}</p>
        <p class="truncate px-2 text-xs capitalize text-stone-500">{{ $u->role === 'admin' ? 'Super Admin' : $u->role }}</p>
        <div class="mt-3 flex gap-2 px-2">
          <a href="{{ route('account.password') }}" class="btn btn-ghost btn-sm flex-1">Password</a>
          <form method="POST" action="{{ route('logout') }}" class="flex-1">@csrf<button class="btn btn-ghost btn-sm w-full" type="submit">Log out</button></form>
        </div>
      </div>
    </div>
  </aside>

  <main class="min-w-0 flex-1">
    <div class="mx-auto max-w-6xl px-4 py-6 sm:px-6 lg:py-10">
      @hasSection('heading')
        <div class="mb-6 flex flex-wrap items-end justify-between gap-3 print:hidden">
          <div><h1 class="font-display text-3xl font-bold text-forest-800">@yield('heading')</h1>@hasSection('sub')<p class="mt-1 text-sm text-stone-500">@yield('sub')</p>@endif</div>
          @yield('actions')
        </div>
      @endif
      @include('partials.flash')
      @yield('content')
      <div class="mt-10">@include('partials.disclaimer')</div>
    </div>
    <footer class="border-t border-line px-4 py-4 text-center text-xs text-stone-500 sm:px-6 print:hidden">
      <a href="https://mujahidtech.infinityfreeapp.com" target="_blank" rel="noopener noreferrer" class="hover:text-forest-700">Mujahid Abbas portfolio</a>
    </footer>
  </main>
</div>
@endsection
