<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Admin Dashboard
        </h2>
    </x-slot>

    <div class="p-6 space-y-4">

        <p class="text-lg">
            Welcome, {{ auth()->user()->name }}
        </p>

        <!-- ACTION BUTTONS -->
        <div class="flex gap-4">
            <a href="{{ route('admin.blogs.create') }}"
               class="px-4 py-2 bg-blue-600 text-black rounded">
                ➕ Create Blog
            </a>

            <a href="{{ route('admin.blogs.index') }}"
               class="px-4 py-2 bg-green-600 text-black rounded">
                📄 View Blogs
            </a>
        </div>

    </div>
</x-app-layout>
