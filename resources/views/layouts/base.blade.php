<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', config('clinic.name').' | Clinic, doctor matching and billing')</title>
<meta name="description" content="@yield('description', 'Describe your condition, get matched with the right doctor near you, book a conflict-free slot and keep prescriptions and invoices in one place.')">
<link rel="icon" type="image/svg+xml" href="{{ asset('clinic.svg') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
{{-- Zero-build setup: Tailwind Play CDN + Alpine. For production, compile Tailwind (see README) and swap these two lines. --}}
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = {
  theme: { extend: {
    fontFamily: { sans: ['Inter','ui-sans-serif','system-ui','sans-serif'], display: ['Fraunces','Georgia','serif'] },
    colors: {
      forest: {50:'#f1f6f2',100:'#dfeae1',200:'#bdd5c2',300:'#92b79a',400:'#5f9470',500:'#3d7852',600:'#2c5f40',700:'#1f4a32',800:'#173a28',900:'#0f2a1c'},
      gold: {50:'#fff9eb',100:'#fef0c7',200:'#fde08a',300:'#fbcb4c',400:'#f5b320',500:'#e69a0b',600:'#c47a07',700:'#9c5a0a'},
      alabaster: '#faf8f3', line: '#e7e2d6', ink: '#1f2a24'
    }
  } }
}
</script>
<style type="text/tailwindcss">
  @layer components {
    .btn { @apply inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-gold-400 focus-visible:ring-offset-2 disabled:opacity-50; }
    .btn-primary { @apply bg-forest-700 text-white hover:bg-forest-800; }
    .btn-accent { @apply bg-gold-400 text-forest-900 shadow-sm hover:bg-gold-300; }
    .btn-ghost { @apply border border-line bg-white text-ink hover:border-forest-300 hover:bg-forest-50; }
    .btn-sm { @apply px-3 py-1.5 text-xs; }
    .input { @apply block w-full rounded-xl border border-line bg-white px-3.5 py-2.5 text-sm text-ink placeholder:text-stone-400 focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-200; }
    .label { @apply mb-1.5 block text-sm font-medium text-ink; }
    .hint { @apply mt-1 text-xs text-stone-500; }
    .card { @apply rounded-2xl border border-line bg-white p-5 sm:p-6; }
    .th { @apply px-4 py-3 text-left text-xs font-semibold text-stone-500; }
    .td { @apply px-4 py-3 align-middle text-sm; }
    .link { @apply font-medium text-forest-700 underline decoration-gold-400 decoration-2 underline-offset-4 hover:text-forest-900; }
  }
</style>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
<style>
  [x-cloak]{display:none!important}
  @media (prefers-reduced-motion: reduce){*{transition:none!important;animation:none!important}}
  @media print{body{background:#fff!important}.card{border:0!important;padding:0!important}}
</style>
</head>
<body class="bg-alabaster font-sans text-ink antialiased">
@yield('body')
</body>
</html>
