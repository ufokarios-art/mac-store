<x-app-layout>
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <div class="bg-gray-100 rounded-lg overflow-hidden">
                    <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full rounded-lg">
                </div>
            </div>

            <div>
                <h1 class="text-2xl font-bold mb-2">{{ $product->name }}</h1>
                <p class="text-gray-500 mb-4 text-sm">{{ $product->category->name ?? '' }}</p>
                <p class="text-2xl font-semibold mb-4">${{ number_format($product->price, 2) }}</p>

                <div class="prose max-w-none text-gray-700 mb-6">{!! nl2br(e($product->description ?? 'No description available.')) !!}</div>

                @auth
                    <form action="{{ route('cart.add', $product) }}" method="POST">
                        @csrf
                        <div class="flex items-center space-x-2 mb-4">
                            <label class="text-sm">Quantity</label>
                            <input type="number" name="quantity" value="1" min="1" class="w-20 border rounded px-2 py-1 text-sm" />
                        </div>
                        <button type="submit" class="bg-black text-white px-6 py-2 rounded font-medium">Add to cart</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="inline-block bg-black text-white px-6 py-2 rounded">Sign in to buy</a>
                @endauth

            </div>
        </div>
    </div>
</x-app-layout>
<x-app-layout>
    <div class="max-w-7xl mx-auto py-12 flex flex-col md:flex-row gap-8">
        <div class="md:w-1/2">
            <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full rounded-lg">
        </div>
        <div class="md:w-1/2">
            <h1 class="text-3xl font-bold">{{ $product->name }}</h1>
            <p class="text-gray-600 mt-2">${{ number_format($product->price, 2) }}</p>
            <p class="mt-4">{{ $product->description }}</p>
            <form action="{{ route('cart.add', $product) }}" method="POST" class="mt-6">
                @csrf
                <button type="submit" class="bg-black text-white px-6 py-3 rounded-lg hover:bg-gray-800">Add to Cart</button>
            </form>
        </div>
    </div>
</x-app-layout>