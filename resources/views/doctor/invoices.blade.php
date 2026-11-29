@extends('layouts.app')
@section('title', 'Invoices')
@section('heading', 'My invoices')
@section('content')
<div class="mb-5 grid gap-4 sm:grid-cols-2">
  <div class="card"><p class="text-sm text-stone-500">Collected</p><p class="mt-1 font-display text-2xl font-bold text-forest-800">{{ \App\Support\Fmt::money($totals['paid']) }}</p></div>
  <div class="card"><p class="text-sm text-stone-500">Waiting for payment</p><p class="mt-1 font-display text-2xl font-bold text-gold-700">{{ \App\Support\Fmt::money($totals['unpaid']) }}</p></div>
</div>
<form method="GET" class="mb-4 flex gap-2"><select name="status" class="input max-w-xs"><option value="">Any status</option>@foreach (['unpaid','paid','cancelled'] as $s)<option value="{{ $s }}" @selected($status===$s)>{{ ucfirst($s) }}</option>@endforeach</select><button class="btn btn-ghost">Filter</button></form>
<div class="overflow-x-auto rounded-2xl border border-line bg-white">
  <table class="min-w-full divide-y divide-line">
    <thead class="bg-alabaster"><tr><th class="th">Invoice</th><th class="th">Patient</th><th class="th">Total</th><th class="th">Method</th><th class="th">Status</th></tr></thead>
    <tbody class="divide-y divide-line">
      @forelse ($invoices as $i)
      <tr><td class="td"><a class="link" href="{{ route('records.invoice', $i) }}">{{ $i->invoice_number }}</a></td><td class="td">{{ $i->patient->name }}</td><td class="td">{{ \App\Support\Fmt::money($i->total) }}</td><td class="td">{{ $i->methodLabel() }}</td><td class="td"><x-status-badge :status="$i->status" /></td></tr>
      @empty
      <tr><td class="td text-stone-500" colspan="5">No invoices yet. Create one from a visit in Appointments.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
{{ $invoices->links() }}
@endsection
