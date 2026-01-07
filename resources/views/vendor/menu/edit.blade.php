<x-app-layout>
    <div class="max-w-xl mx-auto py-8">
        <h1 class="text-2xl font-bold mb-6">Edit Menu Item</h1>

       <form action="{{ route('vendor.menu.update', $item->id) }}"
      method="POST"
      enctype="multipart/form-data">

            @csrf
            @method('PATCH')

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Item Name</label>
                <input
                    type="text"
                    name="name"
                    value="{{ $item->name }}"
                    class="w-full border rounded p-2"
                    required
                >
            </div>
<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Category</label>
    <select name="category_id" class="w-full border rounded p-2">
        @foreach ($categories as $category)
            <option value="{{ $category->id }}"
                {{ isset($item) && $item->category_id == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
</div>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Price (RM)</label>
                <input
                    type="number"
                    name="price"
                    step="0.01"
                    value="{{ $item->price }}"
                    class="w-full border rounded p-2"
                    required
                >
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Status</label>
                <select name="status" class="w-full border rounded p-2">
                    <option value="1" {{ $item->status ? 'selected' : '' }}>
                        Available
                    </option>
                    <option value="0" {{ !$item->status ? 'selected' : '' }}>
                        Unavailable
                    </option>
                </select>
            </div>
    @if ($item->image)
    <img
        src="{{ asset('storage/'.$item->image) }}"
        class="w-full h-40 object-cover rounded mb-3"
    >
@endif

<div class="mb-4">
    <label class="block text-sm font-medium mb-1">Change Image</label>
    <input
        type="file"
        name="image"
        accept="image/*"
        class="w-full border rounded p-2"
    >
</div>

            <button
                type="submit"
                class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
            >
                Update
            </button>
        </form>
    </div>
</x-app-layout>
