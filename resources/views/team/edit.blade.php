@extends('layout')
@section('title', $charger->name)
@section('noindex', '1')
@section('content')
<article class="page">
  <a class="back" href="{{ route('team.index') }}">Call list</a>
  <h1>{{ $charger->name }}</h1>
  <p class="lead">{{ $charger->address }}</p>
  @if ($charger->source_note)<p class="note">{{ $charger->source_note }}</p>@endif
  <p class="acts big">
    @if ($charger->phone)<a class="btn" href="tel:{{ $charger->phone }}">Call</a>@endif
    @if ($charger->whatsappUrl())<a class="btn quiet" href="{{ $charger->whatsappUrl() }}" target="_blank" rel="noopener">WhatsApp</a>@endif
    <a class="btn {{ $charger->phone ? 'quiet' : '' }}" href="{{ $charger->searchUrl() }}" target="_blank" rel="noopener">Find on Google Maps</a>
  </p>
  <details class="script">
    <summary>What to ask</summary>
    <ol>
      <li>Is your EV charger working today?</li>
      <li>Can anyone use it, or only your customers?</li>
      <li>Which plugs does it have, and what power?</li>
      <li>What do you charge per unit, and what are your hours?</li>
      <li>We send EV drivers to working chargers. Would you like to join our free trial?</li>
    </ol>
  </details>
  <form method="post" action="{{ route('team.update', $charger) }}" class="form">
    @csrf @method('put')
    @if ($errors->any())<p class="err box" role="alert">Not saved. Check the fields marked below.</p>@endif
    <div class="two">
      <div>
        <label for="status">Result</label>
        <select id="status" name="status">@foreach (\App\Models\Charger::STATUSES as $k => $v)<option value="{{ $k }}" @selected(old('status', $charger->status) === $k)>{{ $v }}</option>@endforeach</select>
      </div>
      <div>
        <label for="trial">Join the free trial?</label>
        <select id="trial" name="trial">@foreach (\App\Models\Charger::TRIALS as $k => $v)<option value="{{ $k }}" @selected(old('trial', $charger->trial) === $k)>{{ $v }}</option>@endforeach</select>
      </div>
    </div>
    @php($fields = [
      ['phone', 'Phone', 'tel', 'For example 0300 1234567'],
      ['contact_name', 'Person you spoke to', 'text', null],
      ['plugs', 'Plugs', 'text', 'For example CCS2, GB/T, Type 2'],
      ['power', 'Power', 'text', 'From the official list. Correct it if they say otherwise.'],
      ['price_per_kwh', 'Price per unit (PKR)', 'text', null],
      ['hours', 'Hours', 'text', 'For example 24 hours, or 10 am to 10 pm'],
    ])
    <div class="two">
      @foreach ($fields as [$name, $label, $type, $hint])
        <div>
          <label for="{{ $name }}">{{ $label }}</label>
          <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" @if ($name === 'price_per_kwh') inputmode="decimal" @endif value="{{ old($name, $charger->$name) }}" @error($name) aria-invalid="true" @enderror aria-describedby="{{ $name }}-h">
          <p class="hint" id="{{ $name }}-h">@error($name)<span class="err">{{ $message }}</span>@else{{ $hint }}@enderror</p>
        </div>
      @endforeach
    </div>
    <label for="location">Exact location</label>
    <input id="location" name="location" value="{{ old('location', $charger->hasExactLocation() ? $charger->latitude.', '.$charger->longitude : '') }}" placeholder="31.5204, 74.3587" @error('location') aria-invalid="true" @enderror aria-describedby="location-h">
    <p class="hint" id="location-h">@error('location')<span class="err">{{ $message }}</span>@else In Google Maps, press and hold on the charger, then copy the numbers here. @enderror</p>
    <button type="button" class="btn quiet small" id="here">I'm at the charger, use my location</button>
    <p class="hint" id="here-status" role="status"></p>
    <label for="notes">Notes from this call</label>
    <textarea id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
    <button class="btn">Save call</button>
  </form>
  @if ($charger->calls->isNotEmpty())
    <h2>Earlier calls</h2>
    <ul class="calls">
      @foreach ($charger->calls as $call)
        <li><b>{{ $call->statusLabel() }}</b>, trial: {{ strtolower($call->trialLabel()) }}<br>
          <span class="hint">{{ $call->created_at->timezone('Asia/Karachi')->format('j M Y, g:i a') }} by {{ $call->user?->name ?? 'a former team member' }}</span>
          @if ($call->notes)<p>{{ $call->notes }}</p>@endif</li>
      @endforeach
    </ul>
  @endif
  @if ($charger->registrations)<p class="hint">NEECA registration: {{ implode(', ', $charger->registrations) }}@if ($charger->registered_until). Valid until {{ $charger->registered_until->format('j M Y') }}{{ $charger->registered_until->isPast() ? ' (expired in the list)' : '' }}.@endif</p>@endif
</article>
@push('scripts')
<script>
document.getElementById('here').addEventListener('click', function () {
  var s = document.getElementById('here-status');
  if (!navigator.geolocation) { s.textContent = 'This browser cannot share a location. Paste the numbers instead.'; return; }
  s.textContent = 'Finding your location…';
  navigator.geolocation.getCurrentPosition(function (p) {
    if (p.coords.accuracy > 100) { s.textContent = 'Your location is only accurate to ' + Math.round(p.coords.accuracy) + ' m. Step outside and try again, or paste the numbers.'; return; }
    document.getElementById('location').value = p.coords.latitude.toFixed(6) + ', ' + p.coords.longitude.toFixed(6);
    s.textContent = 'Location added. Save the call to keep it.';
  }, function () { s.textContent = 'We could not get your location. Allow location for this site, or paste the numbers.'; }, { enableHighAccuracy: true, timeout: 15000 });
});
</script>
@endpush
@endsection
