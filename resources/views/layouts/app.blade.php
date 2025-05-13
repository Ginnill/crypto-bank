<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta description="BSS Cripto - Your go-to platform for cryptocurrency trading and information.">
    <title>{{ $title ?? 'BSS Cripto' }}</title>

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
