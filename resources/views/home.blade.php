@extends('layout')
@section('title', 'EV chargers near me in Lahore')
@section('body', $chargers->isEmpty() ? '' : 'map')
@section('content')
@if ($chargers->isEmpty())
  <article class="page">
    <h1>We're calling Lahore's chargers now</h1>
    <p class="lead">A charger appears here once we've confirmed that it works, that anyone can use it, and exactly where it is.</p>
    @auth<p class="acts"><a class="btn" href="{{ route('team.index') }}">Open the call list</a></p>@endauth
  </article>
@else
  @include('partials.finder', ['team' => false])
@endif
@endsection
