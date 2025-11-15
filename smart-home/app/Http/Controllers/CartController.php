<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CartItem;
use App\Models\Product;

class CartController extends Controller
{
    public function add(Request $request, Product $product)
    {
        $request->validate(['quantity' => 'nullable|integer|min:1']);
        $user = $request->user();

        $item = CartItem::firstOrCreate(
            ['user_id' => $user->id, 'product_id' => $product->id],
            ['quantity' => 0]
        );

        $item->quantity += $request->input('quantity', 1);
        $item->save();

        return back()->with('success', 'Added to cart');
    }

    public function index(Request $request)
    {
        $items = $request->user()->cartItems()->with('product')->get();
        $total = $items->sum(fn($i) => $i->quantity * $i->product->price);
        return view('market.cart', compact('items','total'));
    }

    public function delete(Request $request, CartItem $item)
    {
        if ($item->user_id !== $request->user()->id) abort(403);
        $item->delete();
        return back()->with('success', 'Item removed');
    }
}
