@extends('layouts.public')
@section('content')

{{-- Hero --}}
<section class="relative overflow-hidden">
  <div class="absolute inset-x-0 top-0 -z-10 h-[34rem] bg-gradient-to-b from-forest-50 to-alabaster"></div>
  <div class="mx-auto grid max-w-6xl items-center gap-12 px-4 py-14 sm:px-6 md:py-20 lg:grid-cols-2">
    <div>
      <p class="inline-flex items-center gap-2 rounded-full border border-gold-300 bg-gold-50 px-3 py-1 text-xs font-semibold text-gold-700">Free to run. No paid APIs.</p>
      <h1 class="mt-5 font-display text-4xl font-bold leading-[1.1] tracking-tight text-forest-800 sm:text-5xl">Tell us what hurts. We find the doctor who treats it, close to you.</h1>
      <p class="mt-5 max-w-xl text-lg leading-relaxed text-stone-600">{{ config('clinic.name') }} matches patients to doctors by condition, neighbourhood and open slots, then handles the booking, prescription and invoice in one place.</p>
      <div class="mt-8 flex flex-wrap gap-3">
        <a href="{{ route('register') }}" class="btn btn-accent px-6 py-3 text-base">Find my doctor</a>
        <a href="#how" class="btn btn-ghost px-6 py-3 text-base">See how it works</a>
      </div>
      <p class="mt-4 text-xs text-stone-500">Doctor or clinic admin? Use the Login button at the top right.</p>
    </div>

    <div class="relative" aria-hidden="true">
      <div class="rounded-3xl border border-line bg-white p-5 shadow-[0_20px_50px_-24px_rgba(15,42,28,.35)] sm:p-6">
        <p class="text-xs font-semibold text-stone-500">Example search</p>
        <div class="mt-2 rounded-xl border border-line bg-alabaster px-3.5 py-2.5 text-sm">Chest tightness, Satellite Town</div>
        <div class="mt-4 space-y-3">
          @foreach ([['Cardiology', 'Treats chest pain, hypertension', 96, 'Today 11:20 AM'], ['General Physician', 'Treats fever, flu, diabetes', 71, 'Tomorrow 09:15 AM']] as $i => $m)
          <div class="flex items-center gap-3 rounded-xl border {{ $i === 0 ? 'border-forest-300 bg-forest-50' : 'border-line' }} p-3">
            <div class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-forest-700 font-display text-lg font-bold text-white">{{ $i === 0 ? 'A' : 'S' }}</div>
            <div class="min-w-0 flex-1"><p class="truncate text-sm font-semibold">{{ $m[0] }}</p><p class="truncate text-xs text-stone-500">{{ $m[1] }}</p><p class="mt-0.5 text-xs font-medium text-forest-700">{{ $m[3] }}</p></div>
            <span class="rounded-full bg-gold-400 px-2.5 py-1 text-xs font-bold text-forest-900">{{ $m[2] }}%</span>
          </div>
          @endforeach
        </div>
        <p class="mt-4 text-[11px] text-stone-400">Illustration only. Real results use your doctors' profiles and live availability.</p>
      </div>
    </div>
  </div>
</section>

{{-- How it works --}}
<section id="how" class="mx-auto max-w-6xl scroll-mt-20 px-4 py-16 sm:px-6">
  <h2 class="font-display text-3xl font-bold text-forest-800">How it works</h2>
  <p class="mt-2 max-w-2xl text-stone-600">Four steps from symptom to receipt.</p>
  <ol class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
    @foreach ([
      ['Register', 'Create a patient account with your area and contact number.'],
      ['Describe', 'Type your condition or symptom. Matching runs on the clinic server, instantly.'],
      ['Book', 'Pick an open slot. Two people can never hold the same slot.'],
      ['Visit and pay', 'Get your prescription and an invoice you can print or share on WhatsApp.'],
    ] as $i => $s)
    <li class="card">
      <span class="grid h-8 w-8 place-items-center rounded-full bg-forest-700 text-sm font-bold text-white">{{ $i + 1 }}</span>
      <h3 class="mt-4 font-semibold text-forest-800">{{ $s[0] }}</h3>
      <p class="mt-1 text-sm leading-relaxed text-stone-600">{{ $s[1] }}</p>
    </li>
    @endforeach
  </ol>
</section>

{{-- Features --}}
<section id="features" class="scroll-mt-20 bg-white py-16">
  <div class="mx-auto max-w-6xl px-4 sm:px-6">
    <h2 class="font-display text-3xl font-bold text-forest-800">Built for real clinic days</h2>
    <div class="mt-10 grid gap-x-10 gap-y-8 md:grid-cols-2">
      @foreach ([
        ['Disease-based doctor matching', 'Ranks doctors by the conditions they treat, their specialty, your neighbourhood and their next open slot. Every result explains why it was suggested.'],
        ['Conflict-free appointments', 'Slots are locked at the database level, so double bookings cannot happen even when two patients tap at the same second.'],
        ['Queue and visit tracking', 'Doctors confirm, check in, complete or mark no-shows. Every status change is time-stamped in a history.'],
        ['Prescriptions and invoices', 'Print-ready pages that save cleanly as PDF from the browser. No export library, no fee.'],
        ['Local payment tracking', 'Record Cash, JazzCash, EasyPaisa or Bank transfers with a reference number. No payment gateway needed.'],
        ['WhatsApp click-to-chat', 'Appointment reminders and invoice sharing through free wa.me links. Nothing is sent without a human tapping send.'],
      ] as $f)
      <div class="border-l-4 border-gold-400 pl-5"><h3 class="font-semibold text-forest-800">{{ $f[0] }}</h3><p class="mt-1 text-sm leading-relaxed text-stone-600">{{ $f[1] }}</p></div>
      @endforeach
    </div>
  </div>
