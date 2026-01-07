<x-app-layout>
    <div class="max-w-xl mx-auto py-8">
        <h1 class="text-2xl font-bold mb-6">Add Menu Item</h1>

        <form action="{{ route('vendor.menu.store') }}" method="POST" enctype="multipart/form-data">

            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Item Name</label>
                <input
                    type="text"
                    name="name"
                    class="w-full border rounded p-2"
                    required
                >
            </div>
<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Category</label>

    @if ($categories->count() > 0)
        <select name="category_id" class="w-full border rounded p-2">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    @else
        <p class="text-sm text-gray-500">
            No categories yet. Please add a category first.
        </p>
    @endif
</div>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Price (RM)</label>
                <input
                    type="number"
                    name="price"
                    step="0.01"
                    class="w-full border rounded p-2"
                    required
                >
            </div>
            <div class="mb-4">
    <label class="block text-sm font-medium mb-1">Menu Image</label>
    <input
        type="file"
        name="image"
        accept="image/*"
        class="w-full border rounded p-2"
    >
</div>

            <button
                type="submit"
                class="px-6 py-2 bg-green-600 text-white rounded hover:bg-green-700"
            >
                Save
            </button>
        </form>
    </div>
</x-app-layout>
