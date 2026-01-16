<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('All Blogs') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($blogs as $blog)
                    <div class="bg-white border rounded-lg shadow hover:shadow-lg transition overflow-hidden">
                        @if($blog->image)
                            <img src="{{ asset('storage/'.$blog->image) }}" alt="{{ $blog->title }}" class="w-full h-48 object-cover">
                        @endif
                        <div class="p-4">
                            <h4 class="font-semibold text-xl mb-2">{{ $blog->title }}</h4>
                            <p class="text-gray-700 mb-4">{{ Str::limit($blog->content, 120) }}</p>
                            <a href="{{ route('user.blogs.show', $blog->id) }}" class="inline-block bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">
                                Read More
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-600 col-span-3">No blogs available at the moment.</p>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
