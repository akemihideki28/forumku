<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                @if ($user->avatar)
                    <img src="{{ asset('storage/' . $user->avatar) }}" 
                         class="w-10 h-10 rounded-full object-cover border border-gray-300 shadow-sm">
                @else
                    <div class="w-10 h-10 rounded-full bg-indigo-500 flex items-center justify-center text-white font-bold">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
                <h2 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">
                    {{ $user->name }}
                </h2>
            </div>
            <span class="text-sm text-gray-500 dark:text-gray-400">💬 Chat pribadi</span>
        </div>
    </x-slot>

    <div class="px-4 sm:px-6 lg:px-8">
        <div id="chat-container" 
             class="max-w-3xl mx-auto flex flex-col h-[82vh] bg-white dark:bg-gray-900 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
            
            {{-- Chat Area --}}
            <div id="chat-box" class="flex-1 overflow-y-auto p-6 space-y-5 bg-gray-50 dark:bg-gray-800 scroll-smooth">
                @foreach($messages as $msg)
                    <div class="flex {{ $msg->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                        <div class="flex flex-col max-w-[75%] {{ $msg->sender_id === auth()->id() ? 'items-end' : 'items-start' }}">
                            
                            {{-- Bubble Pesan --}}
                            <div class="group relative px-4 py-3 rounded-2xl shadow-sm transition-all duration-200 transform hover:scale-[1.01]
                                {{ $msg->sender_id === auth()->id() 
                                    ? 'bg-indigo-600 text-white rounded-br-none' 
                                    : 'bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-100 border border-gray-200 dark:border-gray-600 rounded-bl-none' }}">
                                
                                {{-- Lampiran file tampil duluan --}}
                                @if ($msg->file_path)
                                    @php
                                        $isImage = Str::startsWith($msg->file_type, 'image/');
                                        $isVideo = Str::startsWith($msg->file_type, 'video/');
                                    @endphp
                                    
                                    <div class="mb-2 animate-fadeIn">
                                        @if ($isImage)
                                            <a href="{{ asset('storage/' . $msg->file_path) }}" target="_blank">
                                                <img src="{{ asset('storage/' . $msg->file_path) }}" 
                                                     class="rounded-lg max-w-full border border-gray-300 dark:border-gray-600 hover:opacity-90 transition">
                                            </a>
                                        @elseif($isVideo)
                                            <video controls class="rounded-lg max-w-full border border-gray-300 dark:border-gray-600">
                                                <source src="{{ asset('storage/' . $msg->file_path) }}">
                                            </video>
                                        @else
                                            <a href="{{ asset('storage/' . $msg->file_path) }}" target="_blank"
                                               class="inline-flex items-center gap-2 px-3 py-2 text-sm bg-gray-100 dark:bg-gray-600 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-500 transition">
                                                📎 <span>{{ basename($msg->file_path) }}</span>
                                            </a>
                                        @endif
                                    </div>
                                @endif

                                {{-- Pesan teks --}}
                                @if ($msg->message)
                                    <p class="whitespace-pre-wrap break-words leading-relaxed">{{ $msg->message }}</p>
                                @endif

                                {{-- Jam kirim --}}
                                <span class="absolute -bottom-5 right-2 text-xs text-gray-400 dark:text-gray-500 local-time" 
                                      data-time="{{ $msg->created_at->format('Y-m-d H:i:s') }}">
                                    {{ $msg->created_at->format('H:i') }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Input Area --}}
            <form id="chat-form" action="{{ route('chat.store', $user->id) }}" method="POST" enctype="multipart/form-data"
                  class="border-t border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 px-4 py-3 flex flex-col gap-3">
                @csrf

                {{-- Preview File --}}
                <div id="file-preview" class="hidden bg-gray-100 dark:bg-gray-800 p-3 rounded-xl flex items-center justify-between animate-fadeIn">
                    <div class="flex items-center gap-3">
                        <img id="preview-image" class="hidden w-20 h-20 rounded-lg object-cover shadow">
                        <video id="preview-video" class="hidden w-24 rounded-lg shadow" controls></video>
                        <span id="preview-file" class="text-sm text-gray-700 dark:text-gray-300"></span>
                    </div>
                    <button type="button" id="remove-preview" 
                            class="text-gray-400 hover:text-red-500 transition text-lg font-bold">✖</button>
                </div>

                <div class="flex items-center gap-3">
                    <label for="file" class="cursor-pointer text-gray-400 hover:text-indigo-600 transition text-xl">
                        📎
                    </label>
                    <input type="file" id="file" name="file" class="hidden"
                           accept="image/*,video/*,.pdf,.doc,.docx,.zip,.rar,.mp4,.mp3">

                    <input type="text" name="message" placeholder="Ketik pesan..." 
                           class="flex-1 text-sm rounded-full border-gray-300 dark:border-gray-700 bg-gray-100 dark:bg-gray-800 
                                  focus:ring-indigo-500 focus:border-indigo-500 px-4 py-2.5 text-gray-800 dark:text-gray-100 shadow-inner">

                    <button type="submit" 
                            class="px-5 py-2 bg-indigo-600 text-white text-sm rounded-full hover:bg-indigo-700 shadow-sm transition">
                        Kirim
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Tambahkan animasi fadeIn --}}
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(5px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeIn {
            animation: fadeIn 0.25s ease-in-out;
        }
        #chat-box {
            scroll-behavior: smooth;
        }
    </style>

    @vite(['resources/js/app.js'])
</x-app-layout>
