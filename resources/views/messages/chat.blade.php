<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl">💬 Chat dengan {{ $user->name }}</h2>
    </x-slot>

    <div class="max-w-3xl mx-auto bg-white dark:bg-gray-900 rounded-xl shadow p-6 space-y-4">
        <div class="h-96 overflow-y-auto space-y-2">
            @foreach($messages as $msg)
                <div class="{{ $msg->sender_id === auth()->id() ? 'text-right' : 'text-left' }}">
                    <div class="inline-block px-3 py-2 rounded-lg 
                        {{ $msg->sender_id === auth()->id() 
                            ? 'bg-indigo-600 text-white' 
                            : 'bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200' }}">
                        {{ $msg->message }}
                    </div>
                </div>
            @endforeach
        </div>

        <form action="{{ route('chat.store', $user->id) }}" method="POST" class="flex gap-2">
            @csrf
            <input type="text" name="message" placeholder="Tulis pesan..."
                   class="flex-1 rounded-lg border-gray-300 dark:border-gray-700">
            <button class="px-4 py-2 bg-indigo-600 text-white rounded-lg">Kirim</button>
        </form>
    </div>
</x-app-layout>
