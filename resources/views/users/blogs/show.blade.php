<x-app-layout>
    <div class="bg-gray-100 min-h-screen">

        {{-- Blog header with image --}}
        @if($blog->image)
        <div class="relative w-full h-80 md:h-96 overflow-hidden rounded-b-lg shadow-lg">
            <img src="{{ asset('storage/'.$blog->image) }}" alt="{{ $blog->title }}" class="w-full h-full object-cover object-center">
            <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center">
                <h1 class="text-3xl md:text-5xl text-white font-bold text-center px-4">{{ $blog->title }}</h1>
            </div>
        </div>
        @else
        <div class="bg-white shadow-lg rounded-lg p-6 mt-6">
            <h1 class="text-3xl md:text-5xl font-bold text-gray-800">{{ $blog->title }}</h1>
        </div>
        @endif

        {{-- Blog content --}}
        <div class="max-w-4xl mx-auto px-4 md:px-0 mt-8">
            <div class="bg-white shadow-lg rounded-lg p-8 prose prose-lg md:prose-xl text-gray-800">
                <p>{{ $blog->content }}</p>
            </div>

            {{-- Back button --}}
            <div class="mt-6">
                <a href="{{ route('user.blogs.index') }}" 
                   class="inline-block bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600 transition shadow">
                    ← Back to Blogs
                </a>
            </div>
        </div>

    </div>
</x-app-layout>
