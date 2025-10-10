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

    <style>
        /* Gradien latar belakang yang bergerak perlahan */
        body {
            background: linear-gradient(-45deg, #a855f7, #6366f1, #22d3ee, #34d399);
            background-size: 400% 400%;
            animation: gradient 15s ease infinite;
        }
        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
    </style>
</head>
<body class="font-sans antialiased text-gray-800">
    <div class="relative min-h-screen flex flex-col items-center p-4 sm:p-6 lg:p-8 overflow-x-hidden">
        
        <div class="relative w-full max-w-5xl bg-white/70 dark:bg-gray-800/70 backdrop-blur-xl shadow-2xl rounded-2xl p-6 sm:p-8 lg:p-10 border border-white/30" data-aos="fade-in" data-aos-duration="1000">

            <header class="flex justify-between items-center mb-10">
                <a href="/" class="text-2xl font-extrabold bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 bg-clip-text text-transparent">KYUKA</a>
                <nav class="flex items-center gap-4 text-sm">
                    @auth
                        {{-- Redirect berdasarkan role --}}
                        @if(in_array(auth()->user()->role, ['owner', 'vip']))
                            <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition duration-300">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('forum.index') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition duration-300">
                                Forum
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="font-semibold text-gray-600 hover:text-indigo-600 dark:text-gray-300 dark:hover:text-white transition duration-300">
                            Masuk
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="hidden sm:inline-block px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition duration-300 shadow-lg shadow-indigo-500/30">
                                Daftar
                            </a>
                        @endif
                    @endauth
                </nav>
            </header>

            <main>
                <section class="text-center mb-12">
                    <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 dark:text-white leading-tight" data-aos="fade-up">
                        Bergabunglah dalam Percakapan
                    </h1>
                    <p class="mt-4 max-w-2xl mx-auto text-lg text-gray-600 dark:text-gray-300" data-aos="fade-up" data-aos-delay="200">
                        Jelajahi topik, bagikan pengetahuan, dan bangun koneksi dalam komunitas kami yang terus berkembang.
                    </p>
                    <div class="mt-8" data-aos="fade-up" data-aos-delay="400">
                        @auth
                            {{-- Jika sudah login, langsung ke forum --}}
                            <a href="{{ route('forum.index') }}" class="px-8 py-4 bg-indigo-600 text-white font-bold rounded-lg hover:bg-indigo-700 transition duration-300 transform hover:scale-105 shadow-xl shadow-indigo-500/50">
                                Lihat Forum
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="px-8 py-4 bg-indigo-600 text-white font-bold rounded-lg hover:bg-indigo-700 transition duration-300 transform hover:scale-105 shadow-xl shadow-indigo-500/50">
                                Mulai Berkontribusi
                            </a>
                        @endauth
                    </div>
                </section>

                <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-16 text-center">
                    <div class="bg-white/50 dark:bg-gray-700/50 p-6 rounded-xl border border-white/20" data-aos="fade-up" data-aos-delay="100">
                        <div class="flex justify-center items-center mx-auto bg-indigo-100 dark:bg-indigo-900/50 rounded-full w-16 h-16 mb-4">
                             <svg class="w-8 h-8 text-indigo-600 dark:text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                        </div>
                        <p class="text-3xl font-bold text-gray-900 dark:text-white">1,245</p>
                        <p class="text-gray-500 dark:text-gray-400">Total Topik</p>
                    </div>
                    <div class="bg-white/50 dark:bg-gray-700/50 p-6 rounded-xl border border-white/20" data-aos="fade-up" data-aos-delay="200">
                         <div class="flex justify-center items-center mx-auto bg-green-100 dark:bg-green-900/50 rounded-full w-16 h-16 mb-4">
                             <svg class="w-8 h-8 text-green-600 dark:text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a2 2 0 01-2-2V7a2 2 0 012-2h2.586a1 1 0 01.707.293l2.414 2.414a1 1 0 00.707.293H17z"></path></svg>
                        </div>
                        <p class="text-3xl font-bold text-gray-900 dark:text-white">15,832</p>
                        <p class="text-gray-500 dark:text-gray-400">Total Postingan</p>
                    </div>
                    <div class="bg-white/50 dark:bg-gray-700/50 p-6 rounded-xl border border-white/20" data-aos="fade-up" data-aos-delay="300">
                         <div class="flex justify-center items-center mx-auto bg-pink-100 dark:bg-pink-900/50 rounded-full w-16 h-16 mb-4">
                             <svg class="w-8 h-8 text-pink-600 dark:text-pink-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <p class="text-3xl font-bold text-gray-900 dark:text-white">8,910</p>
                        <p class="text-gray-500 dark:text-gray-400">Jumlah Anggota</p>
                    </div>
                </section>
                
                <section class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                    <div class="lg:col-span-1" data-aos="fade-right" data-aos-delay="200">
                        <h3 class="text-2xl font-bold mb-6 text-gray-900 dark:text-white">Kategori Forum</h3>
                        <div class="space-y-3">
                            <a href="#" class="flex items-center gap-4 bg-white/50 dark:bg-gray-700/50 p-3 rounded-lg hover:bg-white/80 dark:hover:bg-gray-700 transition duration-300 border border-white/20">
                                <span class="bg-gray-200 dark:bg-gray-600 p-2 rounded-md">🖥️</span>
                                <span class="font-semibold">Diskusi Umum</span>
                            </a>
                            <a href="#" class="flex items-center gap-4 bg-white/50 dark:bg-gray-700/50 p-3 rounded-lg hover:bg-white/80 dark:hover:bg-gray-700 transition duration-300 border border-white/20">
                                <span class="bg-gray-200 dark:bg-gray-600 p-2 rounded-md">💡</span>
                                <span class="font-semibold">Tips & Trik Laravel</span>
                            </a>
                            <a href="#" class="flex items-center gap-4 bg-white/50 dark:bg-gray-700/50 p-3 rounded-lg hover:bg-white/80 dark:hover:bg-gray-700 transition duration-300 border border-white/20">
                                <span class="bg-gray-200 dark:bg-gray-600 p-2 rounded-md">🎨</span>
                                <span class="font-semibold">Pamer Karya</span>
                            </a>
                             <a href="#" class="flex items-center gap-4 bg-white/50 dark:bg-gray-700/50 p-3 rounded-lg hover:bg-white/80 dark:hover:bg-gray-700 transition duration-300 border border-white/20">
                                <span class="bg-gray-200 dark:bg-gray-600 p-2 rounded-md">❓</span>
                                <span class="font-semibold">Bantuan & Tanya Jawab</span>
                            </a>
                        </div>
                    </div>
                    
                    <div class="lg:col-span-2" data-aos="fade-left" data-aos-delay="400">
                        <h3 class="text-2xl font-bold mb-6 text-gray-900 dark:text-white">Diskusi Terkini</h3>
                        <div class="space-y-4">
                            <a href="#" class="block bg-white/50 dark:bg-gray-700/50 p-4 rounded-lg hover:bg-white/80 dark:hover:bg-gray-700 transition duration-300 border border-white/20">
                                <div class="flex justify-between items-center">
                                    <p class="font-semibold text-gray-800 dark:text-white">Bagaimana cara memulai belajar Laravel 12 untuk pemula?</p>
                                    <span class="text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">2 menit lalu</span>
                                </div>
                                <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">oleh <span class="font-medium text-indigo-600 dark:text-indigo-400">Budi</span></p>
                            </a>
                            <a href="#" class="block bg-white/50 dark:bg-gray-700/50 p-4 rounded-lg hover:bg-white/80 dark:hover:bg-gray-700 transition duration-300 border border-white/20">
                                <div class="flex justify-between items-center">
                                    <p class="font-semibold text-gray-800 dark:text-white">Showcase: Proyek pertama saya dengan Livewire.</p>
                                    <span class="text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">15 menit lalu</span>
                                </div>
                                <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">oleh <span class="font-medium text-indigo-600 dark:text-indigo-400">Sari</span></p>
                            </a>
                            <a href="#" class="block bg-white/50 dark:bg-gray-700/50 p-4 rounded-lg hover:bg-white/80 dark:hover:bg-gray-700 transition duration-300 border border-white/20">
                                <div class="flex justify-between items-center">
                                    <p class="font-semibold text-gray-800 dark:text-white">Ada yang punya rekomendasi hosting murah untuk Laravel?</p>
                                    <span class="text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">1 jam lalu</span>
                                </div>
                                <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">oleh <span class="font-medium text-indigo-600 dark:text-indigo-400">Joko</span></p>
                            </a>
                        </div>
                    </div>
                </section>
            </main>
        </div>

        <footer class="w-full max-w-5xl text-center mt-8 text-white/70 text-sm">
            <p>&copy; {{ date('Y') }} Mozi Forum. Semua Hak Dilindungi.</p>
            <p class="mt-1">Powered by ❤️ dari komunitas KYUKA.</p>
        </footer>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
      // Inisialisasi AOS
      AOS.init();
    </script>
</body>
</html>