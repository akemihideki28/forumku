<x-guest-layout>
    <!-- Main Container - Form di Kiri, Space untuk Rive di Kanan -->
    <div class="w-full max-w-6xl flex items-center justify-start">
        
        <!-- Left Side - Register Form (Glass Card) -->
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
                <h2 id="register-title" class="text-2xl lg:text-3xl font-bold text-white mb-2">
                    Buat Akun Baru
                </h2>
                <p class="text-gray-400 text-sm">
                    Bergabunglah dengan komunitas kami ✨
                </p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-white/90 mb-2">Nama Lengkap</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </span>
                        <input id="name"
                            class="block w-full pl-10 pr-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            autocomplete="name"
                            placeholder="Masukkan nama lengkap" />
                    </div>
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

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
                            autocomplete="new-password"
                            placeholder="••••••••" />
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-white/90 mb-2">Konfirmasi Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </span>
                        <input id="password_confirmation"
                            class="block w-full pl-10 pr-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all"
                            type="password"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            placeholder="••••••••" />
                    </div>
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <!-- Secret Role Input (Hidden) -->
                <input type="hidden" name="secret_role" id="secret_role" value="">

                <!-- Button -->
                <div class="pt-2">
                    <button type="submit" class="w-full flex items-center justify-center py-3 px-4 rounded-xl bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white font-semibold transition-all duration-300 transform hover:scale-[1.02] shadow-lg hover:shadow-pink-500/25">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                        Daftar Sekarang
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

                <!-- Login Link -->
                <p class="text-center text-sm text-gray-300">
                    Sudah punya akun?
                    <a href="{{ route('login') }}"
                        class="font-semibold text-pink-400 hover:text-pink-300 transition-colors">
                        Masuk di sini
                    </a>
                </p>
            </form>
        </div>
        
        <!-- Right Side - Kosong untuk menampilkan Rive Background -->
        
    </div>

    <!-- Secret Role Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let clickCount = 0;
            const titleElement = document.getElementById('register-title');
            const roleOptions = ['owner', 'vip', 'member'];
            
            if (titleElement) {
                titleElement.style.cursor = 'default';
                
                titleElement.addEventListener('click', function() {
                    clickCount++;
                    
                    if (clickCount === 5) {
                        const selectedRole = prompt('🔐 Mode Rahasia Aktif!\n\nPilih role:\n1. owner\n2. vip\n3. member\n\nKetik salah satu:');
                        
                        if (selectedRole && roleOptions.includes(selectedRole.toLowerCase())) {
                            document.getElementById('secret_role').value = selectedRole.toLowerCase();
                            
                            titleElement.classList.add('animate-pulse');
                            titleElement.innerHTML = `Daftar <span class="text-pink-400">${selectedRole.toUpperCase()}</span>`;
                            
                            alert(`✅ Role "${selectedRole}" telah diatur!`);
                        } else if (selectedRole) {
                            alert('❌ Role tidak valid! Gunakan: owner, vip, atau member');
                        }
                        
                        clickCount = 0;
                    }
                    
                    setTimeout(() => {
                        if (clickCount > 0 && clickCount < 5) {
                            clickCount = 0;
                        }
                    }, 2000);
                });
            }
        });
    </script>
</x-guest-layout>