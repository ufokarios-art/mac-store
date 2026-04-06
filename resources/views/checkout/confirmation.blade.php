<x-app-layout>
    <div class="max-w-3xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl font-bold mb-6">Thank you — order placed</h1>

        <div class="bg-white p-6 rounded border">
            <p class="mb-4">Your order <span class="font-medium">#{{ $order->id }}</span> has been placed.</p>

            <div class="mb-4">
                <h3 class="font-medium">Shipping address</h3>
                <div class="text-sm text-gray-700">{{ $order->shipping_address }}</div>
            </div>

            <div>
                <h3 class="font-medium">Items</h3>
                <ul class="mt-2 space-y-2 text-sm">
                    @foreach($order->items as $item)
                        <li class="flex justify-between">
                            <span>{{ $item->product->name }} × {{ $item->quantity }}</span>
                            <span>${{ number_format($item->price * $item->quantity, 2) }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="mt-6 text-right font-medium">Total paid: ${{ number_format($order->total, 2) }}</div>
        </div>

        <div class="mt-6">
            <a href="{{ route('home') }}" class="underline">Continue shopping</a>
        </div>
    </div>
</x-app-layout>
<x-app-layout>
    <div class="max-w-7xl mx-auto py-12 text-center">
        <h1 class="text-3xl font-bold mb-4">Order Confirmed!</h1>
        <p class="mb-6">Thank you for your purchase. Your order #{{ $order->id }} has been placed.</p>
        <a href="{{ route('home') }}" class="bg-black text-white px-6 py-3 rounded">Continue Shopping</a>
    </div>
</x-app-layout>