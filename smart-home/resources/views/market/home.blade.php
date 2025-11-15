@extends('layouts.app')

@section('content')
<div class="products-page">
    <h1 class="page-title">Smart Home Devices</h1>

    <div class="products-grid">
        @foreach ($products as $product)
            <div class="product-card">
                @php
                    $publicImage = null;

                    // 1) If product has an explicit image filename saved, prefer public/images/{filename}
                    if (!empty($product->image)) {
                        $candidate = public_path('images/'.basename($product->image));
                        if (file_exists($candidate)) {
                            $publicImage = asset('images/'.basename($product->image));
                        }
                    }

                    // 2) Quick name-based mapping for common demo images (led, camera, sensor)
                    if (!$publicImage) {
                        $lower = \Illuminate\Support\Str::lower($product->name);
                        if (\Illuminate\Support\Str::contains($lower, ['bulb', 'led'])) {
                            $candidate = public_path('images/led.png');
                            if (file_exists($candidate)) {
                                $publicImage = asset('images/led.png');
                            }
                        } elseif (\Illuminate\Support\Str::contains($lower, 'camera')) {
                            $candidate = public_path('images/camera.png');
                            if (file_exists($candidate)) {
                                $publicImage = asset('images/camera.png');
                            }
                        } elseif (\Illuminate\Support\Str::contains($lower, ['sensor','door'])) {
                            $candidate = public_path('images/sensor.png');
                            if (file_exists($candidate)) {
                                $publicImage = asset('images/sensor.png');
                            }
                        }
                    }

                    // 3) Try slug-based filenames (e.g. 'led.png', 'camera.png', 'sensor.png')
                    if (!$publicImage) {
                        $slug = \Illuminate\Support\Str::slug($product->name);
                        foreach (['png','jpg','jpeg','webp'] as $ext) {
                            $candidate = public_path("images/{$slug}.{$ext}");
                            if (file_exists($candidate)) {
                                $publicImage = asset("images/{$slug}.{$ext}");
                                break;
                            }
                        }
                    }

                    // 3) Fallback to a generic placeholder
                    $imgSrc = $publicImage ?? 'https://via.placeholder.com/300x180?text=Device';
                @endphp

                <img src="{{ $imgSrc }}" alt="{{ $product->name }}" class="product-img">

                <div class="product-name">{{ $product->name }}</div>
                <p class="product-description">{{ $product->description }}</p>
                <p class="product-price">₱{{ number_format($product->price, 2) }}</p>

                <div class="product-actions" style="display:flex;gap:10px;justify-content:center;margin-top:12px;">
                    <form action="{{ route('cart.add', $product->id) }}" method="POST" style="display:inline;">
                        @csrf
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="btn btn-blue">Add to Cart</button>
                    </form>

                    <button type="button" class="btn btn-blue order-now-btn"
                        data-id="{{ $product->id }}"
                        data-name="{{ $product->name }}"
                        data-price="{{ $product->price }}">
                        Order Now
                    </button>
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Modal -->
<div id="orderModal" class="modal">
    <div class="modal-content">
        <button type="button" class="close" aria-label="Close modal">&times;</button>
        <h2>Order Now</h2>

        <form id="orderForm" action="{{ route('order.place') }}" method="POST">
            @csrf
            <input type="hidden" name="product_id" id="modalProductId">

            <label for="productName">Product</label>
            <input class="input-field" type="text" id="productName" readonly aria-readonly="true">

            <label for="productPrice">Price</label>
            <input class="input-field" type="text" id="productPrice" readonly aria-readonly="true">

            <label for="quantity">Quantity</label>
            <input class="input-field" type="number" name="quantity" id="quantity" min="1" value="1" required>

            <label for="customer_name">Your Name</label>
            <input class="input-field" type="text" name="customer_name" id="customer_name" required>

            <label for="address">Address</label>
            <textarea class="input-field" name="address" id="address" required></textarea>

            <label for="contact_no">Contact No</label>
            <input class="input-field" type="text" name="contact_no" id="contact_no" required>

            <button type="submit" class="btn btn-blue">Confirm Order</button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('orderModal');
    const closeBtn = modal.querySelector('.close');
    const orderBtns = document.querySelectorAll('.order-now-btn');

    orderBtns.forEach(btn => {
            btn.addEventListener('click', () => {
            modal.style.display = 'block';
            document.getElementById('modalProductId').value = btn.dataset.id;
            document.getElementById('productName').value = btn.dataset.name;
            document.getElementById('productPrice').value = '₱' + parseFloat(btn.dataset.price).toFixed(2);
        });
    });

    closeBtn.addEventListener('click', () => modal.style.display = 'none');
    window.addEventListener('click', e => { if (e.target === modal) modal.style.display = 'none'; });
});
</script>
@endsection
