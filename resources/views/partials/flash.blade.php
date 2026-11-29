@if (session('success'))
  <div class="mb-5 rounded-xl border border-forest-200 bg-forest-50 px-4 py-3 text-sm text-forest-800" role="status">{{ session('success') }}</div>
@endif
@if (session('warning'))
  <div class="mb-5 rounded-xl border border-gold-300 bg-gold-50 px-4 py-3 text-sm text-gold-700" role="status">{{ session('warning') }}</div>
@endif
@if ($errors->any())
  <div class="mb-5 rounded-xl border border-gold-300 bg-gold-50 px-4 py-3 text-sm text-gold-700" role="alert">
    <p class="font-semibold">Please fix the following:</p>
    <ul class="mt-1 list-disc space-y-0.5 pl-5">
      @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
    </ul>
  </div>
@endif
