{{-- Sidebar Component --}}
<div class="fixed top-0 left-0 h-full w-[280px] bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 flex flex-col z-30">
    {{-- Header/Logo --}}
    <div class="flex items-center justify-center h-16 border-b border-gray-200 dark:border-gray-700 shrink-0 px-4">
        <a href="{{ route('dashboard') }}" 
        class="flex items-center text-2xl font-bold text-gray-800 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 transition-colors duration-200">
<span class="mr-2">
    <img src="{{ asset('images/Gambar Logo forum baru.png') }}" alt="Mozi Logo" class="w-20 h-20 inline">
</span>



        </a>
    </div>


    {{-- Navigation Menu --}}
    <nav class="flex-grow p-4 space-y-2 overflow-y-auto">
       {{-- Dashboard --}}
        @if(in_array(Auth::user()->role, ['owner', 'vip']))
            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="flex items-center px-3 py-2 rounded-lg transition-colors duration-200">
                <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                    </path>
                </svg>
                <span>Dashboard</span>
            </x-nav-link>
        @endif


        {{-- Forum --}}
        <x-nav-link :href="route('forum.index')" :active="request()->routeIs('forum.index*')" class="flex items-center px-3 py-2 rounded-lg transition-colors duration-200">
            <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
            </svg>
            <span>Forum</span>
        </x-nav-link>

          {{-- Kategori - hanya untuk Owner & VIP --}}
        @if(in_array(Auth::user()->role, ['owner', 'vip']))
            <x-nav-link :href="route('categories.index')" :active="request()->routeIs('categories*')" class="flex items-center px-3 py-2 rounded-lg transition-colors duration-200">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                </svg>
                <span>Kategori</span>
            </x-nav-link>
        @endif

        {{-- Message (semua user login bisa lihat) --}}
<x-nav-link :href="route('chat.index')" :active="request()->routeIs('chat.*')">
    💬 <span>Pesan</span>
</x-nav-link>



{{-- Notifikasi --}}
        @php
            $unreadCount = Auth::user()->unreadNotifications->count();
        @endphp

        <x-nav-link :href="route('notifications.index')" 
            :active="request()->routeIs('notifications*')" 
            id="notif-nav-link"
            data-unread-url="{{ route('notifications.unread-count') }}"
            class="flex items-center px-3 py-2 rounded-lg transition-colors duration-200 relative">

            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
            </svg>
            <span>Notifikasi</span>

            {{-- Badge jumlah notifikasi belum dibaca — auto update tiap 5 detik via JS --}}
            <span id="notif-badge"
                class="absolute top-1 right-2 bg-red-600 text-white text-xs font-bold px-2 py-0.5 rounded-full {{ $unreadCount > 0 ? '' : 'hidden' }}">
                {{ $unreadCount }}
            </span>
        </x-nav-link>

    </nav>

     <div class="p-4 border-t border-gray-200 dark:border-gray-700 shrink-0">
        <div x-data="{ open: false }" class="relative">
            <!-- Dropdown Trigger -->
            <button @click="open = !open" class="w-full flex items-center text-left p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-200 group">
            <img src="{{ Auth::user()->avatar 
                    ? asset('storage/' . Auth::user()->avatar) 
                    : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=6366F1&color=fff&size=128' }}" 
                alt="{{ Auth::user()->name }}" 
                class="w-10 h-10 rounded-full mr-3 shrink-0 ring-2 ring-gray-300 dark:ring-gray-600 group-hover:ring-indigo-500 transition-all">
                <div class="flex-grow overflow-hidden">
                    <div class="font-bold text-sm text-gray-800 dark:text-white truncate">{{ Auth::user()->name }}</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ Auth::user()->email }}</div>
                </div>
                <svg :class="{'rotate-180': open}" class="fill-current h-4 w-4 text-gray-500 dark:text-gray-400 shrink-0 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-transform" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                </svg>
            </button>

            <!-- Dropdown Menu -->
            <div x-show="open" 
                 @click.away="open = false"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-75"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="absolute left-0 bottom-full mb-2 w-48 rounded-md shadow-lg bg-white dark:bg-gray-800 ring-1 ring-black ring-opacity-5 focus:outline-none z-50">
                <div class="py-1">
                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                        {{ __('Profile') }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100 dark:hover:bg-gray-700">
                            {{ __('Log Out') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>