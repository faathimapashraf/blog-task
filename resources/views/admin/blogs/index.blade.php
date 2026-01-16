<x-app-layout>
    <div class="p-6">
        <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary">Add Blog</a>

        <table class="mt-4 w-full">
            <tr>
                <th>Title</th>
                <th>Image</th>
                <th>Created</th>
                <th>Action</th>
            </tr>
            @foreach($blogs as $blog)
            <tr>
                <td>{{ $blog->title }}</td>
                <td>
                    @if($blog->image)
                        <img src="{{ asset('storage/'.$blog->image) }}" width="60">
                    @endif
                </td>
                <td>{{ $blog->created_at->format('d M Y') }}</td>
                <td>
                    <a href="{{ route('admin.blogs.edit',$blog) }}">Edit</a>
                    <form action="{{ route('admin.blogs.destroy',$blog) }}" method="POST">
                        @csrf @method('DELETE')
                        <button>Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
</x-app-layout>
