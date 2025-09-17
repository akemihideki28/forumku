<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-bold text-3xl text-gray-900 dark:text-gray-100 tracking-tight flex items-center gap-2">
                    Daftar Kategori <span class="animate-pulse">📂</span>
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Atur dan kelola kategori forum untuk mengorganisir diskusi.
                </p>
            </div>
            <a href="{{ route('categories.create') }}" 
               class="inline-flex items-center gap-2 px-5 py-2.5 
                      bg-gradient-to-r from-green-600 to-emerald-500 
                      hover:scale-105 hover:from-green-700 hover:to-emerald-600
                      text-white font-medium rounded-xl shadow-lg transition-all duration-300">
                <span class="text-lg">➕</span> Tambah Kategori
            </a>
        </div>
    </x-slot>

    <div class="p-6">
        @if ($categories->count())
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($categories as $cat)
                    <div class="group bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 
                                hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        
                        <!-- Nama kategori -->
                        <h3 class="text-xl font-semibold text-indigo-600 dark:text-indigo-400 group-hover:underline">
                            {{ $cat->name }}
                        </h3>
                        
                        <!-- Deskripsi opsional -->
                        @if($cat->description ?? false)
                            <p class="mt-2 text-sm text-gray-600 dark:text-gray-300 line-clamp-2">
                                {{ $cat->description }}
                            </p>
                        @endif

                        <!-- Footer -->
                        <div class="mt-4 flex items-center justify-between text-sm text-gray-500 dark:text-gray-400">
                            <span>{{ $cat->threads->count() ?? 0 }} Thread</span>
                            
                            <div class="flex gap-2">
                                <!-- Edit -->
                                <a href="{{ route('categories.edit', $cat->id) }}" 
                                   class="px-3 py-1 rounded-lg bg-indigo-500 text-white text-xs hover:bg-indigo-600 transition">
                                   ✏️ Edit
                                </a>

                                <!-- Delete -->
                                <form method="POST" action="{{ route('categories.destroy', $cat->id) }}" 
                                      onsubmit="return confirm('Yakin mau hapus kategori ini?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="px-3 py-1 rounded-lg bg-red-500 text-white text-xs hover:bg-red-600 transition">
                                        🗑 Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-gray-600 dark:text-gray-300 italic text-center py-16">
                Belum ada kategori dibuat. 🚀 <br>
                <span class="text-sm">Tambahkan kategori pertama untuk memulai!</span>
            </div>
        @endif
    </div>
</x-app-layout>
