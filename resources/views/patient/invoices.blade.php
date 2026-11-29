@extends('layouts.app')
@section('title', 'My invoices')
@section('heading', 'My invoices')
@section('content')
<div class="overflow-x-auto rounded-2xl border border-line bg-white">
  <table class="min-w-full divide-y divide-line">
    <thead class="bg-alabaster"><tr><th class="th">Invoice</th><th class="th">Doctor</th><th class="th">Date</th><th class="th">Total</th><th class="th">Status</th></tr></thead>
    <tbody class="divide-y divide-line">
      @forelse ($invoices as $i)
      <tr><td class="td"><a class="link" href="{{ route('records.invoice', $i) }}">{{ $i->invoice_number }}</a></td><td class="td">{{ $i->doctor->name }}</td><td class="td">{{ $i->created_at->format('d M Y') }}</td><td class="td">{{ \App\Support\Fmt::money($i->total) }}</td><td class="td"><x-status-badge :status="$i->status" /></td></tr>
      @empty
      <tr><td class="td text-stone-500" colspan="5">No invoices yet.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
{{ $invoices->links() }}
@endsection
