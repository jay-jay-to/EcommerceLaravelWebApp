@extends('layouts.app')

@section('content')
<div class="container">
    <h1>My Orders</h1>

    @forelse($orders as $order)
        <div class="card">
            <h3>Order #{{ $order->id }} — {{ $order->status }}</h3>
            <p>Items: {{ $order->total_items }} — Total: ₱{{ number_format($order->total_price,2) }}</p>
            <ul>
                @foreach($order->items as $it)
                    <li>{{ $it->product->name }} x {{ $it->quantity }} — ₱{{ number_format($it->price,2) }}</li>
                @endforeach
            </ul>
        </div>
    @empty
        <p>No orders found.</p>
    @endforelse
</div>
@endsection
