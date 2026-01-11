<x-guest-layout>
    <!-- Main Container - Form di Kiri, Space untuk Rive di Kanan -->
    <div class="w-full max-w-6xl flex items-center justify-start">
        
        <!-- Left Side - Login Form (Glass Card) -->
        <div class="w-full max-w-md backdrop-blur-md bg-black/30 rounded-3xl shadow-2xl border border-white/10 p-8 lg:p-10">
            
            <!-- Back Button -->
            <a href="/" class="inline-flex items-center text-gray-400 hover:text-pink-400 transition-colors duration-300 mb-6 text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 me-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                </svg>
                Kembali ke Beranda
            </a>

            <!-- Logo -->
            <div class="flex items-center gap-3 mb-6">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-pink-500 to-purple-600 flex items-center justify-center shadow-lg shadow-pink-500/25">
                    <img src="{{ asset('images/Gambar Logo forum baru.png') }}" alt="Logo" class="w-6 h-6">
                </div>
                <span class="text-2xl font-bold text-white">KYUKA</span>
            </div>

            <!-- Welcome Text -->
            <div class="mb-8">
                <h2 class="text-2xl lg:text-3xl font-bold text-white mb-2">
                    Selamat Datang Kembali
                </h2>
                <p class="text-gray-400 text-sm">
                    Masuk ke akun Anda untuk melanjutkan
                </p>
            </div>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-white/90 mb-2">Email</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                            </svg>
                        </span>
                        <input id="email"
                            class="block w-full pl-10 pr-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="nama@email.com" />
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-white/90 mb-2">Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </span>
                        <input id="password"
                            class="block w-full pl-10 pr-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="••••••••" />
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Remember & Forgot -->
                <div class="flex items-center justify-between">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox"
                            class="w-4 h-4 rounded bg-white/10 border-white/30 text-pink-600 shadow-sm focus:ring-pink-500"
                            name="remember">
                        <span class="ml-2 text-sm text-gray-300">Ingat saya</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-sm text-pink-400 hover:text-pink-300 font-medium transition-colors"
                            href="{{ route('password.request') }}">
                            Lupa password?
                        </a>
                    @endif
                </div>

                <!-- Button -->
                <div class="pt-2">
                    <button type="submit" class="w-full flex items-center justify-center py-3 px-4 rounded-xl bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white font-semibold transition-all duration-300 transform hover:scale-[1.02] shadow-lg hover:shadow-pink-500/25">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                        Masuk
                    </button>
                </div>

                <!-- Divider -->
                <div class="relative my-6">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-white/20"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-4 bg-black/30 rounded text-gray-400">atau</span>
                    </div>
                </div>

                <!-- Register -->
                <p class="text-center text-sm text-gray-300">
                    Belum punya akun?
                    <a href="{{ route('register') }}"
                        class="font-semibold text-pink-400 hover:text-pink-300 transition-colors">
                        Daftar di sini
                    </a>
                </p>
            </form>
        </div>
        
        <!-- Right Side - Kosong untuk menampilkan Rive Background -->
        <!-- Rive anime-girl akan terlihat di sebelah kanan form -->
        
    </div>
</x-guest-layout>