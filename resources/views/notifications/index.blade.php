<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Notifikasi
        </h2>
    </x-slot>

    <div class="p-6">
        <ul>
            @forelse ($notifications as $note)
                <li class="border-b py-2">
                    {{ $note->data['message'] ?? 'Notifikasi' }}
                    @if($note->read_at === null)
                        <form action="{{ route('notifications.read', $note->id) }}" method="POST" class="inline">
                            @csrf
                            <button class="text-sm text-blue-600">Tandai sudah dibaca</button>
                        </form>
                    @endif
                </li>
            @empty
                <p>Tidak ada notifikasi</p>
            @endforelse
        </ul>
    </div>
</x-app-layout>
