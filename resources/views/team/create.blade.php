@extends('layout')
@section('title', 'Add a charger')
@section('noindex', '1')
@section('content')
<article class="page narrow">
  <a class="back" href="{{ route('team.index') }}">Call list</a>
  <h1>Add a charger</h1>
  <form method="post" action="{{ route('team.store') }}" class="form">
    @csrf
    @foreach (['name' => 'Name', 'address' => 'Address', 'city' => 'City'] as $name => $label)
      <label for="{{ $name }}">{{ $label }}</label>
      <input id="{{ $name }}" name="{{ $name }}" value="{{ old($name, $name === 'city' ? 'Lahore' : '') }}" required @error($name) aria-invalid="true" aria-describedby="{{ $name }}-e" @enderror>
      @error($name)<p class="err" id="{{ $name }}-e">{{ $message }}</p>@enderror
    @endforeach
    <button class="btn">Add charger</button>
  </form>
</article>
@endsection
