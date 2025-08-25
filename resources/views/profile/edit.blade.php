{{-- resources/views/profile/edit.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            My Profile
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            {{-- Profile Card --}}
            <div class="bg-white dark:bg-gray-900 rounded-2xl shadow p-8 mb-8 flex items-center space-x-6">
                <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=6366F1&color=fff&size=128" 
                     class="h-24 w-24 rounded-full ring-4 ring-indigo-500 shadow-lg">

                <div>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white">
                        {{ Auth::user()->name }}
                    </h3>
                    <p class="text-gray-500 dark:text-gray-400">{{ Auth::user()->email }}</p>
                    <p class="text-sm text-gray-400 dark:text-gray-500">Member since {{ Auth::user()->created_at->format('F Y') }}</p>
                </div>
            </div>

            {{-- Tabs --}}
            <div x-data="{ tab: 'info' }" class="bg-white dark:bg-gray-900 rounded-2xl shadow">
                <div class="border-b flex space-x-6 px-6">
                    <button @click="tab = 'info'" 
                        :class="tab === 'info' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500'" 
                        class="py-4 border-b-2 font-medium">
                        Profile Info
                    </button>
                    <button @click="tab = 'password'" 
                        :class="tab === 'password' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500'" 
                        class="py-4 border-b-2 font-medium">
                        Change Password
                    </button>
                    <button @click="tab = 'delete'" 
                        :class="tab === 'delete' ? 'border-red-500 text-red-600' : 'border-transparent text-gray-500'" 
                        class="py-4 border-b-2 font-medium">
                        Delete Account
                    </button>
                </div>

                <div class="p-6">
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
    </div>
</x-app-layout>
