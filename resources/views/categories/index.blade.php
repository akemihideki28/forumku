<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            🗂️ Kategori
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-4">Daftar Kategori</h3>
                
                <ul class="space-y-3">
                    <li>
                        <a href="#" class="block p-3 rounded-lg border hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                            💻 Pemrograman
                        </a>
                    </li>
                    <li>
                        <a href="#" class="block p-3 rounded-lg border hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                            🎨 Desain
                        </a>
                    </li>
                    <li>
                        <a href="#" class="block p-3 rounded-lg border hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                            📱 Mobile Apps
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
