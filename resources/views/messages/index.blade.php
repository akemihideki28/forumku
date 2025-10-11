<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl flex items-center gap-2">
            📜 Daftar Pengguna
        </h2>
    </x-slot>

    <div class="px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto bg-white dark:bg-gray-900 rounded-xl shadow p-6 mt-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-100">Pilih pengguna untuk memulai chat</h3>

            <div class="space-y-4">
                @forelse ($users as $user)
                    <a href="{{ route('chat.show', $user->id) }}"
                       class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-800 rounded-lg hover:bg-indigo-100 dark:hover:bg-indigo-700 transition">
                        <div class="flex items-center gap-4">
                            @if ($user->avatar)
                                <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="w-12 h-12 rounded-full object-cover">
                            @else
                                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-indigo-500 to-purple-500 flex items-center justify-center text-white font-bold">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                            @endif
                            <div>
                                <p class="font-semibold text-gray-900 dark:text-white">{{ $user->name }}</p>
                            </div>
                        </div>
                        <span class="text-indigo-500 font-medium">Chat 💬</span>
                    </a>
                @empty
                    <p class="text-gray-600 dark:text-gray-300">Belum ada pengguna lain untuk dikirimi pesan.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
