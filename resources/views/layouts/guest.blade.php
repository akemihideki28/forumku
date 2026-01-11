<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <link rel="icon" href="{{ asset('images/Gambar Logo forum baru.png') }}" type="image/png">
        <title>KYUKA</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body {
                background: #1a1a2e;
                min-height: 100vh;
                overflow-x: hidden;
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        
        <!-- Rive Animation Background -->
        <canvas id="riveBackground" class="fixed inset-0 w-full h-full z-0"></canvas>
        
        <!-- Main Content -->
        <div class="relative z-10 min-h-screen flex items-center justify-center p-4 lg:p-8">
            {{ $slot }}
        </div>

    </body>
</html>