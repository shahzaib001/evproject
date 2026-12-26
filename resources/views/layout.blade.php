<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title') | EV Charger Near Me</title>
<meta name="description" content="@yield('description', 'Find a working EV charger near you in Lahore. Every charger is checked by our team.')">
<meta name="theme-color" content="#ffffff">
@hasSection('noindex')<meta name="robots" content="noindex">@endif
<link rel="preload" href="/fonts/hanken-grotesk-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="/vendor/leaflet/leaflet.css">
<link rel="stylesheet" href="/css/site.css?v={{ filemtime(public_path('css/site.css')) }}">
</head>
<body class="@yield('body')">
<a class="skip" href="#main">Skip to content</a>
<header class="top">
  <a class="brand" href="{{ route('home') }}">EV Charger Near Me</a>
  <nav>
    @auth
      <a href="{{ route('team.index') }}">Call list</a>
      <form method="post" action="{{ route('logout') }}">@csrf<button class="link">Log out</button></form>
    @endauth
  </nav>
</header>
<main id="main">@yield('content')</main>
<footer class="foot">
  <p>Charger registrations come from the NEECA public list. Drivers see a charger only after our team has confirmed it works.</p>
  @guest<a href="{{ route('login') }}">Team login</a>@endguest
</footer>
@stack('scripts')
</body>
</html>
