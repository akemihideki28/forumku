<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Buat Thread Baru
        </h2>
    </x-slot>

    <div class="p-6">
        <form action="{{ route('forum.store') }}" method="POST">
            @csrf
            <input type="text" name="title" placeholder="Judul" class="w-full border rounded mb-3">
            <select name="category_id" class="w-full border rounded mb-3">
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
            <textarea name="body" rows="5" placeholder="Isi thread..." class="w-full border rounded mb-3"></textarea>
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded">Simpan</button>
        </form>
    </div>
</x-app-layout>
