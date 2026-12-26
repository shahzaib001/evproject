@extends('layout')
@section('title', 'EV chargers near me in Lahore')
@section('content')
<div class="head">
  <h1>EV chargers near you</h1>
  <p>Starting in Lahore. We call every charger before we list it.</p>
</div>
@if ($chargers->isEmpty())
  <section class="empty">
    <h2>We're calling Lahore's chargers now</h2>
    <p>Chargers appear here once we've confirmed they work, are open to the public, and where exactly they are.</p>
    @auth<a class="btn" href="{{ route('team.index') }}">Open the call list</a>@endauth
  </section>
@else
  @include('partials.finder', ['team' => false])
@endif
@endsection
