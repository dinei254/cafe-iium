<x-app-layout>
    <div class="max-w-5xl mx-auto py-8">
        <h1 class="text-2xl font-bold mb-2">{{ $cafeteria->name }}</h1>
        <p class="text-gray-600 mb-6">{{ $cafeteria->location }}</p>

        @php
            $groupedMenu = $cafeteria->menuItems->groupBy(
                fn($item) => optional($item->category)->name ?? 'Others'
            );
        @endphp

        @forelse ($groupedMenu as $categoryName => $items)
            <h2 class="text-xl font-semibold mt-8 mb-4">
                {{ $categoryName }}
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ($items as $item)
                    <div class="border rounded p-4 bg-white shadow-sm relative">

                        {{-- Image --}}
                        @if ($item->image)
                            <img
                                src="{{ asset('storage/'.$item->image) }}"
                                class="w-full h-40 object-cover rounded mb-2"
                            >
                        @endif

                        {{-- Sold Out Badge --}}
                        @if (!$item->status)
                            <span
                                class="absolute top-2 right-2 bg-red-600 text-white text-xs px-2 py-1 rounded">
                                Sold Out
                            </span>
                        @endif

                        <h3 class="font-semibold">{{ $item->name }}</h3>
                        <p class="text-gray-700 mb-3">
                            RM {{ number_format($item->price, 2) }}
                        </p>

                        {{-- Add to Cart --}}
                        @if ($item->status)
                            <form action="{{ route('cart.add', $item->id) }}" method="POST">
                                @csrf
                                <button
                                    type="submit"
                                    class="px-4 py-2 text-sm text-white bg-green-600 rounded hover:bg-green-700">
                                    Add to Cart
                                </button>
                            </form>
                        @else
                            <button
                                disabled
                                class="px-4 py-2 text-sm text-gray-400 bg-gray-200 rounded cursor-not-allowed">
                                Unavailable
                            </button>
                        @endif
                    </div>
                @endforeach
            </div>
        @empty
            <p>No menu items available.</p>
        @endforelse
    </div>
</x-app-layout>
