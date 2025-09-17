<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            Buat Thread Baru
        </h2>
    </x-slot>

    <div class="p-6 max-w-2xl mx-auto">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6">
            <form action="{{ route('forum.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <!-- Judul -->
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Judul Thread
                    </label>
                    <input type="text" id="title" name="title"
                           class="w-full border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring focus:ring-indigo-300 dark:focus:ring-indigo-600 focus:border-indigo-500 dark:bg-gray-900 dark:text-gray-200"
                           placeholder="Tulis judul thread di sini..." required>
                </div>

                <!-- Kategori -->
                <div>
                    <label for="category" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Pilih Kategori
                    </label>
                    <select id="category" name="category_id"
                            class="w-full border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring focus:ring-indigo-300 dark:focus:ring-indigo-600 focus:border-indigo-500 dark:bg-gray-900 dark:text-gray-200" required>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Isi thread -->
                <div>
                    <label for="body" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Isi Thread
                    </label>
                    <textarea id="body" name="body" rows="6"
                              class="w-full border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:ring focus:ring-indigo-300 dark:focus:ring-indigo-600 focus:border-indigo-500 dark:bg-gray-900 dark:text-gray-200"
                              placeholder="Tulis isi thread kamu di sini..." required></textarea>
                </div>

                <!-- Upload File/Gambar -->
                <div>
                    <label for="file" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Upload Gambar / File
                    </label>
                    <input type="file" id="file" name="file"
                           class="block w-full text-sm text-gray-600 dark:text-gray-300
                                  file:mr-4 file:py-2 file:px-4
                                  file:rounded-lg file:border-0
                                  file:text-sm file:font-medium
                                  file:bg-indigo-600 file:text-white
                                  hover:file:bg-indigo-700
                                  cursor-pointer">
                </div>

                <!-- Submit -->
                <div class="flex justify-end">
                    <button type="submit"
                            class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg shadow transition">
                        Simpan Thread
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
