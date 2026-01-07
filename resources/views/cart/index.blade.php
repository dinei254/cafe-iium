<x-app-layout>
    <div class="max-w-4xl mx-auto py-8">
        <h1 class="text-2xl font-bold mb-6">Your Cart</h1>

        @if (count($cart) > 0)
            <div class="space-y-4">
                @php $total = 0; @endphp

                @foreach ($cart as $item)
                    @php
                        $subtotal = $item['price'] * $item['quantity'];
                        $total += $subtotal;
                    @endphp

                    <div class="flex justify-between items-center border p-4 rounded">
                        <div>
                            <h2 class="font-semibold">{{ $item['name'] }}</h2>
                            <p class="text-sm text-gray-600">
                                RM {{ number_format($item['price'], 2) }} × {{ $item['quantity'] }}
                            </p>
                        </div>

                        <div class="font-semibold">
                            RM {{ number_format($subtotal, 2) }}
                        </div>
                    </div>
                @endforeach

                <div class="text-right text-lg font-bold mt-6">
                    Total: RM {{ number_format($total, 2) }}
                </div>
                <form action="{{ route('checkout') }}" method="POST" class="mt-6 text-right">
    @csrf
    <button
        type="submit"
        class="px-6 py-3 bg-blue-600 text-white rounded hover:bg-blue-700"
    >
        Place Order
    </button>
</form>
            </div>
        @else
            <p>Your cart is empty.</p>
        @endif
    </div>
</x-app-layout>
