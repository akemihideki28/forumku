<!-- resources/views/welcome.blade.php -->
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('images/Gambar Logo forum baru.png') }}" type="image/png">
    <title>Selamat Datang di KYUKA</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased text-gray-800">

    <!-- Rive Background Welcome -->
    <canvas id="riveBackgroundWelcome" class="fixed top-0 left-0 w-full h-full z-0"></canvas>
    
    <!-- Overlay - Background Lebih Terlihat -->
    <div class="fixed top-0 left-0 w-full h-full bg-gradient-to-br from-white/5 to-transparent z-[1]"></div>

    <!-- Content -->
    <div class="relative z-[2] min-h-screen flex flex-col items-center p-8 max-sm:p-4 max-sm:py-6 lg:p-8">
        
        <div class="relative w-full max-w-5xl bg-white/60 backdrop-blur-sm shadow-2xl rounded-2xl max-sm:rounded-xl p-10 max-sm:p-5 border border-white/30" data-aos="fade-in" data-aos-duration="1000">

            <!-- HEADER -->
            <header class="flex justify-between items-center mb-10 max-sm:flex-col max-sm:gap-4 max-sm:mb-8">
                <a href="/" class="text-2xl max-sm:text-xl font-extrabold bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 bg-clip-text text-transparent">KYUKA</a>

                <nav class="flex items-center gap-4 max-sm:gap-3 text-sm">
                    @auth
                        @if(in_array(auth()->user()->role, ['owner', 'vip']))
                            <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('forum.index') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition">
                                Forum
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="font-semibold text-gray-600 hover:text-indigo-600 transition">
                            Masuk
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition shadow-lg shadow-indigo-500/30 max-sm:px-3">
                                Daftar
                            </a>
                        @endif
                    @endauth
                </nav>
            </header>

            <main>

                <!-- HERO -->
                <section class="text-center mb-12 max-sm:mb-8">
                    <h1 class="text-5xl max-md:text-4xl max-sm:text-3xl font-extrabold text-gray-900 leading-tight" data-aos="fade-up">
                        Bergabunglah dalam Percakapan
                    </h1>
                    <p class="mt-4 max-sm:mt-3 max-w-2xl mx-auto text-lg max-sm:text-base text-gray-600 max-sm:px-2" data-aos="fade-up" data-aos-delay="200">
                        Jelajahi topik, bagikan pengetahuan, dan bangun koneksi dalam komunitas kami yang terus berkembang.
                    </p>

                    <!-- ANIMASI RIVE -->
                    <div class="flex justify-center mb-8 max-sm:mb-6" data-aos="zoom-in">
                        <canvas id="riveAnimation" class="max-sm:w-[280px] max-sm:h-[263px]" width="400" height="375"></canvas>
                    </div>

                    <div class="mt-8 max-sm:mt-6" data-aos="fade-up" data-aos-delay="400">
                        @auth
                            <a href="{{ route('forum.index') }}" class="px-8 py-4 max-sm:px-6 max-sm:py-3 max-sm:inline-block max-sm:w-full bg-indigo-600 text-white font-bold rounded-lg hover:bg-indigo-700 transition transform hover:scale-105 shadow-xl shadow-indigo-500/50">
                                Lihat Forum
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="px-8 py-4 max-sm:px-6 max-sm:py-3 max-sm:inline-block max-sm:w-full bg-indigo-600 text-white font-bold rounded-lg hover:bg-indigo-700 transition transform hover:scale-105 shadow-xl shadow-indigo-500/50">
                                Mulai Berkontribusi
                            </a>
                        @endauth
                    </div>
                </section>

                <!-- STATISTIK -->
                <section class="grid grid-cols-3 max-sm:grid-cols-1 gap-6 max-sm:gap-4 mb-16 max-sm:mb-8 text-center">

                    <!-- TOTAL THREADS -->
                    <div class="bg-white/50 p-6 max-sm:p-5 rounded-xl border border-white/20" data-aos="fade-up" data-aos-delay="100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 max-sm:h-8 max-sm:w-8 mx-auto mb-2 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-3.582 8-8 8s-8-3.582-8-8 3.582-8 8-8 8 3.582 8 8z" />
                        </svg>
                        <p class="text-3xl max-sm:text-2xl font-bold text-gray-900">{{ number_format($threads) }}</p>
                        <p class="text-gray-500 max-sm:text-sm">Total Topik</p>
                    </div>

                    <!-- TOTAL POSTS -->
                    <div class="bg-white/50 p-6 max-sm:p-5 rounded-xl border border-white/20" data-aos="fade-up" data-aos-delay="200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 max-sm:h-8 max-sm:w-8 mx-auto mb-2 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <p class="text-3xl max-sm:text-2xl font-bold text-gray-900">{{ number_format($posts) }}</p>
                        <p class="text-gray-500 max-sm:text-sm">Total Postingan</p>
                    </div>

                    <!-- TOTAL USERS -->
                    <div class="bg-white/50 p-6 max-sm:p-5 rounded-xl border border-white/20" data-aos="fade-up" data-aos-delay="300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 max-sm:h-8 max-sm:w-8 mx-auto mb-2 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M12 6a4 4 0 110 8 4 4 0 010-8zM6 20v-2a4 4 0 014-4h0a4 4 0 014 4v2H6z" />
                        </svg>
                        <p class="text-3xl max-sm:text-2xl font-bold text-gray-900">{{ number_format($users) }}</p>
                        <p class="text-gray-500 max-sm:text-sm">Jumlah Anggota</p>
                    </div>

                </section>

            </main>
        </div>

        <footer class="w-full max-w-5xl text-center mt-8 max-sm:mt-6 text-sm max-sm:text-xs">
            <div class="bg-white/40 backdrop-blur-sm rounded-lg px-4 py-3 max-sm:py-2 border border-white/30">
                <p class="text-gray-800 font-medium">&copy; {{ date('Y') }} Mozi Forum. Semua Hak Dilindungi.</p>
                <p class="mt-1 text-gray-700">Powered by ❤️ dari komunitas KYUKA.</p>
            </div>
        </footer>
    </div>

    <!-- AOS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init();</script>

</body>
</html>