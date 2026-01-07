<x-app-layout>
    <div class="max-w-6xl mx-auto py-8">
        <h1 class="text-2xl font-bold mb-6">My Menu</h1>

        <!-- Add Menu Button -->
        <a href="{{ route('vendor.menu.create') }}"
           class="inline-block mb-4 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            + Add Menu Item
        </a>

        <table class="w-full border-collapse border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2 text-left">Name</th>
                    <th class="border p-2 text-left">Price (RM)</th>
                    <th class="border p-2 text-left">Status</th>
                    <th class="border p-2 text-left">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($menuItems as $item)
                    <tr>
                        <td class="border p-2">{{ $item->name }}</td>

                        <td class="border p-2">
                            RM {{ number_format($item->price, 2) }}
                        </td>

                        <td class="border p-2">
                            <span class="inline-block px-2 py-1 rounded text-xs font-medium
                                {{ $item->status
                                    ? 'bg-green-100 text-green-700'
                                    : 'bg-red-100 text-red-700' }}">
                                {{ $item->status ? 'Available' : 'Unavailable' }}
                            </span>
                        </td>

                        <td class="border p-2 space-x-3 whitespace-nowrap">
                            <!-- Toggle Status -->
                            <form action="{{ route('vendor.menu.toggle', $item->id) }}"
                                  method="POST"
                                  class="inline">
                                @csrf
                                @method('PATCH')
                                <button
                                    type="submit"
                                    class="text-sm text-indigo-600 hover:underline">
                                    {{ $item->status ? 'Unavailable' : 'Available' }}
                                </button>
                            </form>

                            <!-- Edit -->
                            <a href="{{ route('vendor.menu.edit', $item->id) }}"
                               class="text-sm text-blue-600 hover:underline">
                                Edit
                            </a>

                            <!-- Delete -->
                            <form action="{{ route('vendor.menu.destroy', $item->id) }}"
                                  method="POST"
                                  class="inline"
                                  onsubmit="return confirm('Delete this item?')">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="text-sm text-red-600 hover:underline">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="border p-4 text-center">
                            No menu items yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
