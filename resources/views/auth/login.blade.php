<x-guest-layout>
    <div class="relative max-w-md mx-auto">
        <!-- Kontainer untuk animasi karakter anime cewek -->
        <div class="flex justify-center mb-6">
            <div class="relative cursor-pointer" id="character-container">
                <!-- Background circle decorative dengan sparkles -->
                <div class="absolute inset-0 bg-gradient-to-br from-pink-100 via-purple-100 to-blue-100 dark:from-pink-900/20 dark:to-purple-900/20 rounded-full blur-3xl opacity-60 animate-pulse"></div>
                
                <!-- Sparkle effects -->
                <div class="absolute top-5 left-10 w-2 h-2 bg-yellow-300 rounded-full animate-ping"></div>
                <div class="absolute top-20 right-8 w-1.5 h-1.5 bg-pink-300 rounded-full animate-ping" style="animation-delay: 0.3s"></div>
                <div class="absolute bottom-20 left-5 w-1 h-1 bg-blue-300 rounded-full animate-ping" style="animation-delay: 0.6s"></div>
                
                <div id="character-animation" class="w-52 h-52 relative z-10">
                    <svg viewBox="0 0 220 260" xmlns="http://www.w3.org/2000/svg" class="w-full h-full drop-shadow-2xl">
                        <defs>
                            <!-- Gradient untuk rambut -->
                            <linearGradient id="hairGradient" x1="0%" y1="0%" x2="0%" y2="100%">
                                <stop offset="0%" style="stop-color:#6B4423;stop-opacity:1" />
                                <stop offset="100%" style="stop-color:#8B5A3C;stop-opacity:1" />
                            </linearGradient>
                            
                            <!-- Gradient untuk mata -->
                            <radialGradient id="eyeGradient">
                                <stop offset="0%" style="stop-color:#FF69B4;stop-opacity:1" />
                                <stop offset="100%" style="stop-color:#8B008B;stop-opacity:1" />
                            </radialGradient>
                            
                            <!-- Shine effect untuk mata -->
                            <radialGradient id="eyeShine">
                                <stop offset="0%" style="stop-color:#FFFFFF;stop-opacity:0.9" />
                                <stop offset="100%" style="stop-color:#FFFFFF;stop-opacity:0" />
                            </radialGradient>
                        </defs>
                        
                        <!-- Rambut belakang (twin tails) -->
                        <g id="hair-back">
                            <!-- Left twin tail -->
                            <path d="M 70 80 Q 50 85 45 100 Q 40 115 42 130 Q 44 145 48 160 Q 50 170 45 180" 
                                  stroke="url(#hairGradient)" stroke-width="18" fill="none" stroke-linecap="round"/>
                            <path d="M 70 85 Q 55 90 50 105 Q 48 115 50 125" 
                                  stroke="url(#hairGradient)" stroke-width="12" fill="none" stroke-linecap="round" opacity="0.7"/>
                            
                            <!-- Right twin tail -->
                            <path d="M 150 80 Q 170 85 175 100 Q 180 115 178 130 Q 176 145 172 160 Q 170 170 175 180" 
                                  stroke="url(#hairGradient)" stroke-width="18" fill="none" stroke-linecap="round"/>
                            <path d="M 150 85 Q 165 90 170 105 Q 172 115 170 125" 
                                  stroke="url(#hairGradient)" stroke-width="12" fill="none" stroke-linecap="round" opacity="0.7"/>
                        </g>
                        
                        <!-- Kepala -->
                        <ellipse id="head" cx="110" cy="80" rx="38" ry="42" fill="#FFE4D6" stroke="#2C1810" stroke-width="2.5"/>
                        
                        <!-- Leher -->
                        <rect x="102" y="115" width="16" height="15" fill="#FFE4D6" stroke="#2C1810" stroke-width="2"/>
                        
                        <!-- Telinga dengan detail -->
                        <ellipse cx="72" cy="80" rx="5" ry="7" fill="#FFD6C8" stroke="#2C1810" stroke-width="1.5"/>
                        <ellipse cx="74" cy="80" rx="2" ry="3" fill="#FFB6B9" opacity="0.5"/>
                        <ellipse cx="148" cy="80" rx="5" ry="7" fill="#FFD6C8" stroke="#2C1810" stroke-width="1.5"/>
                        <ellipse cx="146" cy="80" rx="2" ry="3" fill="#FFB6B9" opacity="0.5"/>
                        
                        <!-- Rambut depan - poni anime style dengan detail -->
                        <path d="M 72 52 Q 75 45 82 48 Q 86 44 92 48 Q 98 42 105 48 Q 110 43 115 48 Q 122 44 128 48 Q 134 45 138 48 Q 143 45 148 52" 
                              fill="url(#hairGradient)" stroke="#2C1810" stroke-width="2"/>
                        <!-- Layer poni kedua untuk depth -->
                        <path d="M 78 50 Q 85 47 90 50 Q 95 46 100 50 Q 105 46 110 50 Q 115 47 122 50" 
                              fill="url(#hairGradient)" stroke="#2C1810" stroke-width="1.5" opacity="0.6"/>
                        
                        <!-- Rambut samping dengan volume -->
                        <ellipse cx="70" cy="70" rx="10" ry="25" fill="url(#hairGradient)" stroke="#2C1810" stroke-width="2"/>
                        <ellipse cx="150" cy="70" rx="10" ry="25" fill="url(#hairGradient)" stroke="#2C1810" stroke-width="2"/>
                        
                        <!-- Alis ekspresif -->
                        <path id="left-eyebrow" d="M 82 68 Q 88 65 94 67" stroke="#5D4037" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                        <path id="right-eyebrow" d="M 126 67 Q 132 65 138 68" stroke="#5D4037" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                        
                        <!-- Mata Kiri - Anime style dengan detail -->
                        <g id="left-eye-group">
                            <!-- White of eye -->
                            <ellipse id="left-eye-white" cx="90" cy="78" rx="10" ry="13" fill="white" stroke="#2C1810" stroke-width="2"/>
                            
                            <!-- Iris dengan gradient -->
                            <ellipse id="left-iris" cx="90" cy="80" rx="7" ry="9" fill="url(#eyeGradient)"/>
                            
                            <!-- Pupil -->
                            <ellipse id="left-pupil" cx="90" cy="81" rx="4" ry="5" fill="#1A0A0A"/>
                            
                            <!-- Shine effects (highlight khas anime) -->
                            <ellipse cx="87" cy="76" rx="3" ry="4" fill="white" opacity="0.9"/>
                            <circle cx="92" cy="82" r="1.5" fill="white" opacity="0.7"/>
                            
                            <!-- Bulu mata bawah -->
                            <path d="M 80 85 Q 85 87 90 86" stroke="#2C1810" stroke-width="1.5" fill="none" stroke-linecap="round"/>
                            
                            <!-- Bulu mata atas (lebih tebal dan ekspresif) -->
                            <path d="M 78 72 Q 76 68 75 65" stroke="#2C1810" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                            <path d="M 83 70 Q 82 66 82 62" stroke="#2C1810" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                            <path d="M 90 69 Q 91 65 92 61" stroke="#2C1810" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                            <path d="M 97 70 Q 99 66 101 63" stroke="#2C1810" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                        </g>
                        
                        <!-- Mata Kanan - Anime style dengan detail -->
                        <g id="right-eye-group">
                            <!-- White of eye -->
                            <ellipse id="right-eye-white" cx="130" cy="78" rx="10" ry="13" fill="white" stroke="#2C1810" stroke-width="2"/>
                            
                            <!-- Iris dengan gradient -->
                            <ellipse id="right-iris" cx="130" cy="80" rx="7" ry="9" fill="url(#eyeGradient)"/>
                            
                            <!-- Pupil -->
                            <ellipse id="right-pupil" cx="130" cy="81" rx="4" ry="5" fill="#1A0A0A"/>
                            
                            <!-- Shine effects -->
                            <ellipse cx="127" cy="76" rx="3" ry="4" fill="white" opacity="0.9"/>
                            <circle cx="132" cy="82" r="1.5" fill="white" opacity="0.7"/>
                            
                            <!-- Bulu mata bawah -->
                            <path d="M 120 85 Q 125 87 130 86" stroke="#2C1810" stroke-width="1.5" fill="none" stroke-linecap="round"/>
                            
                            <!-- Bulu mata atas -->
                            <path d="M 142 72 Q 144 68 145 65" stroke="#2C1810" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                            <path d="M 137 70 Q 138 66 138 62" stroke="#2C1810" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                            <path d="M 130 69 Q 129 65 128 61" stroke="#2C1810" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                            <path d="M 123 70 Q 121 66 119 63" stroke="#2C1810" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                        </g>
                        
                        <!-- Mata tertutup (shocked/surprised) - gaya anime -->
                        <g id="eyes-shocked" opacity="0">
                            <ellipse cx="90" cy="78" rx="4" ry="15" fill="#2C1810"/>
                            <ellipse cx="130" cy="78" rx="4" ry="15" fill="#2C1810"/>
                        </g>
                        
                        <!-- Hidung anime (simple) -->
                        <path d="M 110 88 L 111 92" stroke="#E8B4B8" stroke-width="1.5" fill="none" stroke-linecap="round"/>
                        
                        <!-- Mulut ekspresif -->
                        <path id="mouth" d="M 97 100 Q 110 108 123 100" stroke="#FF1493" stroke-width="3" fill="none" stroke-linecap="round"/>
                        <!-- Detail bibir bawah -->
                        <path id="mouth-lower" d="M 102 105 Q 110 107 118 105" stroke="#FF1493" stroke-width="1.5" fill="none" stroke-linecap="round" opacity="0.5"/>
                        
                        <!-- Mulut shocked -->
                        <ellipse id="mouth-shocked" cx="110" cy="102" rx="7" ry="10" fill="#FF1493" opacity="0"/>
                        
                        <!-- Pipi blush dengan gradient -->
                        <ellipse id="left-blush" cx="78" cy="90" rx="10" ry="6" fill="#FFB6B9" opacity="0.6"/>
                        <ellipse cx="78" cy="90" rx="6" ry="4" fill="#FF69B4" opacity="0.3"/>
                        <ellipse id="right-blush" cx="142" cy="90" rx="10" ry="6" fill="#FFB6B9" opacity="0.6"/>
                        <ellipse cx="142" cy="90" rx="6" ry="4" fill="#FF69B4" opacity="0.3"/>
                        
                        <!-- Badan - Seifuku (seragam sekolah Jepang) -->
                        <g id="body">
                            <!-- Sailor collar -->
                            <path d="M 85 130 L 110 145 L 135 130 L 135 160 L 85 160 Z" fill="#4169E1" stroke="#2C1810" stroke-width="2"/>
                            
                            <!-- White sailor collar detail -->
                            <path d="M 85 130 L 110 145 L 135 130 L 130 135 L 110 148 L 90 135 Z" fill="white" stroke="#2C1810" stroke-width="1.5"/>
                            
                            <!-- Ribbon/bow di dada -->
                            <ellipse cx="110" cy="148" rx="8" ry="4" fill="#FF1493"/>
                            <path d="M 102 148 L 95 145 L 98 148 L 95 151 Z" fill="#FF1493" stroke="#2C1810" stroke-width="1"/>
                            <path d="M 118 148 L 125 145 L 122 148 L 125 151 Z" fill="#FF1493" stroke="#2C1810" stroke-width="1"/>
                            
                            <!-- Badan bawah -->
                            <rect x="85" y="160" width="50" height="40" fill="white" stroke="#2C1810" stroke-width="2"/>
                            
                            <!-- Rok (skirt) -->
                            <path d="M 80 200 Q 78 210 75 220 L 75 235 Q 75 240 80 240 L 95 240 L 95 250 Q 95 255 90 255 L 80 255 Q 75 255 75 260 L 90 265 Q 95 267 100 265 L 110 263 L 120 265 Q 125 267 130 265 L 145 260 Q 145 255 140 255 L 130 255 Q 125 255 125 250 L 125 240 L 140 240 Q 145 240 145 235 L 145 220 Q 142 210 140 200 Z" 
                                  fill="#FF69B4" stroke="#2C1810" stroke-width="2"/>
                            
                            <!-- Pleats detail pada rok -->
                            <line x1="90" y1="200" x2="88" y2="235" stroke="#2C1810" stroke-width="1" opacity="0.3"/>
                            <line x1="100" y1="200" x2="98" y2="235" stroke="#2C1810" stroke-width="1" opacity="0.3"/>
                            <line x1="110" y1="200" x2="110" y2="235" stroke="#2C1810" stroke-width="1" opacity="0.3"/>
                            <line x1="120" y1="200" x2="122" y2="235" stroke="#2C1810" stroke-width="1" opacity="0.3"/>
                            <line x1="130" y1="200" x2="132" y2="235" stroke="#2C1810" stroke-width="1" opacity="0.3"/>
                        </g>
                        
                        <!-- Tangan Kiri -->
                        <g id="left-arm">
                            <ellipse cx="70" cy="170" rx="7" ry="25" fill="#FFE4D6" stroke="#2C1810" stroke-width="2"/>
                            <circle cx="70" cy="200" r="8" fill="#FFE4D6" stroke="#2C1810" stroke-width="2"/>
                            <!-- Jari-jari -->
                            <ellipse cx="68" cy="208" rx="3" ry="5" fill="#FFE4D6" stroke="#2C1810" stroke-width="1"/>
                        </g>
                        
                        <!-- Tangan Kanan - pointing down -->
                        <g id="right-arm">
                            <ellipse id="right-arm-upper" cx="150" cy="170" rx="7" ry="25" fill="#FFE4D6" stroke="#2C1810" stroke-width="2"/>
                            <circle id="right-hand" cx="150" cy="200" r="8" fill="#FFE4D6" stroke="#2C1810" stroke-width="2"/>
                            <!-- Jari pointing -->
                            <rect id="finger-point" x="148" y="205" width="4" height="15" rx="2" fill="#FFE4D6" stroke="#2C1810" stroke-width="1.5" opacity="0"/>
                        </g>
                        
                        <!-- Hair accessory (ribbon) -->
                        <g id="hair-ribbon-left">
                            <ellipse cx="65" cy="65" rx="8" ry="5" fill="#FF69B4" stroke="#2C1810" stroke-width="1.5"/>
                            <path d="M 57 65 L 48 62 L 52 65 L 48 68 Z" fill="#FF69B4" stroke="#2C1810" stroke-width="1"/>
                            <path d="M 73 65 L 82 62 L 78 65 L 82 68 Z" fill="#FF69B4" stroke="#2C1810" stroke-width="1"/>
                        </g>
                        
                        <g id="hair-ribbon-right">
                            <ellipse cx="155" cy="65" rx="8" ry="5" fill="#FF69B4" stroke="#2C1810" stroke-width="1.5"/>
                            <path d="M 147 65 L 138 62 L 142 65 L 138 68 Z" fill="#FF69B4" stroke="#2C1810" stroke-width="1"/>
                            <path d="M 163 65 L 172 62 L 168 65 L 172 68 Z" fill="#FF69B4" stroke="#2C1810" stroke-width="1"/>
                        </g>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Speech bubble helper text dengan anime style -->
        <div id="helper-text" class="text-center mb-6 transition-all duration-300">
            <div class="inline-block bg-gradient-to-r from-pink-50 to-purple-50 dark:from-gray-800 dark:to-gray-700 px-6 py-3 rounded-2xl shadow-lg border-2 border-pink-300 dark:border-pink-800 relative">
                <div class="absolute -top-2 left-1/2 transform -translate-x-1/2 w-4 h-4 bg-pink-50 dark:bg-gray-800 border-l-2 border-t-2 border-pink-300 dark:border-pink-800 rotate-45"></div>
                <p class="text-sm font-medium text-gray-700 dark:text-gray-300" id="helper-message">
                    <span class="inline-block animate-bounce">✨</span> Konnichiwa! Klik aku untuk kejutan~ <span class="inline-block animate-bounce" style="animation-delay: 0.2s">💕</span>
                </p>
            </div>
        </div>
        
        <h2 class="text-3xl font-bold text-center bg-gradient-to-r from-pink-600 via-purple-600 to-blue-600 bg-clip-text text-transparent mb-8">
            Selamat Datang Kembali!
        </h2>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" id="login-form" class="space-y-6">
            @csrf

            <!-- Email Input dengan Icon -->
            <div class="relative">
                <x-input-label for="email" value="Email" class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2" />
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                        </svg>
                    </div>
                    <x-text-input id="email" 
                        class="block w-full pl-10 pr-4 py-3 rounded-xl border-2 border-gray-200 dark:border-gray-700 focus:border-pink-500 dark:focus:border-pink-500 focus:ring-2 focus:ring-pink-200 dark:focus:ring-pink-800 transition-all duration-300 bg-gray-50 dark:bg-gray-800" 
                        type="email" 
                        name="email" 
                        :value="old('email')" 
                        placeholder="nama@email.com"
                        required 
                        autofocus 
                        autocomplete="username" />
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password Input dengan Icon -->
            <div class="relative">
                <x-input-label for="password" value="Password" class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2" />
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <x-text-input id="password" 
                        class="block w-full pl-10 pr-4 py-3 rounded-xl border-2 border-gray-200 dark:border-gray-700 focus:border-pink-500 dark:focus:border-pink-500 focus:ring-2 focus:ring-pink-200 dark:focus:ring-pink-800 transition-all duration-300 bg-gray-50 dark:bg-gray-800"
                        type="password"
                        name="password"
                        placeholder="••••••••"
                        required 
                        autocomplete="current-password" />
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me & Forgot Password -->
            <div class="flex items-center justify-between">
                <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                    <input id="remember_me" type="checkbox" class="rounded border-gray-300 dark:border-gray-700 text-pink-600 shadow-sm focus:ring-pink-500 dark:focus:ring-pink-600 dark:focus:ring-offset-gray-800 transition-all duration-300 cursor-pointer" name="remember">
                    <span class="ms-2 text-sm text-gray-600 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-gray-100 transition-colors">Ingat saya</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-sm text-pink-600 hover:text-pink-800 dark:text-pink-400 dark:hover:text-pink-200 font-medium transition-colors duration-300" href="{{ route('password.request') }}">
                        Lupa password?
                    </a>
                @endif
            </div>

            <!-- Login Button -->
            <div>
                <x-primary-button class="w-full justify-center py-3 text-base font-semibold rounded-xl bg-gradient-to-r from-pink-600 via-purple-600 to-blue-600 hover:from-pink-700 hover:via-purple-700 hover:to-blue-700 transform hover:scale-105 active:scale-95 transition-all duration-300 shadow-lg hover:shadow-xl">
                    <span>Masuk Sekarang</span>
                    <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </x-primary-button>
            </div>

            <!-- Divider -->
            <div class="relative">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-300 dark:border-gray-700"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-4 bg-white dark:bg-gray-900 text-gray-500 dark:text-gray-400">atau</span>
                </div>
            </div>

            <!-- Register Link -->
            <div class="text-center">
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-semibold text-pink-600 hover:text-pink-800 dark:text-pink-400 dark:hover:text-pink-200 transition-colors duration-300 inline-flex items-center">
                        Daftar di sini
                        <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </p>
            </div>
        </form>
    </div>

    <style>
        /* Animasi floating untuk karakter */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }

        /* Animasi wave untuk tangan */
        @keyframes wave {
            0%, 100% { transform: rotate(0deg); transform-origin: center; }
            25% { transform: rotate(-20deg); transform-origin: center; }
            75% { transform: rotate(20deg); transform-origin: center; }
        }

        /* Animasi blink untuk mata */
        @keyframes blink {
            0%, 90%, 100% { transform: scaleY(1); }
            93%, 96% { transform: scaleY(0.1); }
        }

        /* Animasi shake (kaget) */
        @keyframes shake {
            0%, 100% { transform: translateX(0) rotate(0deg); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-8px) rotate(-3deg); }
            20%, 40%, 60%, 80% { transform: translateX(8px) rotate(3deg); }
        }

        /* Animasi jump dengan rotation */
        @keyframes jump {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            30% { transform: translateY(-40px) rotate(-5deg); }
            50% { transform: translateY(-50px) rotate(0deg); }
            70% { transform: translateY(-40px) rotate(5deg); }
        }

        /* Animasi point down */
        @keyframes pointDown {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(15px) rotate(8deg); }
        }

        /* Animasi sparkle */
        @keyframes sparkle {
            0%, 100% { opacity: 0; transform: scale(0); }
            50% { opacity: 1; transform: scale(1); }
        }

        /* Animasi ribbon bounce */
        @keyframes ribbonBounce {
            0%, 100% { transform: scale(1) rotate(0deg); }
            50% { transform: scale(1.1) rotate(-5deg); }
        }

        #character-animation {
            animation: float 3s ease-in-out infinite;
        }

        #left-arm {
            animation: wave 2.5s ease-in-out infinite;
        }

        #left-eye-group, #right-eye-group {
            animation: blink 6s ease-in-out infinite;
            transform-origin: center;
        }

        #hair-ribbon-left, #hair-ribbon-right {
            animation: ribbonBounce 2s ease-in-out infinite;
            transform-origin: center;
        }

        /* Smooth transitions */
        * {
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const leftPupil = document.getElementById('left-pupil');
            const rightPupil = document.getElementById('right-pupil');
            const leftIris = document.getElementById('left-iris');
            const rightIris = document.getElementById('right-iris');
            const leftEyeGroup = document.getElementById('left-eye-group');
            const rightEyeGroup = document.getElementById('right-eye-group');
            const eyesShocked = document.getElementById('eyes-shocked');
            const mouth = document.getElementById('mouth');
            const mouthLower = document.getElementById('mouth-lower');
            const mouthShocked = document.getElementById('mouth-shocked');
            const characterAnimation = document.getElementById('character-animation');
            const characterContainer = document.getElementById('character-container');
            const helperMessage = document.getElementById('helper-message');
            const leftBlush = document.getElementById('left-blush');
            const rightBlush = document.getElementById('right-blush');
            const rightArm = document.getElementById('right-arm');
            const fingerPoint = document.getElementById('finger-point');
            const leftEyebrow = document.getElementById('left-eyebrow');
            const rightEyebrow = document.getElementById('right-eyebrow');

            let isPasswordFocused = false;
            let isShocked = false;

            // Helper messages dengan emoji anime
            const messages = {
                default: '✨ Konnichiwa! Klik aku untuk kejutan~ 💕',
                hover: 'Kyaa~! Jangan godain aku! (๑˃̵ᴗ˂̵)و 💗',
                click: 'Waaa! Kaget aku! (≧▽≦) Form login ada di bawah ya! ⬇️✨',
                email: 'Ayo masukkan email-mu dengan benar! (◕‿◕✿) 📧',
                password: 'Pssst... aku tutup mata dulu ya! 🙈💕',
                success: 'Yosh! Siap masuk! Ganbatte ne! (ﾉ◕ヮ◕)ﾉ*:･ﾟ✧'
            };

            // Update helper text dengan animasi
            function updateHelper(type) {
                const helperDiv = document.getElementById('helper-text');
                helperDiv.style.transform = 'scale(0.9)';
                setTimeout(() => {
                    helperMessage.innerHTML = messages[type];
                    helperDiv.style.transform = 'scale(1)';
                }, 150);
            }

            // Tracking mouse untuk mata mengikuti cursor (anime style)
            document.addEventListener('mousemove', (e) => {
                if (!isPasswordFocused && !isShocked) {
                    const rect = characterAnimation.getBoundingClientRect();
                    const x = e.clientX - rect.left - rect.width / 2;
                    const y = e.clientY - rect.top - rect.height / 2;
                    
                    const maxMove = 5;
                    const moveX = Math.max(-maxMove, Math.min(maxMove, x / 25));
                    const moveY = Math.max(-maxMove, Math.min(maxMove, y / 25));
                    
                    // Left eye
                    leftPupil.setAttribute('cx', 90 + moveX);
                    leftPupil.setAttribute('cy', 81 + moveY);
                    leftIris.setAttribute('cx', 90 + moveX);
                    leftIris.setAttribute('cy', 80 + moveY);
                    
                    // Right eye
                    rightPupil.setAttribute('cx', 130 + moveX);
                    rightPupil.setAttribute('cy', 81 + moveY);
                    rightIris.setAttribute('cx', 130 + moveX);
                    rightIris.setAttribute('cy', 80 + moveY);
                }
            });

            // Hover pada karakter - malu-malu (anime reaction)
            characterContainer.addEventListener('mouseenter', () => {
                if (!isShocked) {
                    updateHelper('hover');
                    leftBlush.style.opacity = '0.9';
                    rightBlush.style.opacity = '0.9';
                    leftBlush.setAttribute('rx', '12');
                    rightBlush.setAttribute('rx', '12');
                    
                    // Mulut jadi wavy (malu)
                    mouth.setAttribute('d', 'M 97 102 Q 110 98 123 102');
                    
                    // Alis naik (surprised/shy)
                    leftEyebrow.setAttribute('d', 'M 82 66 Q 88 63 94 65');
                    rightEyebrow.setAttribute('d', 'M 126 65 Q 132 63 138 66');
                }
            });

            characterContainer.addEventListener('mouseleave', () => {
                if (!isShocked) {
                    updateHelper('default');
                    leftBlush.style.opacity = '0.6';
                    rightBlush.style.opacity = '0.6';
                    leftBlush.setAttribute('rx', '10');
                    rightBlush.setAttribute('rx', '10');
                    mouth.setAttribute('d', 'M 97 100 Q 110 108 123 100');
                    leftEyebrow.setAttribute('d', 'M 82 68 Q 88 65 94 67');
                    rightEyebrow.setAttribute('d', 'M 126 67 Q 132 65 138 68');
                }
            });

            // Click pada karakter - kaget & pointing (anime shock reaction)
            characterContainer.addEventListener('click', () => {
                isShocked = true;
                updateHelper('click');
                
                // Animasi kaget dengan jump dan shake
                characterAnimation.style.animation = 'shake 0.5s, jump 1s';
                
                // Mata kaget (anime shock eyes)
                leftEyeGroup.style.opacity = '0';
                rightEyeGroup.style.opacity = '0';
                eyesShocked.style.opacity = '1';
                
                // Mulut kaget (O shape)
                mouth.style.opacity = '0';
                mouthLower.style.opacity = '0';
                mouthShocked.style.opacity = '1';
                
                // Pipi merah banget
                leftBlush.style.opacity = '1';
                rightBlush.style.opacity = '1';
                leftBlush.setAttribute('rx', '14');
                rightBlush.setAttribute('rx', '14');
                
                // Alis naik tinggi (shocked)
                leftEyebrow.setAttribute('d', 'M 82 64 Q 88 60 94 63');
                rightEyebrow.setAttribute('d', 'M 126 63 Q 132 60 138 64');
                
                // Tangan pointing ke bawah
                setTimeout(() => {
                    rightArm.style.animation = 'pointDown 1.2s ease-in-out infinite';
                    fingerPoint.style.opacity = '1';
                }, 600);
                
                // Kembali normal setelah 5 detik
                setTimeout(() => {
                    isShocked = false;
                    characterAnimation.style.animation = 'float 3s ease-in-out infinite';
                    leftEyeGroup.style.opacity = '1';
                    rightEyeGroup.style.opacity = '1';
                    eyesShocked.style.opacity = '0';
                    mouth.style.opacity = '1';
                    mouthLower.style.opacity = '0.5';
                    mouthShocked.style.opacity = '0';
                    leftBlush.style.opacity = '0.6';
                    rightBlush.style.opacity = '0.6';
                    leftBlush.setAttribute('rx', '10');
                    rightBlush.setAttribute('rx', '10');
                    rightArm.style.animation = '';
                    fingerPoint.style.opacity = '0';
                    leftEyebrow.setAttribute('d', 'M 82 68 Q 88 65 94 67');
                    rightEyebrow.setAttribute('d', 'M 126 67 Q 132 65 138 68');
                    updateHelper('default');
                }, 5000);
            });

            // Email focus - karakter excited
            emailInput.addEventListener('focus', () => {
                updateHelper('email');
                // Senyum lebar
                mouth.setAttribute('d', 'M 95 98 Q 110 110 125 98');
                mouthLower.setAttribute('d', 'M 100 106 Q 110 109 120 106');
                characterAnimation.style.animation = 'float 1.5s ease-in-out infinite';
                
                // Alis happy
                leftEyebrow.setAttribute('d', 'M 82 69 Q 88 67 94 69');
                rightEyebrow.setAttribute('d', 'M 126 69 Q 132 67 138 69');
            });

            emailInput.addEventListener('blur', () => {
                if (!passwordInput.value && !isShocked) {
                    updateHelper('default');
                }
                mouth.setAttribute('d', 'M 97 100 Q 110 108 123 100');
                mouthLower.setAttribute('d', 'M 102 105 Q 110 107 118 105');
                characterAnimation.style.animation = 'float 3s ease-in-out infinite';
                leftEyebrow.setAttribute('d', 'M 82 68 Q 88 65 94 67');
                rightEyebrow.setAttribute('d', 'M 126 67 Q 132 65 138 68');
            });

            // Password focus - tutup mata (anime embarrassed)
            passwordInput.addEventListener('focus', () => {
                updateHelper('password');
                isPasswordFocused = true;
                
                // Mata merem (closed eyes anime style)
                leftEyeGroup.style.transform = 'scaleY(0.05)';
                rightEyeGroup.style.transform = 'scaleY(0.05)';
                
                // Mulut jadi garis (embarrassed)
                mouth.setAttribute('d', 'M 100 102 L 120 102');
                mouthLower.style.opacity = '0';
                
                // Pipi merah
                leftBlush.style.opacity = '0.8';
                rightBlush.style.opacity = '0.8';
                
                // Alis turun (shy)
                leftEyebrow.setAttribute('d', 'M 82 70 Q 88 69 94 70');
                rightEyebrow.setAttribute('d', 'M 126 70 Q 132 69 138 70');
            });

            passwordInput.addEventListener('blur', () => {
                isPasswordFocused = false;
                leftEyeGroup.style.transform = 'scaleY(1)';
                rightEyeGroup.style.transform = 'scaleY(1)';
                mouth.setAttribute('d', 'M 97 100 Q 110 108 123 100');
                mouthLower.style.opacity = '0.5';
                leftBlush.style.opacity = '0.6';
                rightBlush.style.opacity = '0.6';
                leftEyebrow.setAttribute('d', 'M 82 68 Q 88 65 94 67');
                rightEyebrow.setAttribute('d', 'M 126 67 Q 132 65 138 68');
            });

            // Form submit - happy reaction
            const form = document.getElementById('login-form');
            form.addEventListener('submit', (e) => {
                updateHelper('success');
                // Senyum sangat lebar (determined)
                mouth.setAttribute('d', 'M 92 95 Q 110 112 128 95');
                mouthLower.setAttribute('d', 'M 98 108 Q 110 112 122 108');
                leftBlush.style.opacity = '0.9';
                rightBlush.style.opacity = '0.9';
                
                // Alis determined
                leftEyebrow.setAttribute('d', 'M 82 66 Q 88 64 94 66');
                rightEyebrow.setAttribute('d', 'M 126 66 Q 132 64 138 66');
            });

            // Smooth transitions untuk semua elemen
            [leftEyeGroup, rightEyeGroup, eyesShocked, mouth, mouthLower, mouthShocked, 
             leftBlush, rightBlush, fingerPoint, leftEyebrow, rightEyebrow].forEach(el => {
                el.style.transition = 'all 0.3s ease';
            });
        });
    </script>
</x-guest-layout>