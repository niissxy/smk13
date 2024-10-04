<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

    <head>
        <meta charset="utf-8">
        <meta content="width=device-width, initial-scale=1" name="viewport">

        <!-- CSRF Token -->
        <meta content="{{ csrf_token() }}" name="csrf-token">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link href="//fonts.bunny.net" rel="dns-prefetch">
        <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/sass/app.scss', 'resources/js/app.js'])
        <link href="{{ asset('lte/src/css/adminlte.css') }}" rel="stylesheet">
        <style>
            .main {
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                background: rgb(2, 0, 36);
                background: linear-gradient(137deg, rgba(2, 0, 36, 1) 0%, rgba(0, 10, 16, 1) 21%, rgba(255, 255, 255, 1) 100%);
            }
        </style>
    </head>

    <body>
        <div id="app">

            <main class=" main">
                @yield('content')
            </main>
        </div>
    </body>

</html>
