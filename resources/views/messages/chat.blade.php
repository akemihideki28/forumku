<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl flex items-center gap-2">
            💬 Chat dengan {{ $user->name }}
        </h2>
    </x-slot>

    <div class="px-4 sm:px-6 lg:px-8"> 
        <div class="max-w-3xl mx-auto bg-white dark:bg-gray-900 rounded-xl shadow flex flex-col h-[80vh] mt-6">
        <!-- Chat Area -->
        <div id="chat-box" class="flex-1 overflow-y-auto p-4 space-y-4">
            @foreach($messages as $msg)
                <div class="flex items-end gap-2 {{ $msg->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                    
                    {{-- Avatar hanya untuk lawan bicara --}}
                    @if($msg->sender_id !== auth()->id())
                        @if ($msg->sender->avatar)
                            <img src="{{ asset('storage/' . $msg->sender->avatar) }}" 
                                alt="{{ $msg->sender->name }}" 
                                class="w-9 h-9 rounded-full object-cover shadow-md">
                        @else
                            <div class="w-9 h-9 rounded-full bg-gradient-to-r from-indigo-500 to-purple-500 
                                        flex items-center justify-center text-white font-bold">
                                {{ strtoupper(substr($msg->sender->name, 0, 1)) }}
                            </div>
                        @endif
                    @endif

                    <div>
                        <div class="inline-block px-4 py-2 rounded-2xl text-sm shadow 
                            {{ $msg->sender_id === auth()->id() 
                                ? 'bg-indigo-600 text-white rounded-br-none' 
                                : 'bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded-bl-none' }}">
                            {{ $msg->message }}
                        </div>
                        <div class="text-xs text-gray-400 mt-1 {{ $msg->sender_id === auth()->id() ? 'text-right' : 'text-left' }}">
                            {{ $msg->created_at->format('H:i') }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Input Chat -->
        <form action="{{ route('chat.store', $user->id) }}" method="POST" class="border-t border-gray-200 dark:border-gray-700 p-3 flex gap-2">
            @csrf
            <input type="text" name="message" placeholder="Tulis pesan..."
                   class="flex-1 rounded-full border-gray-300 dark:border-gray-700 focus:ring-indigo-500 focus:border-indigo-500">
            <button class="px-6 py-2 bg-indigo-600 text-white rounded-full hover:bg-indigo-700">Kirim</button>
        </form>
    </div>

    <script>
        // Auto scroll ke bawah
        let chatBox = document.getElementById('chat-box');
        chatBox.scrollTop = chatBox.scrollHeight;
    </script>
</x-app-layout>
