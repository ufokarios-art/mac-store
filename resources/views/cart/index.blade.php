<x-app-layout>
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl font-bold mb-6">Your cart</h1>

        @if(session('success'))
            <div class="mb-4 text-green-600">{{ session('success') }}</div>
        @endif

        @if($cartItems->isEmpty())
            <div class="text-gray-600">Your cart is empty. <a href="{{ route('home') }}" class="underline">Continue shopping</a></div>
        @else
            <div class="grid grid-cols-1 gap-6">
                @foreach($cartItems as $item)
                    <div class="flex items-center space-x-4 bg-white p-4 rounded border">
                        <img src="{{ $item->product->image }}" class="w-16 h-16 object-cover rounded">
                            <a href="{{ route('product.show', $item->product->slug) }}" class="font-medium">{{ $item->product->name }}</a>
                            <div class="text-sm text-gray-500">${{ number_format($item->product->price, 2) }}</div>
                        </div>
                        <div class="w-40">
                            <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="w-20 border rounded px-2 py-1 text-sm mr-2" />
                                <button class="bg-gray-100 px-3 py-1 rounded text-sm">Update</button>
                            </form>
                        </div>
                        <div class="text-sm font-medium">${{ number_format($item->product->price * $item->quantity, 2) }}</div>
                        <div>
                            <form action="{{ route('cart.remove', $item) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 text-sm">Remove</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 flex justify-end">
                @php
                    $subtotal = $cartItems->sum(function($i){ return $i->product->price * $i->quantity; });
                @endphp
                <div class="text-right">
                    <div class="text-sm text-gray-500">Subtotal</div>
                    <div class="text-xl font-medium">${{ number_format($subtotal, 2) }}</div>
                    <div class="mt-4">
                        <a href="{{ route('checkout.index') }}" class="bg-black text-white px-6 py-2 rounded">Proceed to checkout</a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
<x-app-layout>
    <div class="max-w-7xl mx-auto py-12">
        <h1 class="text-2xl font-bold mb-6">Your Cart</h1>
        @if($cartItems->count())
            <div class="space-y-4">
                @foreach($cartItems as $item)
                    <div class="flex items-center justify-between border-b pb-4">
                        <div class="flex items-center gap-4">
                            <img src="{{ $item->product->image }}" class="w-16 h-16 object-cover rounded">
                                <h3 class="font-semibold">{{ $item->product->name }}</h3>
                                <p>${{ number_format($item->product->price, 2) }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <form action="{{ route('cart.update', $item) }}" method="POST">
                                @csrf @method('PATCH')
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="w-16 border rounded px-2 py-1">
                                <button type="submit" class="text-blue-600">Update</button>
                            </form>
                            <form action="{{ route('cart.remove', $item) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600">Remove</button>
                            </form>
                        </div>
                    </div>
                @endforeach
                <div class="mt-6">
                    <a href="{{ route('checkout.index') }}" class="bg-black text-white px-6 py-3 rounded">Proceed to Checkout</a>
                </div>
            </div>
        @else
            <p>Your cart is empty.</p>
        @endif
    </div>
</x-app-layout>