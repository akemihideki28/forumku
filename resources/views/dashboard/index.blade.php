<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="p-6">
        <p>Total Threads: {{ $threads ?? 0 }}</p>
        <p>Total Categories: {{ $categories ?? 0 }}</p>
        <p>Total Users: {{ $users ?? 0 }}</p>
    </div>
</x-app-layout>
