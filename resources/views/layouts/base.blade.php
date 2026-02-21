<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    dir="{{ \App\Helpers\LocaleHelper::getSupportedLocales()[app()->getLocale()]['dir'] ?? 'ltr' }}">
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Adventure Travel Experts - Discover Amazing Destinations')</title>
    <meta name="description" content="@yield('description', 'The premier adventure travel experts with 40 years of experience. Discover amazing destinations worldwide with our trusted, sustainable travel solutions.')">
    <meta name="keywords" content="@yield('keywords')">
    <meta name="robots" content="@yield('robots', 'index, follow')">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('og_title', View::getSection('title'))">
    <meta property="og:description" content="@yield('og_description', View::getSection('description'))">
    @hasSection('og_image')
        <meta property="og:image" content="@yield('og_image')">
    @endif

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('og_title', View::getSection('title'))">
    <meta property="twitter:description" content="@yield('og_description', View::getSection('description'))">
    @hasSection('og_image')
        <meta property="twitter:image" content="@yield('og_image')">
    @endif

    <!-- Google Font -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Playfair:ital,opsz,wght@0,5..1200,300..900;1,5..1200,300..900&display=swap" rel="stylesheet">

    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/main.js'])

    @stack('styles')
    @stack('schema')
</head>

<body class="bg-gray-50 min-h-screen {{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
    @include('components.header')
    <!-- Main Content -->
    @yield('content')
    @include('layouts.footer')
    @stack('scripts')
</body>

</html>
