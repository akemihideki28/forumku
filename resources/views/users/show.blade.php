<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-900 dark:text-gray-100">
            👤 Profil {{ $user->name }}
        </h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto space-y-6">
        {{-- Card Utama --}}
        <div class="bg-white dark:bg-gray-900 rounded-2xl shadow p-6 flex items-center gap-6">
            <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : 'https://ui-avatars.com/api/?name=' . $user->name . '&background=6366F1&color=fff&size=128' }}"
                 class="h-24 w-24 rounded-full object-cover ring-4 ring-indigo-500">

            <div class="flex-1">
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $user->name }}</h3>
                <p class="text-gray-500 dark:text-gray-400">{{ $user->email }}</p>
                <p class="text-sm text-gray-400 dark:text-gray-500">Member sejak {{ $user->created_at->format('F Y') }}</p>
            </div>

            {{-- Aksi dinamis --}}
            <div class="flex flex-col gap-2">
                @if(auth()->id() === $user->id)
                    {{-- Kalau user liat profil sendiri --}}
                    <a href="{{ route('profile.edit', $user->id) }}"
                       class="px-4 py-2 text-sm font-semibold bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                        ✏️ Edit Profil
                    </a>
                @else
                    {{-- Kalau user liat profil orang lain --}}
                    <button class="px-4 py-2 text-sm font-semibold bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                        ➕ Follow
                    </button>
                    <a href="{{ route('chat.show', $user->id) }}"
                     class="px-4 py-2 text-sm font-semibold bg-gray-200 dark:bg-gray-700 
                            text-gray-800 dark:text-gray-200 rounded-lg hover:bg-gray-300 
                            dark:hover:bg-gray-600 transition">
                        💌 Kirim Pesan
                    </a>
                @endif
            </div>
        </div>

        {{-- Bio --}}
        <div class="bg-white dark:bg-gray-900 rounded-2xl shadow p-6">
            <h4 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-2">Tentang Saya</h4>
            <p class="text-gray-600 dark:text-gray-400">
                {{ $user->bio ?? 'Belum ada deskripsi yang ditulis.' }}
            </p>
        </div>

        {{-- Statistik Aktivitas --}}
        <div class="bg-white dark:bg-gray-900 rounded-2xl shadow p-6 grid grid-cols-3 text-center">
            <div>
                <p class="text-2xl font-bold text-indigo-600">{{ $user->threads()->count() }}</p>
                <p class="text-sm text-gray-500 dark:text-gray-400">Thread</p>
            </div>
            <div>
                <p class="text-2xl font-bold text-indigo-600">{{ $user->comments()->count() }}</p>
                <p class="text-sm text-gray-500 dark:text-gray-400">Komentar</p>
            </div>
            <div>
                <p class="text-2xl font-bold text-indigo-600">{{ $user->reputation ?? 0 }}</p>
                <p class="text-sm text-gray-500 dark:text-gray-400">Reputasi</p>
            </div>
        </div>
    </div>
</x-app-layout>
