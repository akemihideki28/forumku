<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Tambah Kategori
        </h2>
    </x-slot>

    <div class="p-6">
        <form action="{{ route('categories.store') }}" method="POST">
            @csrf
            <input type="text" name="name" placeholder="Nama kategori" class="w-full border rounded mb-3">
            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded">Simpan</button>
        </form>
    </div>
</x-app-layout>
