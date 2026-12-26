@extends('layout')
@section('title', $charger->name.' EV charger, '.$charger->city)
@section('description', "EV charger at {$charger->address}, {$charger->city}. Checked by our team on {$charger->checked_at->format('j M Y')}.")
@section('content')
<article class="page">
  <a class="back" href="{{ route('home') }}">All chargers</a>
  <h1>{{ $charger->name }}</h1>
  <p class="lead">{{ $charger->address }}</p>
  <p class="good">Confirmed working. {{ $charger->checkedLabel() }}</p>
  <p class="acts big">
    <a class="btn" href="{{ $charger->directionsUrl() }}" target="_blank" rel="noopener">Directions</a>
    @if ($charger->phone)<a class="btn quiet" href="tel:{{ $charger->phone }}">Call</a>@endif
  </p>
  <dl>
    @foreach (['Plugs' => $charger->plugs, 'Power' => $charger->power, 'Price' => $charger->priceLabel(), 'Hours' => $charger->hours, 'Operator' => $charger->operator] as $label => $value)
      <div><dt>{{ $label }}</dt><dd>{{ $value ?: 'Not known, call to ask' }}</dd></div>
    @endforeach
  </dl>
  <p class="hint">Call before a long drive. A charger can stop working after we check it.</p>
</article>
@endsection
