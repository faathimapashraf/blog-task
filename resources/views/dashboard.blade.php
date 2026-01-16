<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            {{-- Welcome card --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-8 text-gray-900 text-center">
                <h3 class="text-2xl font-bold mb-4">Welcome, {{ auth()->user()->name }}!</h3>
                <p class="mb-6">Click the button below to view the latest blogs.</p>

                <a href="{{ route('user.blogs.index') }}"
                   class="bg-blue-500 text-green px-6 py-3 rounded-lg text-lg hover:bg-blue-600 transition">
                    View Blogs
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
