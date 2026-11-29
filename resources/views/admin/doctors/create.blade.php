@extends('layouts.app')
@section('title', 'Add doctor')
@section('heading', 'Add a doctor')
@section('sub', 'Only three details are needed. The doctor completes everything else after signing in.')
@section('content')
<form method="POST" action="{{ route('admin.doctors.store') }}" class="card max-w-lg space-y-4" autocomplete="off">
  @csrf
  <div><label class="label" for="name">Full name</label><input id="name" name="name" class="input" value="{{ old('name') }}" required placeholder="Dr. Ayesha Khan"></div>
  <div><label class="label" for="email">Email</label><input id="email" type="email" name="email" class="input" value="{{ old('email') }}" required></div>
  <div><label class="label" for="password">Temporary password</label><input id="password" type="text" name="password" class="input font-mono" required autocomplete="new-password"><p class="hint">At least 8 characters with letters and numbers. Share it securely; the doctor can change it from the sidebar.</p></div>
  <div class="flex gap-3"><button class="btn btn-primary" type="submit">Create doctor account</button><a href="{{ route('admin.doctors.index') }}" class="btn btn-ghost">Cancel</a></div>
</form>
@endsection
