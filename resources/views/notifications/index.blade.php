<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            🔔 Notifikasi
        </h2>
    </x-slot>

<div class="p-6 max-w-3xl mx-auto">

        @if ($notifications->where('read_at', null)->count() > 0)
            <div class="flex justify-end mb-3">
                <form action="{{ route('notifications.read-all') }}" method="POST">
                    @csrf
                    <button class="text-sm px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg shadow transition">
                        ✅ Tandai Semua Dibaca
                    </button>
                </form>
            </div>
        @endif

        <ul class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-900 rounded-xl shadow">
            @forelse ($notifications as $note)
                @php
                    $senderId   = $note->data['sender_id'] ?? null;
                    $threadId   = $note->data['thread_id'] ?? null;
                    $message    = $note->data['message'] ?? 'Notifikasi baru';

                    // Tentukan link tujuan berdasarkan jenis data yang ada
                    $linkUrl = null;
                    if ($threadId) {
                        $linkUrl = route('forum.show', $threadId);
                    } elseif ($senderId) {
                        $linkUrl = route('chat.show', $senderId);
                    }
                @endphp

                <li class="p-4 flex justify-between items-center hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                    <div class="flex-1">
                        <p class="text-gray-800 dark:text-gray-200">
                            @if ($linkUrl)
                                <a href="{{ $linkUrl }}" class="hover:underline">
                                    {{ $message }}
                                </a>
                            @else
                                {{ $message }}
                            @endif
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                            {{ $note->created_at->diffForHumans() }}
                        </p>
                    </div>

                    {{-- Status notifikasi --}}
                    @if($note->read_at === null)
                        <form action="{{ route('notifications.read', $note->id) }}" method="POST">
                            @csrf
                            <button class="text-sm text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 font-medium ml-4">
                                Tandai dibaca
                            </button>
                        </form>
                    @else
                        <span class="text-xs text-green-600 dark:text-green-400 font-semibold ml-4">Sudah dibaca</span>
                    @endif
                </li>
            @empty
                <li class="p-6 text-center text-gray-500 dark:text-gray-400">
                    Tidak ada notifikasi untuk saat ini 📭
                </li>
            @endforelse
        </ul>
    </div>
</x-app-layout>