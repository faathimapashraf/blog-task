<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Edit Blog
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto bg-white shadow rounded-lg p-6">

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="mb-4 bg-red-100 text-red-700 p-3 rounded">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                  enctype="multipart/form-data"
                  action="{{ route('admin.blogs.update', $blog) }}"
                  class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Title -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">
                        Blog Title
                    </label>
                    <input type="text" name="title"
                           value="{{ old('title', $blog->title) }}"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <!-- Content -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">
                        Content
                    </label>
                    <textarea name="content" rows="6"
                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('content', $blog->content) }}</textarea>
                </div>

                <!-- Existing Image -->
                @if($blog->image)
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Current Image</p>
                        <img src="{{ asset('storage/'.$blog->image) }}"
                             class="w-32 rounded shadow">
                    </div>
                @endif

                <!-- Upload New Image -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">
                        Change Image
                    </label>
                    <input type="file" name="image"
                           class="mt-1 block w-full text-sm text-gray-500
                                  file:mr-4 file:py-2 file:px-4
                                  file:rounded-md file:border-0
                                  file:text-sm file:font-semibold
                                  file:bg-indigo-50 file:text-indigo-700
                                  hover:file:bg-indigo-100">
                </div>

                <!-- Buttons -->
                <div class="flex justify-end gap-4">
                    <a href="{{ route('admin.blogs.index') }}"
                       class="px-4 py-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400">
                        Cancel
                    </a>

                    <button type="submit"
                            class="px-6 py-2 bg-green-600 text-green rounded hover:bg-green-700">
                        Update Blog
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
