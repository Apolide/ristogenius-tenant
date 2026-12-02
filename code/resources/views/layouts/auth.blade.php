<!DOCTYPE html>
<html lang="en" dir="ltr" data-nav-layout="vertical" data-vertical-style="overlay" class="light" data-header-styles="light" data-menu-styles="light" data-toggled="close">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ristora.app</title>
    <meta name="description" content="Accedi a Ristora.app">
    <!-- Favicon -->
    <meta name="theme-color" content="#0B5E66">
    <link rel="icon" type="image/svg+xml" href="/assets/ristora/icons/favicon.svg">
    <link rel="icon" type="image/png" sizes="32x32" href="/assets/ristora/icons/favicon-32.png">

    <!-- Main Theme Js -->
    <script src="/assets/js/authentication-main.js"></script>
  
    <!-- Style Css -->
    {{-- <link rel="stylesheet" href="/assets/css/style.css"> --}}
    @vite([
        'resources/assets/scss/style.scss',
        'resources/assets/css/icons.css',
    ])

    <!-- Simplebar Css -->
    <link id="style" href="/assets/libs/simplebar/simplebar.min.css" rel="stylesheet">
  
    <!-- Color Picker Css -->
    <link rel="stylesheet" href="/assets/libs/@simonwep/pickr/themes/nano.min.css">
  
    <!-- Swiper Css -->
    <link rel="stylesheet" href="/assets/libs/swiper/swiper-bundle.min.css">


</head>

<body class="ristora-auth bg-white dark:!bg-bodybg">

    @error('turnstile')<div class="alert alert-danger fixed top-4 left-1/2 z-50 -translate-x-1/2" role="alert">{{ $message }}</div>@enderror
    @yield('content')

    <!-- Show Password JS -->
    <script src="/assets/js/show-password.js"></script>
    <x-turnstile-script />

</body>

</html>
