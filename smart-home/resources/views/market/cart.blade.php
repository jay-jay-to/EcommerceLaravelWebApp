@extends('layouts.app')

@section('content')
<div class="container">
    <h1>My Cart</h1>

    @if($items->isEmpty())
        <p>Your cart is empty.</p>
    @else
        <table class="cart-table">
            <thead>
                <tr><th>Product</th><th>Qty</th><th>Price</th><th>Total</th><th>Action</th></tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>₱{{ number_format($item->product->price,2) }}</td>
                    <td>₱{{ number_format($item->product->price * $item->quantity,2) }}</td>
                    <td>
                        <form action="{{ route('cart.delete', $item->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-red">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <h3>Total: ₱{{ number_format($total,2) }}</h3>

        <form action="{{ route('order.place') }}" method="POST" style="max-width:520px;">
            @csrf
            <input class="input-field" type="text" name="customer_name" placeholder="Your Name" required>
            <input class="input-field" type="text" name="address" placeholder="Address" required>
            <input class="input-field" type="text" name="contact_no" placeholder="Contact No." required>
            <button type="submit" class="btn btn-blue">Place Order</button>
        </form>
    @endif
</div>
@endsection
