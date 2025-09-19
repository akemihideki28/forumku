<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-bold text-3xl text-gray-900 dark:text-gray-100 tracking-tight flex items-center gap-2">
                    Forum Diskusi <span class="animate-bounce">💬</span>
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Tempat seru untuk berbagi ide, bertanya, dan berdiskusi bersama.
                </p>
            </div>
            <!-- Button buat thread -->
            <a href="{{ route('forum.create') }}" 
               class="inline-flex items-center gap-2 px-5 py-2.5 
                      bg-gradient-to-r from-indigo-600 to-purple-600 
                      hover:scale-105 hover:from-indigo-700 hover:to-purple-700
                      text-white font-medium rounded-xl shadow-lg transition-all duration-300">
                <span class="text-lg">➕</span> Buat Thread
            </a>
        </div>
    </x-slot>

    <div class="p-6">
        <!-- List threads -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($threads as $thread)
                <div class="group bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 
                            hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
                    
                    <!-- Judul Thread -->
                    <div class="p-4">
                        <h2 class="font-bold text-lg text-purple-600">
                            <a href="{{ route('forum.show', $thread->id) }}">
                                {{ $thread->title }}
                            </a>
                        </h2>

                        {{-- kalau ada isi thread, tampilkan --}}
                        @if($thread->body)
                            <p class="text-gray-700 mt-2">
                                {{ Str::limit($thread->body, 150) }}
                            </p>
                        @endif
                    </div>

                    
                    
              <!-- Info User + Waktu -->
                 <div class="flex items-center gap-3 mt-4">
                    <a href="{{ route('users.show', $thread->user) }}" class="flex items-center gap-3 group">
                        <!-- Avatar -->
                        @if ($thread->user->avatar)
                            <img src="{{ asset('storage/' . $thread->user->avatar) }}" 
                                alt="{{ $thread->user->name }}" 
                                class="w-10 h-10 rounded-full object-cover shadow-md group-hover:ring-2 group-hover:ring-indigo-500 transition">
                        @else
                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-indigo-500 to-purple-500 
                                        flex items-center justify-center text-white font-bold shadow-md">
                                {{ strtoupper(substr($thread->user->name, 0, 1)) }}
                            </div>
                        @endif

                        <!-- Nama + Waktu -->
                        <div>
                            <p class="text-sm text-gray-700 dark:text-gray-300 group-hover:underline">
                                oleh <span class="font-medium">{{ $thread->user->name }}</span>
                            </p>
                            <span class="text-xs text-gray-500">
                                {{ $thread->created_at->diffForHumans() }}
                            </span>
                        </div>
                    </a>
                </div>
                    <!-- File/Gambar kalau ada -->
                    @if ($thread->file)
                        <div class="mt-4">
                            @if (Str::endsWith(strtolower($thread->file), ['.jpg', '.jpeg', '.PNG', '.gif', '.webp']))
                                <!-- Preview Gambar -->
                                <div class="overflow-hidden rounded-xl">
                                    <img src="{{ asset('storage/' . $thread->file) }}" 
                                         alt="Preview {{ $thread->title }}" 
                                         class="rounded-xl shadow-md max-h-56 w-full object-cover transform group-hover:scale-105 transition duration-300">
                                </div>
                            @else
                                <!-- Tombol Download File -->
                                <a href="{{ asset('storage/' . $thread->file) }}" target="_blank"
                                   class="inline-flex items-center gap-2 px-3 py-1.5 bg-gray-100 dark:bg-gray-700 
                                          text-gray-800 dark:text-gray-200 rounded-lg shadow-sm 
                                          hover:bg-gray-200 dark:hover:bg-gray-600 transition text-sm mt-3">
                                    📂 Lihat / Download File
                                </a>
                            @endif
                        </div>
                    @endif

                    <!-- Footer Thread -->
                    <div class="mt-5 flex items-center justify-between text-sm">
                    <!-- Badge kategori -->
                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-600 dark:bg-indigo-900 dark:text-indigo-300">
                        {{ $thread->category->name ?? 'Umum' }}
                    </span>
                    <!-- Jumlah komentar (real) + tombol Diskusi -->
                        <a href="{{ route('forum.show', $thread) }}" 
                        class="text-gray-500 dark:text-gray-400 flex items-center gap-1 hover:text-indigo-600">
                            💭 {{ $thread->comments->count() }} komentar
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-gray-600 dark:text-gray-300 italic text-center py-16">
                    Belum ada thread yang dibuat. 🚀 <br>
                    <span class="text-sm">Jadilah yang pertama untuk memulai diskusi!</span>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>