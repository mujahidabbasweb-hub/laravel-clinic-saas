<form method="POST" action="{{ route('login.store') }}" x-data="{ role: '{{ $role }}' }" class="space-y-4" novalidate>
  @csrf
  <input type="hidden" name="role" :value="role">
  <div class="grid grid-cols-3 gap-1 rounded-xl bg-forest-50 p-1 text-sm font-semibold" role="tablist">
    @foreach (['patient' => 'Patient', 'doctor' => 'Doctor', 'admin' => 'Admin'] as $key => $label)
      <button type="button" role="tab" @click="role='{{ $key }}'" :aria-selected="role==='{{ $key }}'"
        :class="role==='{{ $key }}' ? 'bg-forest-700 text-white shadow-sm' : 'text-forest-700 hover:bg-forest-100'"
        class="rounded-lg px-3 py-2 transition">{{ $label }}</button>
    @endforeach
  </div>
  @if ($errors->has('email'))
    <div class="rounded-xl border border-gold-300 bg-gold-50 px-3 py-2 text-sm text-gold-700" role="alert">{{ $errors->first('email') }}</div>
  @endif
  <div>
    <label class="label" for="email-{{ $id ?? 'm' }}">Email</label>
    <input id="email-{{ $id ?? 'm' }}" class="input" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="you@example.com">
  </div>
  <div>
    <label class="label" for="pw-{{ $id ?? 'm' }}">Password</label>
    <input id="pw-{{ $id ?? 'm' }}" class="input" type="password" name="password" required autocomplete="current-password">
  </div>
  <label class="flex items-center gap-2 text-sm text-stone-600"><input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded accent-forest-700"> Keep me signed in on this device</label>
  <button class="btn btn-primary w-full" type="submit">Sign in as <span x-text="role" class="capitalize"></span></button>
  <p class="text-center text-xs text-stone-500" x-show="role==='patient'">New here? <a href="{{ route('register') }}" class="link">Create a patient account</a></p>
  <p class="text-center text-xs text-stone-500" x-show="role==='doctor'" x-cloak>Doctor accounts are created by the clinic administrator.</p>
  <p class="text-center text-xs text-stone-500" x-show="role==='admin'" x-cloak>Restricted to the Super Admin.</p>
</form>
