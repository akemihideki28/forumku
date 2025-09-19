<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-bold text-3xl text-gray-900 dark:text-gray-100 tracking-tight flex items-center gap-2">
                    Kategori Forum <span class="animate-bounce">📂</span>
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Jelajahi kategori untuk menemukan topik diskusi yang sesuai.
                </p>
            </div>
            <a href="{{ route('categories.create') }}" 
               class="inline-flex items-center gap-2 px-5 py-2.5 
                      bg-gradient-to-r from-indigo-600 to-purple-600 
                      hover:scale-105 hover:from-indigo-700 hover:to-purple-700
                      text-white font-medium rounded-xl shadow-lg transition-all duration-300">
                <span class="text-lg">➕</span> Tambah Kategori
            </a>
        </div>
    </x-slot>

    <div class="p-6">
        @if ($categories->count())
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($categories as $cat)
                    <div class="group bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 
                                hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">

                        <!-- Nama kategori -->
                        <a href="{{ route('categories.show', $cat->id) }}"
                           class="block text-xl font-semibold text-indigo-600 dark:text-indigo-400 group-hover:underline">
                            {{ $cat->name }}
                        </a>
                        
                        <!-- Deskripsi -->
                        @if($cat->description ?? false)
                            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400 line-clamp-3">
                                {{ $cat->description }}
                            </p>
                        @endif

                        <!-- Footer -->
                        <div class="mt-5 flex items-center justify-between text-sm">
                            <!-- Jumlah Thread -->
                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-600 dark:bg-indigo-900 dark:text-indigo-300">
                                {{ $cat->threads->count() ?? 0 }} Thread
                            </span>

                            <!-- Aksi admin (opsional) -->
                            <div class="flex gap-2">
                                <a href="{{ route('categories.edit', $cat->id) }}" 
                                   class="text-xs px-3 py-1 rounded-lg bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                                   Edit
                                </a>
                                <form method="POST" action="{{ route('categories.destroy', $cat->id) }}" 
                                      onsubmit="return confirm('Yakin mau hapus kategori ini?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="text-xs px-3 py-1 rounded-lg bg-red-500 text-white hover:bg-red-600 transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="col-span-full text-gray-600 dark:text-gray-300 italic text-center py-16">
                Belum ada kategori dibuat. 🚀 <br>
                <span class="text-sm">Tambahkan kategori pertama untuk memulai!</span>
            </div>
        @endif
    </div>
</x-app-layout>
