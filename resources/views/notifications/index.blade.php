<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            🔔 Notifikasi
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-6">

                <div class="flex items-start">
                    <img src="https://i.pravatar.cc/40?img=8" class="w-10 h-10 rounded-full mr-4">
                    <div>
                        <p><strong class="text-indigo-600">Joko</strong> membalas komentar Anda di <strong class="text-green-600">Thread Laravel 11</strong>.</p>
                        <span class="text-xs text-gray-500">10 menit yang lalu</span>
                    </div>
                </div>

                <div class="flex items-start">
                    <img src="https://i.pravatar.cc/40?img=12" class="w-10 h-10 rounded-full mr-4">
                    <div>
                        <p>Anda mendapatkan <strong class="text-yellow-500">Lencana "Kontributor Hebat"</strong>.</p>
                        <span class="text-xs text-gray-500">1 jam yang lalu</span>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
