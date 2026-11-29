@extends('layouts.base')
@section('title', $title)
@section('body')
<main class="grid min-h-screen place-items-center px-4">
  <div class="max-w-md text-center">
    <p class="font-display text-7xl font-bold text-gold-500">{{ $code }}</p>
    <h1 class="mt-3 font-display text-3xl font-bold text-forest-800">{{ $title }}</h1>
    <p class="mt-3 text-stone-600">{{ $message }}</p>
    <a href="{{ url('/') }}" class="btn btn-primary mt-7">Back to home</a>
  </div>
</main>
@endsection
