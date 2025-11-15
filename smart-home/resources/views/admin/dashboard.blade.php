<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-200 leading-tight">
      {{ __('Admin Dashboard') }}
    </h2>
  </x-slot>

  <div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="p-6 bg-gray-900 rounded shadow">
          <div class="text-sm text-gray-400">Total Orders</div>
          <div class="text-2xl text-gray-100">{{ $totalOrders }}</div>
        </div>
        <div class="p-6 bg-gray-900 rounded shadow">
          <div class="text-sm text-gray-400">Total Products</div>
          <div class="text-2xl text-gray-100">{{ $totalProducts }}</div>
        </div>
        <div class="p-6 bg-gray-900 rounded shadow">
          <div class="text-sm text-gray-400">Customers</div>
          <div class="text-2xl text-gray-100">{{ $totalCustomers }}</div>
        </div>
        <div class="p-6 bg-gray-900 rounded shadow">
          <div class="text-sm text-gray-400">Revenue</div>
          <div class="text-2xl text-gray-100">₱{{ number_format($totalRevenue, 2) }}</div>
        </div>
      </div>

      <div class="mt-8 bg-gray-900 p-6 rounded shadow">
        <h3 class="text-lg text-gray-100 mb-4">Recent Orders</h3>
        @include('admin.orders.index')
      </div>
    </div>
  </div>
</x-app-layout>