</section>

{{-- Specialties & doctors --}}
<section id="doctors" class="mx-auto max-w-6xl scroll-mt-20 px-4 py-16 sm:px-6">
  <h2 class="font-display text-3xl font-bold text-forest-800">Specialties and doctors</h2>
  <div class="mt-6 flex flex-wrap gap-2">
    @foreach ($specializations as $s)<span class="rounded-full border border-line bg-white px-3.5 py-1.5 text-sm text-forest-800">{{ $s }}</span>@endforeach
  </div>

  @if ($doctors->isNotEmpty())
  <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
    @foreach ($doctors as $d)
    <article class="card transition hover:border-forest-300">
      <div class="flex items-center gap-3">
        <div class="grid h-12 w-12 place-items-center rounded-full bg-forest-700 font-display text-lg font-bold text-white">{{ mb_strtoupper(mb_substr(ltrim(str_replace(['Dr.', 'Dr '], '', $d->user->name)), 0, 1)) }}</div>
        <div class="min-w-0"><h3 class="truncate font-semibold">{{ $d->user->name }}</h3><p class="truncate text-sm text-forest-700">{{ $d->specialization }}</p></div>
      </div>
      <p class="mt-3 text-sm text-stone-600">{{ $d->area ? $d->area.', ' : '' }}{{ $d->city }}</p>
      <p class="mt-1 text-sm font-semibold">{{ \App\Support\Fmt::money($d->consultation_fee) }} <span class="font-normal text-stone-500">per consultation</span></p>
    </article>
    @endforeach
  </div>
  @else
  <p class="mt-8 rounded-xl border border-dashed border-line bg-white p-6 text-sm text-stone-500">Doctors appear here once they complete their profiles.</p>
  @endif
</section>

{{-- Security --}}
<section id="security" class="scroll-mt-20 bg-forest-800 py-16 text-forest-100">
  <div class="mx-auto grid max-w-6xl gap-10 px-4 sm:px-6 lg:grid-cols-2">
    <div>
      <h2 class="font-display text-3xl font-bold text-white">Your records stay yours</h2>
      <p class="mt-3 leading-relaxed text-forest-200">Health data is sensitive, so privacy is built into the structure, not bolted on.</p>
      <div class="mt-6 rounded-xl border border-gold-400/40 bg-forest-900/50 p-4 text-xs leading-relaxed text-forest-200"><strong class="text-gold-300">Medical disclaimer.</strong> {{ config('clinic.disclaimer') }}</div>
    </div>
    <ul class="grid gap-4 sm:grid-cols-2">
      @foreach ([
        ['Strict data isolation', 'Doctors see only their own patients, queue, prescriptions and invoices. Patients see only their own.'],
        ['Role-based access', 'Admin, doctor and patient areas are separated by middleware and policies on every record.'],
        ['Protected sign-in', 'Hashed passwords, login rate limiting, CSRF protection and session renewal.'],
        ['Clinical notes stay private', 'Admins manage accounts and billing overview but cannot open prescriptions.'],
        ['Audit trail', 'Appointment status changes are recorded with who and when.'],
        ['No third-party tracking', 'No paid APIs and no ad trackers. Click-to-chat links open WhatsApp only when you tap them.'],
      ] as $s)
      <li class="rounded-xl bg-forest-700/60 p-4"><h3 class="text-sm font-semibold text-white">{{ $s[0] }}</h3><p class="mt-1 text-xs leading-relaxed text-forest-200">{{ $s[1] }}</p></li>
      @endforeach
    </ul>
  </div>
</section>

{{-- FAQ --}}
<section class="mx-auto max-w-3xl px-4 py-16 sm:px-6">
  <h2 class="font-display text-3xl font-bold text-forest-800">Questions</h2>
  <div class="mt-6 divide-y divide-line rounded-2xl border border-line bg-white">
    @foreach ([
      ['Who creates doctor accounts?', 'Only the clinic Super Admin, using a name, email and password. The doctor then signs in and completes their own profile, conditions, fee, address and timings.'],
      ['Is this a diagnosis tool?', 'No. Matching suggests doctors who list your condition. It never diagnoses and is not for emergencies.'],
      ['How do payments work?', 'The doctor records how you paid (Cash, JazzCash, EasyPaisa or Bank) and an optional reference. Nothing is charged online.'],
      ['Can I get my invoice on WhatsApp?', 'Yes. Open the invoice and tap the WhatsApp button. It opens a ready-to-send message in your own WhatsApp.'],
    ] as $q)
    <details class="group p-5"><summary class="flex cursor-pointer list-none items-center justify-between font-semibold text-forest-800">{{ $q[0] }}<span class="text-gold-600 transition group-open:rotate-45">+</span></summary><p class="mt-3 text-sm leading-relaxed text-stone-600">{{ $q[1] }}</p></details>
    @endforeach
  </div>
</section>

<section class="mx-auto max-w-6xl px-4 sm:px-6">
  <div class="rounded-3xl bg-forest-700 px-6 py-12 text-center sm:px-12">
    <h2 class="font-display text-3xl font-bold text-white">Ready to find the right doctor?</h2>
    <p class="mx-auto mt-3 max-w-xl text-forest-100">Create a free patient account and get matched in under a minute.</p>
    <a href="{{ route('register') }}" class="btn btn-accent mt-7 px-7 py-3 text-base">Register as a patient</a>
  </div>
</section>
@endsection
