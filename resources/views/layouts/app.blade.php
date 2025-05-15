<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta description="Sofy Pay - Your go-to platform for cryptocurrency trading and information.">
    <title>{{ $title ?? 'Sofy Pay' }}</title>

    <meta name="description" content="Sofy Pay - Your go-to platform for cryptocurrency trading and information.">
    <meta property="og:title" content="Sofy Pay" />
    <meta property="og:description" content="Sofy Pay - Your go-to platform for cryptocurrency trading and information." />
    {{-- <meta property="og:image" content="{{ asset('images/logo.png') }}" /> --}}
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta name="twitter:card" content="summary_large_image">
    {{-- <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png"> --}}


    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles()
</head>

<body>
    <div class="flex flex-row min-h-screen gap-5 py-5">
        @if (auth()->check() && auth()->user()->hasVerifiedEmail())
            <x-aside-navigation />
        @endif
        <div class="flex-1 flex flex-col justify-between">
            <x-header />
            {{ $slot }}
            <x-footer />
        </div>
    </div>
    @livewireScripts()
</body>

</html>
