@extends('layouts.app')
@section('title', 'Change password')
@section('heading', 'Change password')
@section('sub', 'Use a long, unique password. You stay signed in on this device.')
@section('content')
<form method="POST" action="{{ route('account.password.update') }}" class="card max-w-lg space-y-4">
  @csrf @method('PUT')
  <div><label class="label" for="current_password">Current password</label><input id="current_password" type="password" name="current_password" class="input" required autocomplete="current-password"></div>
  <div><label class="label" for="password">New password</label><input id="password" type="password" name="password" class="input" required autocomplete="new-password"><p class="hint">At least 8 characters with letters and numbers.</p></div>
  <div><label class="label" for="password_confirmation">Confirm new password</label><input id="password_confirmation" type="password" name="password_confirmation" class="input" required autocomplete="new-password"></div>
  <button class="btn btn-primary" type="submit">Update password</button>
</form>
@endsection
