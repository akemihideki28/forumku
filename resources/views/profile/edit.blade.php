{{-- resources/views/profile/edit.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <div class="relative h-40 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl shadow-lg">
            <div class="absolute bottom-4 left-6 flex items-center space-x-4">
                {{-- Avatar --}}
                <div class="relative">
                    <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : 'https://ui-avatars.com/api/?name=' . $user->name . '&background=6366F1&color=fff&size=128' }}"
                         class="h-24 w-24 rounded-full object-cover ring-4 ring-white shadow-xl">
                    
                    <form action="{{ route('profile.avatar') }}" method="POST" enctype="multipart/form-data"
                        class="absolute bottom-0 right-0">
                        @csrf
                        <label class="flex items-center gap-1 bg-white/80 dark:bg-gray-700 text-gray-700 dark:text-gray-200 
                                    px-2 py-1 text-xs rounded-full cursor-pointer shadow hover:bg-white hover:scale-105 transition">
                            ✏️ Ubah
                            <input type="file" name="avatar" class="hidden" onchange="this.form.submit()">
                        </label>
                    </form>

                </div>
                <div>
                    <h2 class="text-2xl font-bold text-white">{{ $user->name }}</h2>
                    <p class="text-indigo-100">{{ $user->email }}</p>
                    <span class="inline-block mt-1 px-3 py-1 text-xs font-semibold bg-white/20 text-white rounded-full">
                        Member sejak {{ $user->created_at->format('F Y') }}
                    </span>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8" x-data="{ tab: 'info' }">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-6">
            
            {{-- Sidebar Navigation --}}
            <div class="bg-white dark:bg-gray-900 rounded-xl shadow p-6 space-y-4">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Pengaturan</h3>
                <ul class="space-y-2">
                    <li>
                     <button @click="tab = 'info'" 
                            :class="tab === 'info' ? 'bg-indigo-100 text-indigo-700 dark:bg-indigo-700/20 dark:text-indigo-300' : 'text-gray-600 dark:text-gray-300 hover:text-indigo-600'"
                            class="w-full text-left px-3 py-2 rounded-lg font-medium">
                            📄 Profile Info
                        </button>
                    </li>
                    <li>
                        <button @click="tab = 'threads'" 
                            :class="tab === 'threads' ? 'bg-indigo-100 text-indigo-700 dark:bg-indigo-700/20 dark:text-indigo-300' : 'text-gray-600 dark:text-gray-300 hover:text-indigo-600'"
                            class="w-full text-left px-3 py-2 rounded-lg font-medium">
                            📝 Thread Saya
                        </button>
                    </li>
                    <li>
                        <button @click="tab = 'password'" 
                            :class="tab === 'password' ? 'bg-indigo-100 text-indigo-700 dark:bg-indigo-700/20 dark:text-indigo-300' : 'text-gray-600 dark:text-gray-300 hover:text-indigo-600'"
                            class="w-full text-left px-3 py-2 rounded-lg font-medium">
                            🔑 Change Password
                        </button>
                    </li>
                    <li>
                        <button @click="tab = 'delete'" 
                            :class="tab === 'delete' ? 'bg-red-100 text-red-700 dark:bg-red-700/20 dark:text-red-300' : 'text-gray-600 dark:text-gray-300 hover:text-red-600'"
                            class="w-full text-left px-3 py-2 rounded-lg font-medium">
                            🗑️ Delete Account
                        </button>
                    </li>
                </ul>
            </div>

            {{-- Content --}}
            <div class="md:col-span-3 bg-white dark:bg-gray-900 rounded-xl shadow p-6">
                {{-- Thread User --}}
            <div x-show="tab === 'threads'" x-cloak>
                <h3 class="text-xl font-semibold mb-4">📌 Thread Kamu</h3>

                @if($threads->isEmpty())
                    <p class="text-gray-500">Belum ada thread yang kamu buat.</p>
                @else
                    <div class="space-y-4">
                        @foreach($threads as $thread)
                            <div class="p-4 border rounded-lg bg-white dark:bg-gray-800 shadow">
                                <h4 class="font-bold text-lg text-indigo-600">
                                    <a href="{{ route('forum.show', $thread) }}">
                                        {{ $thread->title }}
                                    </a>
                                </h4>
                                <p class="text-gray-600 dark:text-gray-300">
                                    {{ Str::limit($thread->body, 120) }}
                                </p>
                                <span class="text-sm text-gray-400">
                                    Diposting {{ $thread->created_at->diffForHumans() }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
                {{-- Profile Info --}}
                <div x-show="tab === 'info'">
                    @include('profile.partials.update-profile-information-form')
                </div>

                {{-- Change Password --}}
                <div x-show="tab === 'password'" x-cloak>
                    @include('profile.partials.update-password-form')
                </div>

                {{-- Delete Account --}}
                <div x-show="tab === 'delete'" x-cloak>
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
