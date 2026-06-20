<x-layout title="{{ $product->name }}">

    <div class="max-w-3xl mx-auto p-6">

        <div class="card bg-base-200 shadow-xl">

            <div class="card-body">

                <h1 class="text-4xl font-bold">
                    {{ $product->name }}
                </h1>

                <div class="badge badge-primary">
                    {{ $product->category->name }}
                </div>

                <div class="divider"></div>

                <p class="text-2xl font-bold">
                    ${{ number_format($product->price, 2) }}
                </p>

                <div class="mt-4 flex gap-3">

                    <a href="{{ route('products.edit', $product) }}"
                       class="btn btn-warning">
                        Edit
                    </a>

                    <a href="{{ route('products.index') }}"
                       class="btn btn-ghost">
                        Back
                    </a>

                </div>

            </div>

        </div>

    </div>

</x-layout>