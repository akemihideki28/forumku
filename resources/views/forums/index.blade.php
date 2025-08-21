<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Selamat Datang di Forum Kami') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="text-center">
                        <h1 class="text-3xl font-bold mb-4">Forum Diskusi Komunitas</h1>
                        <p class="text-gray-600 mb-8">
                            Tempat berdiskusi dan berbagi pengetahuan dengan anggota komunitas lainnya.
                        </p>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- Kategori 1 -->
                            <div class="border rounded-lg p-6 hover:shadow-md transition-shadow">
                                <div class="text-blue-500 mb-3">
                                    <svg class="w-10 h-10 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                    </svg>
                                </div>
                                <h3 class="font-semibold text-lg mb-2">Diskusi Umum</h3>
                                <p class="text-gray-500 text-sm">Bahasan berbagai topik umum</p>
                                <div class="mt-4 text-sm text-gray-400">
                                    15 Thread • 120 Balasan
                                </div>
                            </div>
                            
                            <!-- Kategori 2 -->
                            <div class="border rounded-lg p-6 hover:shadow-md transition-shadow">
                                <div class="text-green-500 mb-3">
                                    <svg class="w-10 h-10 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <h3 class="font-semibold text-lg mb-2">Tanya Jawab</h3>
                                <p class="text-gray-500 text-sm">Ajukan pertanyaan Anda di sini</p>
                                <div class="mt-4 text-sm text-gray-400">
                                    42 Thread • 89 Balasan
                                </div>
                            </div>
                            
                            <!-- Kategori 3 -->
                            <div class="border rounded-lg p-6 hover:shadow-md transition-shadow">
                                <div class="text-purple-500 mb-3">
                                    <svg class="w-10 h-10 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                                    </svg>
                                </div>
                                <h3 class="font-semibold text-lg mb-2">Tips & Trik</h3>
                                <p class="text-gray-500 text-sm">Berbagi pengetahuan bermanfaat</p>
                                <div class="mt-4 text-sm text-gray-400">
                                    28 Thread • 156 Balasan
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-12">
                            <h3 class="text-xl font-semibold mb-4">Thread Terbaru</h3>
                            <div class="space-y-4">
                                <!-- Contoh Thread 1 -->
                                <div class="border rounded p-4 hover:bg-gray-50">
                                    <div class="flex justify-between">
                                        <h4 class="font-semibold">
                                            <a href="#" class="hover:underline text-blue-600">
                                                Cara install Laravel di Windows dengan Laragon
                                            </a>
                                        </h4>
                                        <span class="text-sm text-gray-500">2 jam lalu</span>
                                    </div>
                                    <div class="mt-1 flex items-center text-sm text-gray-500">
                                        <span>Oleh: Budi Santoso</span>
                                        <span class="mx-2">•</span>
                                        <span>Dalam: Tips & Trik</span>
                                    </div>
                                </div>
                                
                                <!-- Contoh Thread 2 -->
                                <div class="border rounded p-4 hover:bg-gray-50">
                                    <div class="flex justify-between">
                                        <h4 class="font-semibold">
                                            <a href="#" class="hover:underline text-blue-600">
                                                Problem saat migrate database
                                            </a>
                                        </h4>
                                        <span class="text-sm text-gray-500">5 jam lalu</span>
                                    </div>
                                    <div class="mt-1 flex items-center text-sm text-gray-500">
                                        <span>Oleh: Ani Wijaya</span>
                                        <span class="mx-2">•</span>
                                        <span>Dalam: Tanya Jawab</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>