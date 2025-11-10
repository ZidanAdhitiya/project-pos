<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="stylesheet" href="{{ asset('vendor/hope-ui/css/hope-ui.min.css') }}">
        <link rel="stylesheet" href="{{ asset('vendor/hope-ui/css/custom.min.css') }}">
    </head>
    <body>
        <div class="container-fluid p-0">
            @include('layouts.navigation')

            @isset($header)
                <header class="p-3 border-bottom bg-white">
                    <div class="container">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main class="p-4">
                {{ $slot }}
            </main>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
        <script src="{{ asset('vendor/hope-ui/js/hope-ui.js') }}"></script>
    </body>
    </html>
