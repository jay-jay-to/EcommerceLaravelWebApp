<x-app-layout>
  <x-slot name="header"><h2 class="font-semibold text-xl text-gray-200 leading-tight">Create Product</h2></x-slot>

  <div class="py-6">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
      <form method="POST" action="{{ route('admin.products.store') }}">
        @csrf
        <div class="card">
          <label class="text-sm text-gray-400">Name</label>
          <input name="name" class="input-field" required>

          <label class="text-sm text-gray-400 mt-2">Price</label>
          <input name="price" class="input-field" required>

          <label class="text-sm text-gray-400 mt-2">Description</label>
          <textarea name="description" class="input-field"></textarea>

          <div class="mt-4">
            <button class="btn btn-blue">Create</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</x-app-layout>
