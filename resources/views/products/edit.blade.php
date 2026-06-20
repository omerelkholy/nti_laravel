<x-layout title="Create Product">

    <div class="max-w-2xl mx-auto p-6">

        <div class="card bg-base-200 shadow-xl">

            <div class="card-body">

                <h2 class="card-title text-3xl">
                    Create Product
                </h2>

                <form action="{{ route('products.update', $product) }}"
                    method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-4">

                        <label class="label">
                            Category
                        </label>

                        <select
                            name="category_id"
                            class="select select-bordered w-full">

                            <option
                                value="{{ $product->category->id }}"
                                @selected($product->category_id == $product->category->id)>
                                {{ $product->category->name }}
                            </option>

                            @foreach($categories as $category)

                            <option value="{{ $category->id }}">
                                {{ $category->name }}
                            </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="mb-4">

                        <label class="label">
                            Product Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="input input-bordered w-full" value="{{ $product->name }}">

                    </div>

                    <div class="mb-6">

                        <label class="label">
                            Price
                        </label>

                        <input
                            type="number"
                            step="0.01"
                            name="price"
                            class="input input-bordered w-full" value="{{ $product->price }}">

                    </div>

                    <button class="btn btn-primary">
                        Edit Product
                    </button>

                </form>

            </div>

        </div>

    </div>

</x-layout>