<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title inertia>{{ config('app.name', 'Laravel') }}</title>
        
        <!-- Metronic Styles -->
        {{-- <link href="{{ asset('metronic/css/styles.bundle.css') }}" rel="stylesheet" type="text/css" /> --}}
        
        @vite(['resources/css/app.css', 'resources/js/app.ts'])
        @inertiaHead
        @routes
    </head>
    <body class="app-blank">
        @inertia
        
        <!-- Metronic Scripts -->
        {{-- <script src="{{ asset('metronic/js/scripts.bundle.js') }}"></script> --}}
    </body>
</html>