<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Kategori
        </h2>
    </x-slot>

    <div class="p-6">
        <a href="{{ route('categories.create') }}" class="px-4 py-2 bg-green-600 text-white rounded">+ Tambah Kategori</a>
        <ul class="mt-4">
            @foreach ($categories as $cat)
                <li class="border-b py-2">{{ $cat->name }}</li>
            @endforeach
        </ul>
    </div>
</x-app-layout>
