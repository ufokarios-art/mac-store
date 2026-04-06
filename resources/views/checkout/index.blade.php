<x-app-layout>
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl font-bold mb-8">Checkout</h1>

        <form method="POST" action="{{ route('checkout.store') }}" x-data="{ paymentMethod: 'visa' }">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left Column: Address, Shipping, Payment -->
                <div class="lg:col-span-2 space-y-8">
                    <!-- Address Section -->
                    <div class="border rounded-lg p-6">
                        <h2 class="text-xl font-semibold mb-4">Shipping Address</h2>
                        <div class="space-y-4">
                            <div>
                                <label for="address_line1" class="block text-sm font-medium text-gray-700 mb-1">Address Line 1 *</label>
                                <input type="text" name="address_line1" id="address_line1" required class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-black focus:border-black">
                                <p class="mt-1 text-xs text-gray-500">House number and Street</p>
                            </div>
                            <div>
                                <label for="address_line2" class="block text-sm font-medium text-gray-700 mb-1">Address Line 2</label>
                                <input type="text" name="address_line2" id="address_line2" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-black focus:border-black">
                                <p class="mt-1 text-xs text-gray-500">Zone, Apartment, Suite, Floor etc.</p>
                            </div>
                            <div>
                                <label for="city" class="block text-sm font-medium text-gray-700 mb-1">City / Suburb *</label>
                                <select name="city" id="city" required class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-black focus:border-black">
                                    <option value="">Select City</option>
                                    <option value="Cairo">Cairo</option>
                                    <option value="Alexandria">Alexandria</option>
                                    <option value="Giza">Giza</option>
                                    <!-- add more -->
                                </select>
                            </div>
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Mobile Phone *</label>
                                <div class="flex">
                                    <span class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-gray-50 text-gray-500">+20</span>
                                    <input type="tel" name="phone" id="phone" required class="block w-full border-gray-300 rounded-r-md shadow-sm focus:ring-black focus:border-black">
                                </div>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" id="marketing" name="marketing" class="rounded border-gray-300 text-black focus:ring-black">
                                <label for="marketing" class="ml-2 block text-sm text-gray-700">I agree to receive information, special offers and promotions from adidas</label>
                            </div>
                        </div>
                    </div>

                    <!-- Shipping Method -->
                    <div class="border rounded-lg p-6">
                        <h2 class="text-xl font-semibold mb-4">SHIPPING METHOD</h2>
                        <div class="space-y-4">
                            <label class="flex items-start space-x-3">
                                <input type="radio" name="shipping_method" value="standard" checked class="mt-1 text-black focus:ring-black">
                                <div>
                                    <p class="font-medium">Free</p>
                                    <p class="text-sm text-gray-500">Cash on delivery supported</p>
                                    <p class="text-sm text-gray-500">Standard Shipping<br>Greater Cairo: Next day delivery on Sat – Thurs (Pre-paid)<br>Standard Delivery: 3-5 business days</p>
                                </div>
                            </label>
                            <!-- Other shipping methods could be added here -->
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="border rounded-lg p-6">
                        <h2 class="text-xl font-semibold mb-4">PAYMENT</h2>
                        <p class="text-sm text-gray-600 mb-4">Please choose your payment method</p>
                        <div class="space-y-4">
                            <label class="flex items-center space-x-3">
                                <input type="radio" name="payment_method" value="visa" x-model="paymentMethod" class="text-black focus:ring-black">
                                <span class="font-medium">VISA</span>
                            </label>
                            <label class="flex items-center space-x-3">
                                <input type="radio" name="payment_method" value="paypal" x-model="paymentMethod" class="text-black focus:ring-black">
                                <span class="font-medium">PayPal</span>
                            </label>
                            <label class="flex items-center space-x-3">
                                <input type="radio" name="payment_method" value="cash_on_delivery" x-model="paymentMethod" class="text-black focus:ring-black">
                                <span class="font-medium">CASH ON DELIVERY</span>
                            </label>
                            <!-- valo placeholder -->
                            <label class="flex items-center space-x-3">
                                <input type="radio" name="payment_method" value="valo" disabled class="text-black focus:ring-black">
                                <span class="font-medium">valo*</span>
                            </label>

                            <!-- Card Details (only for VISA) -->
                            <div x-show="paymentMethod === 'visa'" x-cloak class="mt-6 p-4 border rounded-md bg-gray-50">
                                <div class="mb-4">
                                    <label for="card_number" class="block text-sm font-medium text-gray-700">Card number *</label>
                                    <input type="text" id="card_number" name="card_number" placeholder="1234 5678 9012 3456" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-black focus:border-black">
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label for="expiry" class="block text-sm font-medium text-gray-700">Expiry date *</label>
                                        <input type="text" id="expiry" name="expiry" placeholder="MM/YY" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-black focus:border-black">
                                    </div>
                                    <div>
                                        <label for="cvv" class="block text-sm font-medium text-gray-700">Security code *</label>
                                        <input type="text" id="cvv" name="cvv" placeholder="123" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-black focus:border-black">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Terms & Pay Button -->
                        <div class="mt-6">
                            <button type="submit" class="w-full bg-black text-white py-3 rounded-md font-medium hover:bg-gray-800 transition">
                                PAY AND PLACE ORDER
                            </button>
                            <p class="mt-4 text-xs text-gray-500 text-center">
                                By clicking Pay and Place Order, you agree to purchase your item(s) from Crossborder Solutions Ltd as merchant of record for this transaction, on Crossborder Solutions Ltd’s Terms of Sale and Privacy Policy. Crossborder Solutions Ltd is an international fulfilment service provider to Adidas Egypt.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Order Summary -->
                <div class="lg:col-span-1">
                    <div class="border rounded-lg p-6 sticky top-24">
                        <h2 class="text-xl font-semibold mb-4">BILLING SUMMARY</h2>

                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span>ITEMS TOTAL</span>
                                <span>EGP {{ number_format($subtotal, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-green-600">
                                <span>DISCOUNTS & PROMOTIONS</span>
                                <span>EGP -{{ number_format($discount, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>SHIPPING</span>
                                <span>EGP {{ number_format($shipping, 2) }}</span>
                            </div>
                            <div class="border-t pt-2 mt-2 font-bold flex justify-between">
                                <span>TOTAL FOR YOUR ORDER</span>
                                <span>EGP {{ number_format($total, 2) }}</span>
                            </div>
                        </div>

                        <div class="mt-6">
                            <label for="promo" class="block text-sm font-medium text-gray-700">PROMO CODE</label>
                            <div class="flex mt-1">
                                <input type="text" id="promo" name="promo_code" class="block w-full border-gray-300 rounded-l-md shadow-sm focus:ring-black focus:border-black">
                                <button type="button" class="px-4 py-2 bg-gray-200 border border-l-0 border-gray-300 rounded-r-md text-sm font-medium text-gray-700 hover:bg-gray-300">Apply</button>
                            </div>
                        </div>

                        <!-- Optional: List of cart items for reference -->
                        <div class="mt-6 space-y-3">
                            @foreach($cartItems as $item)
                                <div class="flex justify-between text-sm">
                                    <span>{{ $item->product->name }} (x{{ $item->quantity }})</span>
                                    <span>EGP {{ number_format($item->product->price * $item->quantity, 2) }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>