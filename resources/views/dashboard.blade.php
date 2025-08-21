<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    Dashboard
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Selamat datang kembali, {{ Auth::user()->name }}!
                </p>
            </div>
            <div>
                <a href="#" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150 shadow-lg shadow-indigo-500/50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                    </svg>
                    Buat Thread Baru
                </a>
            </div>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 p-4 sm:p-6 lg:p-8">

        <div class="lg:col-span-2 space-y-8">
            
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 dark:border-gray-700">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4 flex items-center">
                        <span class="text-red-500 mr-2">🔥</span> Thread Paling Populer
                    </h3>
                    <div class="space-y-4">
                        <a href="#" class="block p-4 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                            <p class="font-bold text-gray-900 dark:text-gray-100">Solusi "Target class [Controller] does not exist" di Laravel 11</p>
                            <div class="flex items-center justify-between mt-2 text-sm text-gray-500 dark:text-gray-400">
                                <span>oleh <strong class="text-indigo-500">MasterSuhu</strong> di <strong class="text-green-500">Bantuan</strong></span>
                                <div class="flex items-center gap-4">
                                    <span>👁️ 12.3k</span>
                                    <span>💬 256</span>
                                </div>
                            </div>
                        </a>
                        <a href="#" class="block p-4 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                            <p class="font-bold text-gray-900 dark:text-gray-100">Pameran Proyek: Sistem Kasir Toko dengan Livewire & Tailwind</p>
                             <div class="flex items-center justify-between mt-2 text-sm text-gray-500 dark:text-gray-400">
                                <span>oleh <strong class="text-indigo-500">SariDev</strong> di <strong class="text-green-500">Pamer Karya</strong></span>
                                <div class="flex items-center gap-4">
                                    <span>👁️ 8.1k</span>
                                    <span>💬 102</span>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 dark:border-gray-700">
                <div class="p-6">
                     <h3 class="text-lg font-semibold mb-4 flex items-center">
                        <span class="text-blue-500 mr-2">🔔</span> Notifikasi & Aktivitas Terbaru
                    </h3>
                     <div class="space-y-5">
                        <div class="flex items-center">
                            <img src="https://i.pravatar.cc/40?img=5" alt="Avatar" class="w-10 h-10 rounded-full mr-4">
                            <div class="flex-grow">
                                <p class="text-sm">
                                    <strong class="font-semibold text-gray-900 dark:text-white">Budi</strong> menyukai komentar Anda pada thread <strong class="text-indigo-500">"Setup Awal Vite."</strong>
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">5 menit yang lalu</p>
                            </div>
                        </div>
                         <div class="flex items-center">
                            <img src="https://i.pravatar.cc/40?img=8" alt="Avatar" class="w-10 h-10 rounded-full mr-4">
                            <div class="flex-grow">
                                <p class="text-sm">
                                    <strong class="font-semibold text-gray-900 dark:text-white">Joko</strong> membalas thread Anda <strong class="text-indigo-500">"Rekomendasi Hosting."</strong>
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">2 jam yang lalu</p>
                            </div>
                        </div>
                          <div class="flex items-center">
                            <img src="https://i.pravatar.cc/40?img=12" alt="Avatar" class="w-10 h-10 rounded-full mr-4">
                            <div class="flex-grow">
                                <p class="text-sm">
                                    Anda mendapatkan <strong class="text-yellow-500">Lencana "Kontributor Aktif"!</strong>
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">1 hari yang lalu</p>
                            </div>
                        </div>
                     </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-1 space-y-8">
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
                <div class="flex items-center space-x-4">
                    <img src="{{ 'https://i.pravatar.cc/64?u=' . Auth::id() }}" alt="User Avatar" class="w-16 h-16 rounded-full">
                    <div>
                        <h4 class="font-bold text-lg text-gray-900 dark:text-white">{{ Auth::user()->name }}</h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Member Sejak {{ Auth::user()->created_at->translatedFormat('F Y') }}</p>
                    </div>
                </div>
                <div class="mt-6 space-y-4">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600 dark:text-gray-300">Reputasi</span>
                        <span class="font-semibold text-green-500">⭐ 1,280 Poin</span>
                    </div>
                     <div class="flex justify-between text-sm">
                        <span class="text-gray-600 dark:text-gray-300">Total Thread</span>
                        <span class="font-semibold text-gray-800 dark:text-white">42</span>
                    </div>
                     <div class="flex justify-between text-sm">
                        <span class="text-gray-600 dark:text-gray-300">Total Komentar</span>
                        <span class="font-semibold text-gray-800 dark:text-white">128</span>
                    </div>
                </div>
            </div>
            
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
                <h3 class="font-semibold mb-4 text-gray-900 dark:text-white">🏆 Kontributor Teratas</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <img src="https://i.pravatar.cc/32?img=15" class="w-8 h-8 rounded-full mr-3">
                            <span class="text-sm font-medium">MasterSuhu</span>
                        </div>
                        <span class="text-xs font-bold text-green-500">⭐ 5.4k</span>
                    </div>
                     <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <img src="https://i.pravatar.cc/32?img=25" class="w-8 h-8 rounded-full mr-3">
                            <span class="text-sm font-medium">SariDev</span>
                        </div>
                        <span class="text-xs font-bold text-green-500">⭐ 4.8k</span>
                    </div>
                     <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <img src="https://i.pravatar.cc/32?img=35" class="w-8 h-8 rounded-full mr-3">
                            <span class="text-sm font-medium">AdminGanteng</span>
                        </div>
                        <span class="text-xs font-bold text-green-500">⭐ 4.2k</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>