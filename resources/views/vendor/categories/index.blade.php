<x-app-layout>
    <div class="max-w-xl mx-auto py-8">
        <h1 class="text-2xl font-bold mb-6">Menu Categories</h1>

        <!-- Add Category Form -->
        <form action="{{ route('vendor.categories.store') }}" method="POST" class="mb-6">
            @csrf
            <div class="flex gap-2">
                <input
                    type="text"
                    name="name"
                    placeholder="Category name (e.g. Rice, Drinks)"
                    class="flex-1 border rounded p-2"
                    required
                >
                <button
                    type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Add
                </button>
            </div>
        </form>

        <!-- Category List -->
        <ul class="border rounded divide-y">
    @if ($categories->count() > 0)
        @foreach ($categories as $category)
            <li class="p-3">
                {{ $category->name }}
            </li>
        @endforeach
    @else
        <li class="p-3 text-gray-500 text-center">
            No categories yet.
        </li>
    @endif
</ul>
    </div>
</x-app-layout>
