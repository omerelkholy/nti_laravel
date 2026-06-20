<x-layout title="Categories">
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-4xl font-bold">Categories</h1>

            <a href="{{ route('categories.create') }}" class="btn btn-primary">
                + New Category
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success mb-4">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="table table-zebra bg-base-200 rounded-box">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>{{ $category->id }}</td>
                            <td>{{ $category->name }}</td>
                            <td>{{ $category->description }}</td>
                            <td>
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('categories.show', $category) }}"
                                        class="btn btn-info btn-sm">
                                        View
                                    </a>

                                    <a href="{{ route('categories.edit', $category) }}"
                                        class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('categories.destroy', $category) }}"
                                        method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            onclick="return confirm('Delete this category?')"
                                            class="btn btn-error btn-sm">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-8">
                                No categories found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layout>