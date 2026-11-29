<span class="inline-flex items-center gap-2.5">
  <span class="relative grid h-9 w-9 place-items-center rounded-xl bg-forest-700">
    <svg viewBox="0 0 24 24" class="h-5 w-5 text-white" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
    <span class="absolute -right-0.5 -top-0.5 h-2.5 w-2.5 rounded-full bg-gold-400 ring-2 ring-alabaster"></span>
  </span>
  <span class="font-display text-xl font-bold tracking-tight {{ $dark ?? false ? 'text-white' : 'text-forest-800' }}">{{ config('clinic.name') }}</span>
</span>
