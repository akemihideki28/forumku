<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Forum
        </h2>
    </x-slot>

    <div class="p-6">
        <a href="{{ route('forum.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded">+ Buat Thread</a>
        <ul class="mt-4">
            @foreach ($threads as $thread)
                <li class="border-b py-2">
                    <a href="{{ route('forum.show', $thread) }}" class="text-indigo-600 font-bold">
                        {{ $thread->title }}
                    </a>
                    <span class="text-gray-500">oleh {{ $thread->user->name }}</span>
                </li>
            @endforeach
        </ul>
    </div>
</x-app-layout>
