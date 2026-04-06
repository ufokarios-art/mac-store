<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $cart = $user->cart;
        $cartItems = $cart ? $cart->items()->with('product')->get() : collect();

        if ($cartItems->isEmpty()) {
            return redirect()->route('home')->with('error', 'Your cart is empty.');
        }

        $subtotal = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);
        $discount = 0; // Placeholder for future promo code
        $shipping = 0; // Placeholder – can be calculated based on shipping method
        $total = $subtotal - $discount + $shipping;

        return view('checkout.index', compact('cartItems', 'subtotal', 'discount', 'shipping', 'total'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $cart = $user->cart;

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('home')->with('error', 'Your cart is empty.');
        }

        $request->validate([
            'address_line1' => 'required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'city' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'shipping_method' => 'required|string|in:standard',
            'payment_method' => 'required|string|in:visa,paypal,cash_on_delivery',
            // For Visa, we'd normally validate card details, but we'll skip for demo
        ]);

        // Calculate totals (same as index)
        $subtotal = $cart->items->sum(fn($item) => $item->product->price * $item->quantity);
        $discount = 0; // promo code later
        $shipping = 0; // could be dynamic
        $total = $subtotal - $discount + $shipping;

        // Create order
        $order = Order::create([
            'user_id' => $user->id,
            'status' => 'pending',
            'total' => $total,
            'shipping_address' => $request->address_line1 . ' ' . $request->address_line2, // keep old column for compatibility
            'address_line1' => $request->address_line1,
            'address_line2' => $request->address_line2,
            'city' => $request->city,
            'phone' => $request->phone,
            'shipping_method' => $request->shipping_method,
            'payment_method' => $request->payment_method,
        ]);

        // Create order items
        foreach ($cart->items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->product->price,
            ]);
        }

        // Clear cart
        $cart->items()->delete();

        // For VISA/PayPal, you would integrate payment gateway here. We'll simulate success.
        return redirect()->route('checkout.confirmation', $order)->with('success', 'Order placed successfully!');
    }

    public function confirmation(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }
        return view('checkout.confirmation', compact('order'));
    }
}