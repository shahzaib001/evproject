@extends('layout')
@section('title', 'Call list')
@section('noindex', '1')
@section('content')
<div class="head">
  <h1>Call list</h1>
  <p>{{ $counts['to_call'] }} to call, {{ $counts['working'] }} working, {{ $counts['trial'] }} joined the trial.</p>
  <p><a class="back" href="{{ route('team.create') }}">Add a charger that isn't listed</a></p>
</div>
@if (session('saved'))<p class="saved" role="status">{{ session('saved') }}</p>@endif
@if ($chargers->isEmpty())
  <section class="empty"><h2>No chargers loaded</h2><p>Run <code>php artisan chargers:import</code> on the server to load the Lahore list.</p></section>
@else
  <div class="chips" role="group" aria-label="Show">
    @foreach (['to_call' => 'To call', 'working' => 'Working', 'trial' => 'Joined trial', 'all' => 'All'] as $key => $label)
      <button type="button" data-filter="{{ $key }}" aria-pressed="{{ $key === 'to_call' ? 'true' : 'false' }}">{{ $label }} <b>{{ $counts[$key] }}</b></button>
    @endforeach
  </div>
  @include('partials.finder', ['team' => true])
@endif
@endsection
