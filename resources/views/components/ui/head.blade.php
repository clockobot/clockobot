<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ config('app.name', 'Clockobot') }}</title>

<link rel="icon" href="/favicon.ico" sizes="32x32">
<link rel="icon" type="image/svg+xml" href="{{ asset('images/mascot/head.svg') }}">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<link rel="manifest" href="/site.webmanifest">
<meta name="theme-color" content="#4fc1b5">

{{-- Set before the first paint so that the dark theme never flashes. --}}
<script>document.documentElement.classList.toggle('dark', localStorage.getItem('theme') === 'dark')</script>

@vite(['resources/css/app.css', 'resources/js/app.js'])
