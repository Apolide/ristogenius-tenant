<!doctype html>
<html lang="{{ app()->getLocale() === 'gr' ? 'el' : app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('public_home.meta.title'))</title>
    <meta name="description" content="@yield('description', __('public_home.meta.description'))">
    <meta name="theme-color" content="#0B5E66">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ __('public_home.meta.title') }}">
    <meta property="og:description" content="{{ __('public_home.meta.description') }}">
    <meta property="og:image" content="{{ url('/assets/ristora/icons/pwa-icon-1024.png') }}">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="canonical" href="{{ url('/'.app()->getLocale()) }}">
    @foreach (['it' => 'it', 'en' => 'en', 'de' => 'de', 'gr' => 'el'] as $urlLocale => $hrefLocale)
        <link rel="alternate" hreflang="{{ $hrefLocale }}" href="{{ url('/'.$urlLocale) }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ url('/it') }}">
    <link rel="icon" type="image/svg+xml" href="/assets/ristora/icons/favicon.svg">
    <link rel="icon" type="image/png" sizes="32x32" href="/assets/ristora/icons/favicon-32.png">
    <link rel="apple-touch-icon" href="/assets/ristora/icons/apple-touch-icon.png">
    <link rel="manifest" href="/site.webmanifest">
    @vite('resources/assets/css/ristora-public-home.css')
</head>
<body class="public-home">
    @include('layouts.partials.public-home-header')
    @yield('content')
    <x-turnstile-script />
</body>
</html>
