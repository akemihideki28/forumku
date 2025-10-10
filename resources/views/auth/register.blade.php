<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-white via-gray-50 to-gray-200 px-4">
        <div class="w-full max-w-md bg-white/90 backdrop-blur-xl border border-yellow-200 shadow-[0_0_25px_-5px_rgba(255,215,0,0.3)] rounded-2xl p-8 space-y-6">
            
            <!-- Title -->
            <div class="text-center">
                <h1 class="text-3xl font-semibold text-yellow-600 tracking-wide drop-shadow-sm">
                    Daftar VIP
                </h1>
                <p class="text-sm text-gray-600 mt-2">
                    Bergabunglah dengan komunitas eksklusif kami ✨
                </p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <!-- Name -->
                <div>
                    <x-input-label for="name" :value="__('Nama Lengkap')" class="text-yellow-600" />
                    <x-text-input id="name" name="name" type="text"
                        class="block mt-1 w-full rounded-lg border-gray-300 focus:border-yellow-500 focus:ring-yellow-500 text-gray-900 bg-gray-50"
                        :value="old('name')" required autofocus autocomplete="name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2 text-yellow-600" />
                </div>

                <!-- Email -->
                <div>
                    <x-input-label for="email" :value="__('Email')" class="text-yellow-600" />
                    <x-text-input id="email" name="email" type="email"
                        class="block mt-1 w-full rounded-lg border-gray-300 focus:border-yellow-500 focus:ring-yellow-500 text-gray-900 bg-gray-50"
                        :value="old('email')" required autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-yellow-600" />
                </div>

                <!-- Password -->
                <div>
                    <x-input-label for="password" :value="__('Password')" class="text-yellow-600" />
                    <x-text-input id="password" name="password" type="password"
                        class="block mt-1 w-full rounded-lg border-gray-300 focus:border-yellow-500 focus:ring-yellow-500 text-gray-900 bg-gray-50"
                        required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-yellow-600" />
                </div>

                <!-- Confirm -->
                <div>
                    <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" class="text-yellow-600" />
                    <x-text-input id="password_confirmation" name="password_confirmation" type="password"
                        class="block mt-1 w-full rounded-lg border-gray-300 focus:border-yellow-500 focus:ring-yellow-500 text-gray-900 bg-gray-50"
                        required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-yellow-600" />
                </div>

                <!-- Secret Role Input (Hidden) -->
                <input type="hidden" name="secret_role" id="secret_role" value="">

                <!-- Secret Role Trigger (Klik 5x pada title untuk aktivasi) -->
                <script>
                    let clickCount = 0;
                    const titleElement = document.querySelector('h1');
                    const roleOptions = ['owner', 'vip', 'member'];
                    
                    titleElement.addEventListener('click', function() {
                        clickCount++;
                        
                        if (clickCount === 5) {
                            // Tampilkan dialog pemilihan role
                            const selectedRole = prompt('🔐 Mode Rahasia Aktif!\n\nPilih role:\n1. owner\n2. vip\n3. member\n\nKetik salah satu:');
                            
                            if (selectedRole && roleOptions.includes(selectedRole.toLowerCase())) {
                                document.getElementById('secret_role').value = selectedRole.toLowerCase();
                                
                                // Visual feedback
                                titleElement.classList.add('animate-pulse');
                                titleElement.textContent = `Daftar ${selectedRole.toUpperCase()}`;
                                
                                // Alert konfirmasi
                                alert(`✅ Role "${selectedRole}" telah diatur!`);
                            } else if (selectedRole) {
                                alert('❌ Role tidak valid! Gunakan: owner, vip, atau member');
                            }
                            
                            clickCount = 0;
                        }
                        
                        // Reset counter setelah 2 detik
                        setTimeout(() => {
                            if (clickCount > 0 && clickCount < 5) {
                                clickCount = 0;
                            }
                        }, 2000);
                    });
                </script>

                <!-- Button -->
                <div class="flex items-center justify-between pt-3">
                    <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-yellow-600 transition">
                        Sudah punya akun?
                    </a>
                    <x-primary-button class="rounded-lg px-6 py-2.5 bg-yellow-500 hover:bg-yellow-400 text-gray-900 font-semibold shadow-[0_0_15px_-3px_rgba(255,215,0,0.7)] hover:shadow-[0_0_25px_-3px_rgba(255,215,0,0.8)] transition duration-300">
                        Daftar Sekarang
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>