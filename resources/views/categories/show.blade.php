<x-layout title="{{ $category->name }}">
    <div class="max-w-3xl mx-auto p-6">
        <div class="card bg-base-200 shadow-xl">
            <div class="card-body">
                <div class="flex justify-between items-start">
                    <div>
                        <h1 class="text-4xl font-bold">
                            {{ $category->name }}
                        </h1>

                        <div class="badge badge-primary mt-2">
                            Category #{{ $category->id }}
                        </div>
                    </div>

                    <a href="{{ route('categories.edit', $category) }}"
                        class="btn btn-warning">
                        Edit
                    </a>
                </div>

                <div class="divider"></div>

                <h2 class="text-xl font-semibold">
                    Description
                </h2>

                <p class="opacity-80">
                    {{ $category->description ?: 'No description provided.' }}
                </p>

                <div class="divider"></div>

                <div class="flex gap-3">
                    <a href="{{ route('categories.index') }}"
                        class="btn btn-primary">
                        Back
                    </a>

                    <form action="{{ route('categories.destroy', $category) }}"
                        method="POST">
                        @csrf
                        @method('DELETE')

                        <button
                            onclick="return confirm('Delete this category?')"
                            class="btn btn-error">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layout>