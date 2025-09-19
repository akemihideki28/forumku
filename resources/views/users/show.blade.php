<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-900 dark:text-gray-100">
            👤 Profil {{ $user->name }}
        </h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto">
        <div class="bg-white dark:bg-gray-900 rounded-2xl shadow p-6 flex items-center gap-6">
            <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : 'https://ui-avatars.com/api/?name=' . $user->name . '&background=6366F1&color=fff&size=128' }}"
                 class="h-24 w-24 rounded-full object-cover ring-4 ring-indigo-500">

            <div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $user->name }}</h3>
                <p class="text-gray-500 dark:text-gray-400">{{ $user->email }}</p>
                <p class="text-sm text-gray-400 dark:text-gray-500">Member sejak {{ $user->created_at->format('F Y') }}</p>
            </div>
        </div>
    </div>
</x-app-layout>
