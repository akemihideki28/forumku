<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Kategori
        </h2>
    </x-slot>

    <div class="p-6 max-w-xl mx-auto">
        <form method="POST" action="{{ route('categories.update', $category->id) }}" class="space-y-4 bg-white dark:bg-gray-800 shadow rounded-xl p-6">
            @csrf
            @method('PUT')

            <!-- Nama -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Kategori</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" required
                       class="mt-1 w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 
                              dark:bg-gray-700 dark:text-white focus:ring focus:ring-indigo-400">
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Deskripsi</label>
                <textarea name="description" rows="3"
                          class="mt-1 w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 
                                 dark:bg-gray-700 dark:text-white focus:ring focus:ring-indigo-400">{{ old('description', $category->description) }}</textarea>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('categories.index') }}" 
                   class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
                    Batal
                </a>
                <button type="submit" 
                        class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
