@extends('layouts.app')
@section('title', 'My prescriptions')
@section('heading', 'My prescriptions')
@section('content')
<div class="space-y-3">
@forelse ($prescriptions as $rx)
  <a href="{{ route('records.prescription', $rx) }}" class="card block !p-4 transition hover:border-forest-300">
    <div class="flex flex-wrap items-center justify-between gap-2">
      <div><p class="font-semibold">{{ $rx->diagnosis }}</p><p class="text-sm text-stone-500">{{ $rx->doctor->name }} · {{ $rx->created_at->format('d M Y') }} · {{ $rx->items->count() }} medicine{{ $rx->items->count() === 1 ? '' : 's' }}</p></div>
      <span class="text-sm font-medium text-forest-700">View and print</span>
    </div>
  </a>
@empty
  <p class="rounded-xl border border-dashed border-line bg-white p-6 text-sm text-stone-500">Prescriptions from your visits will appear here.</p>
@endforelse
</div>
{{ $prescriptions->links() }}
@endsection
