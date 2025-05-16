<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <meta description="Sofy Pay – Simplifying crypto trading with real-time insights, tools, and secure transactions.">
    <title>{{ $title ?? 'Sofy Pay – Secure & Smart Crypto Payments' }}</title>

    <meta name="description"
        content="Sofy Pay – Simplifying crypto trading with real-time insights, tools, and secure transactions.">
    <meta property="og:title" content="Sofy Pay – Secure & Smart Crypto Payments">
    <meta property="og:description"
        content="Sofy Pay – Simplifying crypto trading with real-time insights, tools, and secure transactions.">
    {{-- <meta property="og:image" content="{{ asset('images/logo.png') }}" > --}}
    <meta property="og:url" content="{{ url()->current() }}">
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
            <div id="sumsub-websdk-container" @class([
                'rounded-3xl',
                'mx-5',
                'border border-neutral-600',
                'overflow-hidden',
                'hidden',
            ])></div>
            {{ $slot }}
            <x-footer />
        </div>
    </div>


    <script src="https://static.sumsub.com/idensic/static/sns-websdk-builder.js"></script>

    @livewireScripts()
</body>

</html>
