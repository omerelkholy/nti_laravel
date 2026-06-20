<x-layout title="Products">

    <div class="p-6">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-4xl font-bold">Products</h1>

            <a href="{{ route('products.create') }}"
                class="btn btn-primary">
                + New Product
            </a>
        </div>

        <div class="overflow-x-auto bg-base-200 rounded-box shadow">

            <table class="table table-zebra">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Category</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th></th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($products as $product)

                    <tr>
                        <td>{{ $product->id }}</td>

                        <td>
                            {{ $product->category?->name }}
                        </td>

                        <td>{{ $product->name }}</td>

                        <td>
                            ${{ number_format($product->price, 2) }}
                        </td>

                        <td class="flex gap-2 justify-end">

                            <a href="{{ route('products.show', $product) }}"
                                class="btn btn-info btn-sm">
                                View
                            </a>

                            <a href="{{ route('products.edit', $product) }}"
                                class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('products.destroy', $product) }}"
                                method="POST">

                                @csrf
                                @method('DELETE')

                                <button
                                    class="btn btn-error btn-sm"
                                    onclick="return confirm('Delete product?')">
                                    Delete
                                </button>

                            </form>

                        </td>
                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</x-layout>