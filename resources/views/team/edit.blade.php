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
    <label for="phone">Phone</label>
    <input id="phone" name="phone" type="tel" value="{{ old('phone', $charger->phone) }}" placeholder="0300 1234567" @error('phone') aria-invalid="true" aria-describedby="phone-e" @enderror>
    @error('phone')<p class="err" id="phone-e">{{ $message }}</p>@enderror
    <fieldset>
      <legend>What did they say?</legend>
      <div class="picks">
        @foreach (\App\Models\Charger::STATUSES as $k => $v)
          <label><input type="radio" name="status" value="{{ $k }}" @checked(old('status', $charger->status) === $k)><span>{{ $v }}</span></label>
        @endforeach
      </div>
    </fieldset>
    <fieldset>
      <legend>Will they join the free trial?</legend>
      <div class="picks">
        @foreach (\App\Models\Charger::TRIALS as $k => $v)
          <label><input type="radio" name="trial" value="{{ $k }}" @checked(old('trial', $charger->trial) === $k)><span>{{ $v }}</span></label>
        @endforeach
      </div>
    </fieldset>
    <div id="details" data-errors="{{ $errors->hasAny(['location', 'plugs', 'power', 'price_per_kwh', 'hours']) ? 1 : 0 }}">
      <h2>Details for drivers</h2>
      <label for="location">Exact location (needed)</label>
      <input id="location" name="location" value="{{ old('location', $charger->hasExactLocation() ? $charger->latitude.', '.$charger->longitude : '') }}" placeholder="31.5204, 74.3587" @error('location') aria-invalid="true" @enderror aria-describedby="location-h">
      <p class="hint" id="location-h">@error('location')<span class="err">{{ $message }}</span>@else In Google Maps, press and hold on the charger, then copy the numbers here. @enderror</p>
      <button type="button" class="btn quiet" id="here">I'm at the charger now</button>
      <p class="hint" id="here-status" role="status"></p>
      @foreach ([['plugs', 'Plugs', 'CCS2, GB/T, Type 2'], ['power', 'Power', '60 kW'], ['price_per_kwh', 'Price per unit in PKR', '95'], ['hours', 'Hours', '24 hours']] as [$name, $label, $example])
        <label for="{{ $name }}">{{ $label }}</label>
        <input id="{{ $name }}" name="{{ $name }}" @if ($name === 'price_per_kwh') inputmode="decimal" @endif value="{{ old($name, $charger->$name) }}" placeholder="{{ $example }}" @error($name) aria-invalid="true" aria-describedby="{{ $name }}-e" @enderror>
        @error($name)<p class="err" id="{{ $name }}-e">{{ $message }}</p>@enderror
      @endforeach
    </div>
    <label for="contact_name">Person you spoke to</label>
    <input id="contact_name" name="contact_name" value="{{ old('contact_name', $charger->contact_name) }}">
    <label for="notes">Notes</label>
    <textarea id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
    <button class="btn">Save result</button>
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
(function () {
  var box = document.getElementById('details');
  function show() {
    var picked = document.querySelector('[name=status]:checked');
    box.hidden = !(picked && picked.value === 'working') && box.dataset.errors !== '1';
  }
  document.querySelectorAll('[name=status]').forEach(function (r) { r.addEventListener('change', show); });
  show();
})();
document.getElementById('here').addEventListener('click', function () {
  var s = document.getElementById('here-status');
  if (!navigator.geolocation) { s.textContent = 'This browser cannot share a location. Paste the numbers instead.'; return; }
  s.textContent = 'Finding your location…';
  navigator.geolocation.getCurrentPosition(function (p) {
    if (p.coords.accuracy > 100) { s.textContent = 'Your location is only accurate to ' + Math.round(p.coords.accuracy) + ' m. Step outside and try again, or paste the numbers.'; return; }
    document.getElementById('location').value = p.coords.latitude.toFixed(6) + ', ' + p.coords.longitude.toFixed(6);
    s.textContent = 'Location added. Save the result to keep it.';
  }, function () { s.textContent = 'We could not get your location. Allow location for this site, or paste the numbers.'; }, { enableHighAccuracy: true, timeout: 15000 });
});
</script>
@endpush
@endsection
