<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Threads -->
        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-2xl shadow-lg p-6 transform hover:scale-105 transition duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium opacity-80">Total Threads</p>
                    <h3 class="text-4xl font-bold mt-2">{{ $threads ?? 0 }}</h3>
                </div>
                <div class="p-3 bg-white/20 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16h6m2 4H7a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v12a2 2 0 01-2 2z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Categories -->
        <div class="bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-2xl shadow-lg p-6 transform hover:scale-105 transition duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium opacity-80">Total Categories</p>
                    <h3 class="text-4xl font-bold mt-2">{{ $categories ?? 0 }}</h3>
                </div>
                <div class="p-3 bg-white/20 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Users -->
        <div class="bg-gradient-to-r from-purple-500 to-pink-600 text-white rounded-2xl shadow-lg p-6 transform hover:scale-105 transition duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium opacity-80">Total Users</p>
                    <h3 class="text-4xl font-bold mt-2">{{ $users ?? 0 }}</h3>
                </div>
                <div class="p-3 bg-white/20 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5V4H2v16h5m10-8a4 4 0 11-8 0 4 4 0 018 0zm-6 8a6 6 0 1112 0H11z"/>
                    </svg>
                </div>
            </div>
        </div>
            <div class="md:col-span-3">
            <a href="http://localhost/sentiment-dashboard/index.php" target="_blank"
               class="flex items-center justify-between bg-gradient-to-r from-orange-500 to-yellow-500 text-white rounded-2xl shadow-lg p-6 transform hover:scale-105 transition duration-300">
                <div>
                    <p class="text-sm font-medium opacity-80">Analisis Sentimen Komentar</p>
                    <h3 class="text-xl font-bold mt-1">Buka Dashboard Naive Bayes →</h3>
                </div>
                <div class="p-3 bg-white/20 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
            </a>
        </div>
    </div>
</x-app-layout>
