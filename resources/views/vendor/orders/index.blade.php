<x-app-layout>
    <div class="max-w-6xl mx-auto py-8">
        <h1 class="text-2xl font-bold mb-6">Incoming Orders</h1>

        @forelse ($orders as $order)
            <div class="border rounded p-4 mb-4 bg-white shadow-sm">
                <div class="flex justify-between mb-2">
                    <div>
                        <p class="font-semibold">Order #{{ $order->id }}</p>
                        <p class="text-sm text-gray-600">
                            Customer: {{ $order->user->name }}
                        </p>
                    </div>

                    <div class="text-right">
                        <p class="font-semibold">
                            RM {{ number_format($order->total_price, 2) }}
                        </p>
                        <p class="text-sm">
                            Status: {{ ucfirst($order->status) }}
                        </p>
                    </div>
                </div>

                <div class="mt-3">
                    <p class="font-medium mb-1">Items:</p>
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($order->items as $item)
                            <li>
                                {{ $item->menuItem->name }} × {{ $item->quantity }}
                            </li>
                        @endforeach
                        @if ($order->status !== 'ready')
    <form action="{{ route('vendor.orders.updateStatus', $order->id) }}"
          method="POST"
          class="mt-2">
        @csrf
        @method('PATCH')

        <button
            type="submit"
            class="px-3 py-1 text-sm text-white bg-blue-600 rounded hover:bg-blue-700">
            @if ($order->status === 'pending')
                Mark as Preparing
            @elseif ($order->status === 'preparing')
                Mark as Ready
            @endif
        </button>
    </form>
@endif
                    </ul>
                </div>
            </div>
            
        @empty
            <p>No orders yet.</p>
        @endforelse
    </div>
</x-app-layout>
