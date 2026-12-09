<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('partials.app-install-head')

    <title>@yield('title', 'BEM Transport') — Public Bus Transport</title>
    <meta name="description" content="@yield('meta_description', 'BEM Transport — safe, reliable and affordable public bus transport. City routes, intercity travel and charter services.')">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="{{ asset('css/required-fields.css') }}" rel="stylesheet">
</head>
<body class="min-h-screen bg-white font-sans text-slate-800 antialiased">

    @include('partials.nav')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

</body>
</html>
