<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl text-gray-200 leading-tight">Edit Product</h2></x-slot>

  <div class="py-6">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
      <form method="POST" action="{{ route('admin.products.update', $product) }}">
        @csrf
        @method('PUT')
        <div class="card">
          <label class="text-sm text-gray-400">Name</label>
          <input name="name" class="input-field" value="{{ $product->name }}" required>

          <label class="text-sm text-gray-400 mt-2">Price</label>
          <input name="price" class="input-field" value="{{ $product->price }}" required>

          <label class="text-sm text-gray-400 mt-2">Description</label>
          <textarea name="description" class="input-field">{{ $product->description }}</textarea>

          <div class="mt-4">
            <button class="btn btn-blue">Save</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</x-app-layout>
