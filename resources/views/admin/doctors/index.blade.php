@extends('layouts.app')
@section('title', 'Doctors')
@section('heading', 'Doctors')
@section('actions')<a href="{{ route('admin.doctors.create') }}" class="btn btn-accent">Add doctor</a>@endsection
@section('content')
<form method="GET" class="mb-4 flex gap-2"><input name="q" value="{{ $q }}" class="input max-w-sm" placeholder="Search name or email"><button class="btn btn-ghost">Search</button></form>
<div class="overflow-x-auto rounded-2xl border border-line bg-white">
  <table class="min-w-full divide-y divide-line">
    <thead class="bg-alabaster"><tr><th class="th">Doctor</th><th class="th">Specialization</th><th class="th">City</th><th class="th">Profile</th><th class="th">Account</th><th class="th"></th></tr></thead>
    <tbody class="divide-y divide-line">
      @forelse ($doctors as $d)
      <tr>
        <td class="td"><p class="font-medium">{{ $d->name }}</p><p class="text-xs text-stone-500">{{ $d->email }}</p></td>
        <td class="td">{{ $d->doctorProfile?->specialization ?? '—' }}</td>
        <td class="td">{{ $d->doctorProfile?->city ?? '—' }}</td>
        <td class="td"><x-status-badge :status="$d->doctorProfile?->is_complete ? 'completed' : 'pending'" /></td>
        <td class="td"><x-status-badge :status="$d->is_active ? 'confirmed' : 'cancelled'" /></td>
        <td class="td text-right"><form method="POST" action="{{ route('admin.doctors.toggle', $d) }}" onsubmit="return confirm('Change this account status?')">@csrf @method('PATCH')<button class="btn btn-ghost btn-sm">{{ $d->is_active ? 'Deactivate' : 'Activate' }}</button></form></td>
      </tr>
      @empty
      <tr><td class="td text-stone-500" colspan="6">No doctors yet. Add the first one.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
{{ $doctors->links() }}
@endsection
