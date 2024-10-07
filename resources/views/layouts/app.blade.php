<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

    <head>
        <meta charset="utf-8">
        <meta content="width=device-width, initial-scale=1" name="viewport">

        <!-- CSRF Token -->
        <meta content="{{ csrf_token() }}" name="csrf-token">

        <title>@yield('title')</title>

        <!-- Fonts -->
        <link href="//fonts.bunny.net" rel="dns-prefetch">
        <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
        <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <!-- Scripts -->
        @vite(['resources/sass/app.scss', 'resources/js/app.js'])
        <link href="{{ asset('lte/src/css/adminlte.css') }}" rel="stylesheet">
        <style>
            .main {
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                background: linear-gradient(-45deg, #ffc107, #000000);
            }
        </style>
    </head>

    <body>
        <div id="app">

            <main class="main">
                @yield('content')
                
            </main>
        </div>
    </body>

</html>
