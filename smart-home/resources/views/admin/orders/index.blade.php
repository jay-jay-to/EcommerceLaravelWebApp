<div class="overflow-hidden bg-gray-900 rounded">
  <table class="min-w-full divide-y divide-gray-700">
    <thead class="bg-gray-800">
      <tr>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase">Order#</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase">Customer</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase">Total</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase">Status</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase">Placed</th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase">Actions</th>
      </tr>
    </thead>
    <tbody class="bg-gray-900 divide-y divide-gray-700">
      @foreach($orders as $order)
        <tr>
          <td class="px-6 py-4 text-sm text-gray-200">#{{ $order->id }}</td>
          <td class="px-6 py-4 text-sm text-gray-200">{{ $order->user->name ?? 'Guest' }}</td>
          <td class="px-6 py-4 text-sm text-gray-200">₱{{ number_format($order->total_price, 2) }}</td>
          <td class="px-6 py-4 text-sm text-gray-200">{{ ucfirst($order->status) }}</td>
          <td class="px-6 py-4 text-sm text-gray-200">{{ $order->created_at->diffForHumans() }}</td>
          <td class="px-6 py-4 text-sm text-gray-200">
            <a href="{{ route('admin.orders.show', $order) }}" class="text-indigo-400 hover:text-indigo-300">View</a>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>

  <div class="p-4">
    {{ $orders->links() }}
  </div>
</div>
