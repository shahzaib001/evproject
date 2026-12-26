@extends('layout')
@section('title', 'Team login')
@section('noindex', '1')
@section('content')
<article class="page narrow">
  <h1>Team login</h1>
  <form method="post" action="{{ route('login') }}" class="form">
    @csrf
    <label for="email">Email</label>
    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required @error('email') aria-invalid="true" aria-describedby="email-e" @enderror>
    @error('email')<p class="err" id="email-e">{{ $message }}</p>@enderror
    <label for="password">Password</label>
    <input id="password" name="password" type="password" autocomplete="current-password" required>
    <button class="btn">Log in</button>
  </form>
</article>
@endsection
