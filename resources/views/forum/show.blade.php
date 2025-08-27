<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $thread->title }}
        </h2>
    </x-slot>

    <div class="p-6 space-y-6">
        {{-- Info Thread --}}
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-4">
            <p class="text-gray-600 dark:text-gray-400 mb-2">
                Diposting oleh <strong>{{ $thread->user->name }}</strong> 
                di kategori <span class="text-indigo-600">{{ $thread->category->name }}</span>
            </p>
            <div class="prose dark:prose-invert max-w-none">
                {!! nl2br(e($thread->body)) !!}
            </div>
        </div>

        {{-- Komentar --}}
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-4">
            <h3 class="font-semibold text-lg mb-4">Komentar</h3>
            
            @forelse($thread->comments as $comment)
                <div class="border-b border-gray-200 dark:border-gray-700 py-2">
                    <p class="text-sm text-gray-700 dark:text-gray-300">
                        <strong>{{ $comment->user->name }}</strong> berkata:
                    </p>
                    <p class="text-gray-800 dark:text-gray-200">
                        {{ $comment->body }}
                    </p>
                </div>
            @empty
                <p class="text-gray-500">Belum ada komentar.</p>
            @endforelse

            {{-- Form komentar --}}
            <form action="{{ route('comments.store', $thread) }}" method="POST" class="mt-4">
                @csrf
                <textarea name="body" rows="3" class="w-full border rounded p-2" placeholder="Tulis komentar..."></textarea>
                <button type="submit" class="mt-2 px-4 py-2 bg-indigo-600 text-white rounded">Kirim</button>
            </form>
        </div>
    </div>
</x-app-layout>
