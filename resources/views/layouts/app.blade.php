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
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
            {{-- Main grid layout with Sidebar and Content Area --}}
            <div class="md:grid md:grid-cols-[280px_1fr]">
        
                {{-- Sidebar (from navigation.blade.php) --}}
                <aside class="hidden md:flex">
                    @include('layouts.navigation')
                </aside>
        
                {{-- Main Content Column --}}
                <div class="flex flex-col">
                    
                    {{-- Page Header --}}
                    @if (isset($header))
                        <header class="bg-white dark:bg-gray-800 shadow">
                            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                                {{ $header }}
                            </div>
                        </header>
                    @endif
        
                    {{-- Page Content Slot --}}
                    <main class="flex-grow">
                        {{ $slot }}
                    </main>
                </div>
                
            </div>
        </div>
    </body>
</html>