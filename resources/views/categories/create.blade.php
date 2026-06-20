<x-layout title="Create Category">
    <div class="max-w-2xl mx-auto p-6">
        <div class="card bg-base-200 shadow-xl">
            <div class="card-body">
                <h1 class="card-title text-3xl mb-4">
                    Create Category
                </h1>

                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf

                    <div class="form-control mb-4">
                        <label class="label">
                            <span class="label-text">Name</span>
                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            class="input input-bordered w-full" />

                        <x-form.error name="name" />
                    </div>

                    <div class="form-control mb-6">
                        <label class="label">
                            <span class="label-text">Description</span>
                        </label>

                        <textarea
                            name="description"
                            rows="5"
                            class="textarea textarea-bordered w-full">{{ old('description') }}</textarea>

                        <x-form.error name="description" />
                    </div>

                    <div class="flex gap-3">
                        <button class="btn btn-primary">
                            Create Category
                        </button>

                        <a href="{{ route('categories.index') }}"
                            class="btn btn-ghost">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>