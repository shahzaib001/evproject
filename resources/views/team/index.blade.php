@extends('layout')
@section('title', 'Call list')
@section('noindex', '1')
@section('body', $chargers->isEmpty() ? '' : 'map')
@section('content')
@if ($chargers->isEmpty())
  <article class="page"><h1>No chargers loaded</h1><p class="lead">Run <code>php artisan chargers:import</code> on the server to load the Lahore list.</p></article>
@else
  @include('partials.finder', ['team' => true])
@endif
@endsection
