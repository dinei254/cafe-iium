<x-app-layout>
    <div class="max-w-5xl mx-auto py-8">
        <h1 class="text-2xl font-bold mb-6">My Orders</h1>

        @foreach (auth()->user()->orders as $order)
            <div class="border p-4 rounded mb-4">
                <p><strong>Order #{{ $order->id }}</strong></p>
                <p>Status: {{ ucfirst($order->status) }}</p>
                <p>Total: RM {{ number_format($order->total_price, 2) }}</p>
            </div>
        @endforeach
    </div>
</x-app-layout>
