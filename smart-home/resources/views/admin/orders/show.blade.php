<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-200 leading-tight">Order #{{ $order->id }}</h2>
  </x-slot>

  <div class="py-6">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-gray-900 p-6 rounded shadow">
        <div class="mb-4 text-gray-200">Customer: {{ $order->user->name ?? 'Guest' }}</div>
        <div class="mb-4 text-gray-200">Total: ₱{{ number_format($order->total_price, 2) }}</div>
        <div class="mb-4 text-gray-200">Status: {{ ucfirst($order->status) }}</div>

        <form method="POST" action="{{ route('admin.orders.updateStatus', $order) }}">
          @csrf
          @method('PATCH')

          <label class="block text-sm text-gray-400">Update Status</label>
          <select name="status" class="input-field mt-2">
            <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Processing</option>
            <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Completed</option>
            <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Shipped</option>
            <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
          </select>

          <div class="mt-4">
            <button class="btn btn-blue">Update</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</x-app-layout>
