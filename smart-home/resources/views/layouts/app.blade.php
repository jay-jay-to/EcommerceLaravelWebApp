<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>{{ config('app.name', 'SmartHome Store') }}</title>
  @if (! app()->runningUnitTests())
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  @endif
</head>
<body class="font-sans">
  @include('partials.nav')
  <main>
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
      <div class="alert alert-danger">
        <ul>
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
        </ul>
      </div>
    @endif

    {{-- Support both Blade components (<x-app-layout>) and classic @extends sections --}}
    {{ $slot ?? '' }}
    @yield('content')
  </main>
</body>
</html>