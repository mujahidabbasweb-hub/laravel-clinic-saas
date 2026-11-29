@props(['status'])
@php
$map = [
  'pending' => 'bg-gold-100 text-gold-700 ring-gold-300',
  'unpaid' => 'bg-gold-100 text-gold-700 ring-gold-300',
  'confirmed' => 'bg-forest-50 text-forest-700 ring-forest-200',
  'checked_in' => 'bg-forest-700 text-white ring-forest-700',
  'completed' => 'bg-forest-100 text-forest-800 ring-forest-300',
  'paid' => 'bg-forest-100 text-forest-800 ring-forest-300',
  'cancelled' => 'bg-stone-100 text-stone-500 ring-stone-300 line-through',
  'no_show' => 'bg-stone-100 text-stone-600 ring-stone-300',
];
@endphp
<span class="inline-flex items-center whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $map[$status] ?? 'bg-stone-100 text-stone-600 ring-stone-300' }}">{{ ucfirst(str_replace('_', ' ', $status)) }}</span>
