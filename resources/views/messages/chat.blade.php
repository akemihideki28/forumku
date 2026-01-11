<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                @if ($user->avatar)
                    <img src="{{ asset('storage/' . $user->avatar) }}" 
                         class="w-10 h-10 rounded-full object-cover border-2 border-gray-200 dark:border-gray-600 shadow-sm">
                @else
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold shadow-sm">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
                <div>
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-100">
                        {{ $user->name }}
                    </h2>
                    <span class="text-xs text-green-500 flex items-center gap-1">
                        <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                        Online
                    </span>
                </div>
            </div>
            
            <div class="flex items-center gap-3">
                {{-- Theme Toggle Button --}}
                <button id="theme-toggle" type="button"
                        class="p-2 rounded-lg text-gray-500 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white 
                               bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 transition-all">
                    <svg id="theme-icon-light" class="w-5 h-5 hidden" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z"/>
                    </svg>
                    <svg id="theme-icon-dark" class="w-5 h-5 hidden" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"/>
                    </svg>
                </button>
                <span class="text-sm text-gray-500 dark:text-gray-400">💬 Chat pribadi</span>
            </div>
        </div>
    </x-slot>

    <div class="px-4 sm:px-6 lg:px-8 py-4">
        <div id="chat-container" 
             class="max-w-3xl mx-auto flex flex-col h-[80vh] rounded-2xl shadow-xl overflow-hidden
                    bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700">
            
            {{-- Chat Area --}}
            <div id="chat-box" 
                 class="chat-box flex-1 overflow-y-auto overflow-x-hidden p-4 space-y-3
                        bg-gray-50 dark:bg-gray-900">
                
                @foreach($messages as $msg)
                    @php $isOwn = $msg->sender_id === auth()->id(); @endphp
                    
                    <div class="message-group flex {{ $isOwn ? 'justify-end' : 'justify-start' }}"
                         data-sender="{{ $msg->sender_id }}">
                        
                        <div class="flex items-end gap-2 max-w-[80%] {{ $isOwn ? 'flex-row-reverse' : '' }}">
                            {{-- Avatar --}}
                            @if(!$isOwn)
                                <div class="flex-shrink-0">
                                    @if ($user->avatar)
                                        <img src="{{ asset('storage/' . $user->avatar) }}" 
                                             class="w-8 h-8 rounded-full object-cover">
                                    @else
                                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 
                                                    flex items-center justify-center text-white text-xs font-bold">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                    @endif
                                </div>
                            @endif

                            {{-- Message Content --}}
                            <div class="flex flex-col {{ $isOwn ? 'items-end' : 'items-start' }}">
                                @if(!$isOwn)
                                    <div class="flex items-center gap-2 mb-1 px-1">
                                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                            {{ $user->name }}
                                        </span>
                                        <span class="text-xs text-gray-400 dark:text-gray-500 local-time" 
                                              data-time="{{ $msg->created_at->format('Y-m-d H:i:s') }}">
                                            {{ $msg->created_at->format('H:i') }}
                                        </span>
                                    </div>
                                @endif

                                {{-- Bubble --}}
                                <div class="message-bubble group relative rounded-2xl px-4 py-2 max-w-full break-words
                                            {{ $isOwn 
                                                ? 'bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-br-md' 
                                                : 'bg-white dark:bg-gray-700 text-gray-800 dark:text-gray-100 rounded-bl-md shadow-sm border border-gray-100 dark:border-gray-600' 
                                            }}">
                                    
                                    {{-- File Attachment --}}
                                    @if ($msg->file_path)
                                        @php
                                            $isImage = Str::startsWith($msg->file_type, 'image/');
                                            $isVideo = Str::startsWith($msg->file_type, 'video/');
                                        @endphp
                                        
                                        <div class="mb-2">
                                            @if ($isImage)
                                                <a href="{{ asset('storage/' . $msg->file_path) }}" target="_blank" class="block">
                                                    <img src="{{ asset('storage/' . $msg->file_path) }}" 
                                                         class="rounded-lg max-w-[250px] hover:opacity-90 transition cursor-pointer">
                                                </a>
                                            @elseif($isVideo)
                                                <video controls class="rounded-lg max-w-[250px]">
                                                    <source src="{{ asset('storage/' . $msg->file_path) }}">
                                                </video>
                                            @else
                                                <a href="{{ asset('storage/' . $msg->file_path) }}" target="_blank"
                                                   class="inline-flex items-center gap-2 px-3 py-2 text-sm rounded-lg transition
                                                          {{ $isOwn 
                                                              ? 'bg-blue-400/30 hover:bg-blue-400/50' 
                                                              : 'bg-gray-100 dark:bg-gray-600 hover:bg-gray-200 dark:hover:bg-gray-500' 
                                                          }}">
                                                    📎 <span class="{{ $isOwn ? 'text-white' : 'text-blue-500 dark:text-blue-400' }}">
                                                        {{ basename($msg->file_path) }}
                                                    </span>
                                                </a>
                                            @endif
                                        </div>
                                    @endif

                                    {{-- Text Message --}}
                                    @if ($msg->message)
                                        <p class="whitespace-pre-wrap break-words leading-relaxed text-[15px]">{{ $msg->message }}</p>
                                    @endif
                                </div>

                                {{-- Time for own messages --}}
                                @if($isOwn)
                                    <span class="text-xs text-gray-400 dark:text-gray-500 mt-1 px-1 local-time" 
                                          data-time="{{ $msg->created_at->format('Y-m-d H:i:s') }}">
                                        {{ $msg->created_at->format('H:i') }} ✓✓
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Input Area --}}
            <form id="chat-form" action="{{ route('chat.store', $user->id) }}" method="POST" enctype="multipart/form-data"
                  class="border-t border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-4">
                @csrf

                {{-- File Preview --}}
                <div id="file-preview" class="hidden mb-3 p-3 rounded-xl flex items-center justify-between
                                              bg-gray-100 dark:bg-gray-700">
                    <div class="flex items-center gap-3 overflow-hidden">
                        <img id="preview-image" class="hidden w-16 h-16 rounded-lg object-cover">
                        <video id="preview-video" class="hidden w-20 rounded-lg" controls></video>
                        <span id="preview-file" class="text-sm text-gray-600 dark:text-gray-300 truncate"></span>
                    </div>
                    <button type="button" id="remove-preview" 
                            class="flex-shrink-0 w-8 h-8 flex items-center justify-center rounded-full
                                   text-gray-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-900/30 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <div class="flex items-center gap-3">
                    {{-- File Upload Button --}}
                    <label for="file" class="flex-shrink-0 cursor-pointer p-2.5 rounded-xl transition
                                            text-gray-400 hover:text-blue-500 
                                            hover:bg-blue-50 dark:hover:bg-blue-900/30">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                        </svg>
                    </label>
                    <input type="file" id="file" name="file" class="hidden"
                           accept="image/*,video/*,.pdf,.doc,.docx,.zip,.rar,.mp4,.mp3">

                    {{-- Message Input --}}
                    <div class="flex-1">
                        <input type="text" name="message" id="message-input"
                               placeholder="Ketik pesan..." 
                               autocomplete="off"
                               class="w-full text-sm rounded-xl border-0 py-3 px-4
                                      bg-gray-100 dark:bg-gray-700 
                                      text-gray-900 dark:text-gray-100 
                                      placeholder-gray-400 dark:placeholder-gray-500
                                      focus:ring-2 focus:ring-blue-500 focus:bg-white dark:focus:bg-gray-600
                                      transition">
                    </div>

                    {{-- Send Button --}}
                    <button type="submit" 
                            class="flex-shrink-0 p-3 rounded-xl transition
                                   bg-gradient-to-r from-blue-500 to-blue-600 
                                   hover:from-blue-600 hover:to-blue-700
                                   text-white shadow-lg shadow-blue-500/30 hover:shadow-blue-500/50">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <style>
        /* Prevent horizontal scroll */
        .chat-box {
            overflow-x: hidden !important;
            -webkit-overflow-scrolling: touch;
        }
        
        .message-bubble {
            word-break: break-word;
            overflow-wrap: break-word;
        }

        /* Custom Scrollbar - Light Mode */
        .chat-box::-webkit-scrollbar {
            width: 6px;
        }
        .chat-box::-webkit-scrollbar-track {
            background: transparent;
        }
        .chat-box::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 3px;
        }
        .chat-box::-webkit-scrollbar-thumb:hover {
            background: #9ca3af;
        }

        /* Custom Scrollbar - Dark Mode */
        .dark .chat-box::-webkit-scrollbar-thumb {
            background: #4b5563;
        }
        .dark .chat-box::-webkit-scrollbar-thumb:hover {
            background: #6b7280;
        }

        /* Message Animation */
        .message-group {
            animation: messageSlide 0.2s ease-out;
        }
        
        @keyframes messageSlide {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Focus states */
        input:focus {
            outline: none;
        }
    </style>

    @vite(['resources/js/app.js', 'resources/js/chat.js'])
</x-app-layout>