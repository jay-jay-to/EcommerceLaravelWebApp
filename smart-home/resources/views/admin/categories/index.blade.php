<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-200 leading-tight">Categories</h2>
  </x-slot>

  <div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div class="mb-4">
        <a href="{{ route('admin.categories.create') }}" class="btn btn-blue">Create Category</a>
      </div>

      <div class="bg-gray-900 rounded overflow-hidden">
        <table class="min-w-full divide-y divide-gray-700">
          <thead class="bg-gray-800">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase">ID</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase">Name</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase">Actions</th>
            </tr>
          </thead>
          <tbody class="bg-gray-900 divide-y divide-gray-700">
            @foreach($categories as $category)
              <tr>
                <td class="px-6 py-4 text-sm text-gray-200">{{ $category->id }}</td>
                <td class="px-6 py-4 text-sm text-gray-200">{{ $category->name }}</td>
                <td class="px-6 py-4 text-sm text-gray-200">
                  <a href="{{ route('admin.categories.edit', $category) }}" class="text-indigo-400">Edit</a>
                  <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" style="display:inline">@csrf @method('DELETE')<button class="text-red-400 ms-3">Delete</button></form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="mt-4">{{ $categories->links() }}</div>
    </div>
  </div>
</x-app-layout>
