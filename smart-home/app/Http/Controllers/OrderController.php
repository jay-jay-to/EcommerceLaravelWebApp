<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CartItem;

class OrderController extends Controller
{
    public function place(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string',
            'address' => 'required|string',
            'contact_no' => 'required|string',
        ]);

        $user = $request->user();
        $cartItems = $user->cartItems()->with('product')->get();

        if ($cartItems->isEmpty()) {
            return back()->withErrors(['cart' => 'Your cart is empty.']);
        }

        $totalItems = $cartItems->sum('quantity');
        $totalPrice = $cartItems->sum(fn($item) => $item->quantity * $item->product->price);

        $order = Order::create([
            'user_id' => $user->id,
            'customer_name' => $request->customer_name,
            'address' => $request->address,
            'contact_no' => $request->contact_no,
            'total_items' => $totalItems,
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        foreach ($cartItems as $ci) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $ci->product_id,
                'quantity' => $ci->quantity,
                'price' => $ci->product->price,
            ]);
        }

        // Clear cart
        $user->cartItems()->delete();

        return redirect()->route('orders.index')->with('success','Order placed successfully!');
    }

    public function index(Request $request)
    {
        $orders = $request->user()->orders()->with('items.product')->get();
        return view('market.orders', compact('orders'));
    }
}
