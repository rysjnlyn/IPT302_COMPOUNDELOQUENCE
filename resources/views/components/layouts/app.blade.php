@props(['title'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title }}</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-white font-sans text-stone-900 antialiased">
        <main class="mx-auto max-w-6xl px-4 py-8 sm:px-8 sm:py-12">
            {{ $slot }}
        </main>
    </body>
</html>
