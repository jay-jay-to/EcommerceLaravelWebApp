<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="dashboard-hero">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="page-title">Welcome to SmartHome Admin</h1>
                        <p class="text-sm" style="color:var(--muted);">A lightweight admin overview for your SmartHome store — quick stats, shortcuts, and recent activity.</p>
                    </div>
                    <div style="display:flex;gap:10px;align-items:center;">
                        <a href="{{ route('home') }}" class="btn btn-blue">View Store</a>
                        <a href="{{ route('cart.index') }}" class="btn btn-green">Open Cart</a>
                    </div>
                </div>
            </div>

            <div class="grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:18px;margin-top:20px;">
                <div class="card">
                    <h3 style="color:var(--primary);margin:0 0 8px 0;">Products</h3>
                    <p style="font-size:1.6rem;font-weight:700;color:var(--accent);">{{ $products_count ?? '—' }}</p>
                    <p class="text-sm" style="color:var(--muted);">Total products listed in the store.</p>
                </div>

                <div class="card">
                    <h3 style="color:var(--primary);margin:0 0 8px 0;">Orders</h3>
                    <p style="font-size:1.6rem;font-weight:700;color:var(--accent);">{{ $orders_count ?? '—' }}</p>
                    <p class="text-sm" style="color:var(--muted);">Orders placed by customers.</p>
                </div>

                <div class="card">
                    <h3 style="color:var(--primary);margin:0 0 8px 0;">Users</h3>
                    <p style="font-size:1.6rem;font-weight:700;color:var(--accent);">{{ $users_count ?? '—' }}</p>
                    <p class="text-sm" style="color:var(--muted);">Registered users on the site.</p>
                </div>
            </div>

            <div style="margin-top:22px;display:grid;grid-template-columns:2fr 1fr;gap:18px;">
                <div class="card">
                    <h3 style="color:var(--primary);margin-top:0;">About this website</h3>
                    <p style="color:var(--muted);line-height:1.6;">SmartHome is an e-commerce demo that showcases connected home devices — products, cart and order flows are included. Use the sidebar to browse products, view orders, and manage your account. The storefront uses a modern gray/black theme for a professional UI.</p>

                    <ul style="margin-top:12px;color:var(--muted);">
                        <li>Products: Items available for purchase with features stored as JSON arrays.</li>
                        <li>Cart: Add items and proceed to create orders.</li>
                        <li>Orders: Simple order persistence with order items and totals.</li>
                    </ul>
                </div>

                <div class="card">
                    <h3 style="color:var(--primary);margin-top:0;">Quick Actions</h3>
                    <div style="display:flex;flex-direction:column;gap:10px;margin-top:12px;">
                        <a href="{{ route('home') }}" class="btn btn-blue">Browse Products</a>
                        <a href="{{ route('cart.index') }}" class="btn btn-green">View Cart</a>
                        <a href="{{ route('orders.index') }}" class="btn btn-red">My Orders</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
