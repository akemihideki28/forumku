<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $thread->title }}
        </h2>
    </x-slot>

    <div class="p-6 space-y-6">
        {{-- Info Thread --}}
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-4 space-y-4">
            <p class="text-gray-600 dark:text-gray-400">
                Diposting oleh 
                <a href="{{ route('users.show', $thread->user) }}" class="font-semibold text-indigo-600 hover:underline">
                    {{ $thread->user->name }}
                </a>
                di kategori 
                <span class="text-indigo-600">{{ $thread->category->name }}</span>
                <span class="text-sm text-gray-500">· {{ $thread->created_at->diffForHumans() }}</span>
            </p>

            {{-- Isi body --}}
            <div class="prose dark:prose-invert max-w-none">
                {!! nl2br(e($thread->body)) !!}
            </div>

            {{-- Preview File/Gambar kalau ada --}}
            @if ($thread->file)
                <div class="mt-4">
                    @if (Str::endsWith(strtolower($thread->file), ['.jpg', '.jpeg', '.png', '.gif', '.webp']))
                        <img src="{{ asset('storage/' . $thread->file) }}" 
                             alt="Preview {{ $thread->title }}" 
                             class="rounded-lg shadow-md max-h-[500px] w-full object-contain border border-gray-200 dark:border-gray-700">
                    @else
                        <a href="{{ asset('storage/' . $thread->file) }}" target="_blank"
                           class="inline-flex items-center gap-2 px-3 py-1.5 bg-gray-100 dark:bg-gray-700 
                                  text-gray-800 dark:text-gray-200 rounded-lg shadow-sm hover:bg-gray-200 
                                  dark:hover:bg-gray-600 transition text-sm">
                            📂 Lihat / Download File
                        </a>
                    @endif
                </div>
            @endif

            {{-- Tombol Favorite --}}
            <div class="mt-4">
                @auth
                    @if(auth()->user()->favorites->contains($thread->id))
                        <form action="{{ route('threads.unfavorite', $thread) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition">
                                ❤️ Hapus dari Favorit
                            </button>
                        </form>
                    @else
                        <form action="{{ route('threads.favorite', $thread) }}" method="POST">
                            @csrf
                            <button type="submit" 
                                class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                                🤍 Tambah ke Favorit
                            </button>
                        </form>
                    @endif
                @endauth
            </div>
        </div>

        {{-- Komentar --}}
        <div class="mt-8">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">Komentar</h3>
            <div class="space-y-4">
                @forelse ($thread->comments as $comment)
                    <div class="flex gap-3 p-4 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
                        {{-- Avatar Komentator --}}
                        @if ($comment->user->avatar)
                            <img src="{{ asset('storage/' . $comment->user->avatar) }}" alt="{{ $comment->user->name }}"
                                 class="w-10 h-10 rounded-full object-cover shadow-md">
                        @else
                            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-indigo-500 to-purple-500 
                                        flex items-center justify-center text-white font-bold">
                                {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                            </div>
                        @endif

                        {{-- Isi Komentar --}}
                        <div class="flex-1">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                    {{ $comment->user->name }}
                                </p>
                                <span class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="mt-1 text-gray-700 dark:text-gray-300">{{ $comment->body }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 dark:text-gray-400 italic">Belum ada komentar. Jadilah yang pertama! 🚀</p>
                @endforelse
            </div>

            {{-- Form tambah komentar --}}
            @auth
                <form action="{{ route('comments.store', $thread) }}" method="POST" class="mt-6">
                    @csrf
                    <textarea name="body" rows="3" 
                              class="w-full rounded-xl border-gray-300 dark:border-gray-700 
                                     dark:bg-gray-900 dark:text-gray-200 focus:ring-2 focus:ring-indigo-500" 
                              placeholder="Tulis komentar kamu..."></textarea>
                    <button type="submit" 
                            class="mt-3 px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg shadow transition">
                        Kirim 💬
                    </button>
                </form>
            @else
                <p class="text-sm text-gray-500 mt-4">
                    <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">Login</a> untuk menulis komentar.
                </p>
            @endauth
        </div>
    </div>
</x-app-layout>
