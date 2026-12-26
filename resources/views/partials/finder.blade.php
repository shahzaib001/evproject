{{-- Needs $chargers and $team (bool). The visitor's position stays in the browser. --}}
<section class="locate" aria-label="Your location">
  <button type="button" class="btn" id="locate">Use my location</button>
  <label for="area">or start from</label>
  <select id="area">
    <option value="">Choose an area</option>
    @foreach (config('areas') as $name => [$lat, $lng])
      <option value="{{ $lat }},{{ $lng }}">{{ $name }}</option>
    @endforeach
  </select>
  <p id="locate-status" role="status"></p>
</section>
<div class="finder" id="finder">
  <div id="map" aria-label="Map of chargers"></div>
  <div class="results">
    <ol class="list" id="list">
      @foreach ($chargers as $c)
        @php($exact = $c->hasExactLocation())
        <li class="row" data-id="{{ $c->id }}" data-name="{{ $c->name }}" data-status="{{ $c->status }}" data-trial="{{ $c->trial }}"
            @if ($c->latitude !== null) data-lat="{{ $c->latitude }}" data-lng="{{ $c->longitude }}" @endif data-exact="{{ $exact ? 1 : 0 }}"
            data-url="{{ $team ? route('team.edit', $c) : route('charger', $c->slug) }}">
          <div class="sign" aria-hidden="true"><b>–</b><small>km</small></div>
          <div class="info">
            <h2><a href="{{ $team ? route('team.edit', $c) : route('charger', $c->slug) }}">{{ $c->name }}</a></h2>
            <p class="addr">{{ $c->address }}</p>
            <p class="meta">
              <span class="sr dist"></span>
              @if ($c->power)<span>{{ $c->power }}</span>@endif
              @if ($team)
                <span class="tag {{ $c->status }}">{{ $c->statusLabel() }}</span>
                @if ($c->trial !== 'not_asked')<span class="tag trial-{{ $c->trial }}">Trial: {{ strtolower($c->trialLabel()) }}</span>@endif
                @if ($c->latitude === null)<span>Place unknown</span>@elseif (! $exact)<span>Rough location</span>@endif
              @else
                @if ($c->price_per_kwh)<span>PKR {{ rtrim(rtrim(number_format($c->price_per_kwh, 2), '0'), '.') }}/kWh</span>@endif
                <span>Checked {{ $c->checked_at->format('j M Y') }}</span>
              @endif
            </p>
            <p class="acts">
              @if ($team)
                @if ($c->phone)<a class="act main" href="tel:{{ $c->phone }}">Call</a>@else<a class="act main" href="{{ $c->searchUrl() }}" target="_blank" rel="noopener">Find number</a>@endif
                <a class="act" href="{{ route('team.edit', $c) }}">Record call</a>
              @else
                <a class="act main" href="{{ $c->directionsUrl() }}" target="_blank" rel="noopener">Directions</a>
                @if ($c->phone)<a class="act" href="tel:{{ $c->phone }}">Call</a>@endif
              @endif
              <span class="sr">{{ $c->name }}</span>
            </p>
          </div>
        </li>
      @endforeach
    </ol>
    <p class="none" id="none" hidden>No chargers in this group.</p>
  </div>
</div>
@push('scripts')
<script src="/vendor/leaflet/leaflet.js"></script>
<script src="/js/finder.js?v={{ filemtime(public_path('js/finder.js')) }}"></script>
@endpush
