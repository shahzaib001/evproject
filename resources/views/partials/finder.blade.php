{{-- Needs $chargers and $team (bool). The visitor's position stays in the browser. --}}
<div class="finder" data-team="{{ $team ? 1 : 0 }}">
  <div class="mapside">
    <div id="map" role="region" aria-label="Map of chargers"></div>
    <div class="bar">
      <label class="sr" for="area">Choose an area</label>
      <select id="area">
        <option value="">Choose an area in Lahore</option>
        @foreach (config('areas') as $name => [$lat, $lng])
          <option value="{{ $lat }},{{ $lng }}">{{ $name }}</option>
        @endforeach
      </select>
      <button type="button" class="round" data-locate aria-label="Use my location">
        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="12" cy="12" r="6"/><path d="M12 2v4M12 18v4M2 12h4M18 12h4"/></svg>
      </button>
    </div>
  </div>
  <div class="sheet">
    @if (session('saved'))<p class="saved" role="status">{{ session('saved') }}</p>@endif
    <h1 id="title">{{ $team ? 'Call list' : 'Find a charger near you' }}</h1>
    <p id="locate-status" role="status">{{ $team ? 'Use your location to see the nearest first.' : 'We call every charger to check it works.' }}</p>
    <button type="button" class="btn wide" id="start" data-locate>Use my location</button>
    @if ($team)
      <div class="chips" role="group" aria-label="Show">
        @foreach (['to_call' => 'To call', 'working' => 'Working', 'trial' => 'In trial', 'all' => 'All'] as $key => $label)
          <button type="button" data-filter="{{ $key }}" aria-pressed="{{ $key === 'to_call' ? 'true' : 'false' }}">{{ $label }} <b>{{ $counts[$key] }}</b></button>
        @endforeach
      </div>
    @endif
    <ol class="list" id="list">
      @foreach ($chargers as $c)
        @php($exact = $c->hasExactLocation())
        @php($url = $team ? route('team.edit', $c) : route('charger', $c->slug))
        <li class="row" data-id="{{ $c->id }}" data-name="{{ $c->name }}" data-status="{{ $c->status }}" data-trial="{{ $c->trial }}" data-url="{{ $url }}"
            @if ($c->latitude !== null) data-lat="{{ $c->latitude }}" data-lng="{{ $c->longitude }}" @endif data-exact="{{ $exact ? 1 : 0 }}">
          <div class="rowtop">
            <h2><a href="{{ $url }}">{{ $c->name }}</a></h2>
            <p class="dist"></p>
          </div>
          @if ($team)
            <p class="soft">{{ $c->address }}</p>
            <p class="meta">
              @if ($c->status !== 'not_checked')<span class="tag {{ $c->status }}">{{ $c->statusLabel() }}</span>@endif
              @if ($c->trial !== 'not_asked')<span class="tag trial-{{ $c->trial }}">Trial: {{ strtolower($c->trialLabel()) }}</span>@endif
              @if ($c->latitude === null)<span class="tag">Place unknown</span>@endif
            </p>
          @else
            <p class="soft">{{ collect([$c->power, $c->priceLabel(), $c->plugs])->filter()->join(' · ') }}</p>
            <p class="good">Working. {{ $c->checkedLabel() }}</p>
          @endif
          <p class="acts">
            @if ($team)
              @if ($c->phone)<a class="btn" href="tel:{{ $c->phone }}">Call<span class="sr"> {{ $c->name }}</span></a>@else<a class="btn" href="{{ $c->searchUrl() }}" target="_blank" rel="noopener">Find number<span class="sr"> for {{ $c->name }}</span></a>@endif
              <a class="btn quiet" href="{{ $url }}">Save result<span class="sr"> for {{ $c->name }}</span></a>
            @else
              <a class="btn" href="{{ $c->directionsUrl() }}" target="_blank" rel="noopener">Directions<span class="sr"> to {{ $c->name }}</span></a>
              @if ($c->phone)<a class="btn quiet" href="tel:{{ $c->phone }}">Call<span class="sr"> {{ $c->name }}</span></a>@endif
            @endif
          </p>
        </li>
      @endforeach
    </ol>
    <p class="none" id="none" hidden>Nothing here yet. Choose another group above.</p>
    @if ($team)<a class="btn quiet wide" href="{{ route('team.create') }}">Add a charger that isn't listed</a>@endif
  </div>
</div>
@push('scripts')
<script src="/vendor/leaflet/leaflet.js"></script>
<script src="/js/finder.js?v={{ filemtime(public_path('js/finder.js')) }}"></script>
@endpush
