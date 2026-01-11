<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- HEADER --}}
            <div class="mb-12">
                <div class="flex items-center justify-between flex-wrap gap-6">
                    <div>
                        <div class="flex items-center gap-4 mb-3">
                            <div class="w-14 h-14 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-500/30">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                            </div>
                            <h1 class="text-5xl font-bold bg-gradient-to-r from-gray-900 to-gray-700 bg-clip-text text-transparent">My Orders</h1>
                        </div>
                        <p class="text-gray-600 ml-[72px] text-lg">Track your order history and current status</p>
                    </div>

                    <div class="bg-white rounded-2xl px-8 py-5 shadow-xl border border-gray-100 hover:shadow-2xl transition-shadow duration-300">
                        <p class="text-sm text-gray-500 font-medium mb-1">Total Orders</p>
                        <p class="text-4xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                            {{ auth()->user()->orders->count() }}
                        </p>
                    </div>
                </div>
            </div>

            @php
                $orders = auth()->user()->orders->sortByDesc('created_at');
            @endphp

            @forelse ($orders as $order)

            {{-- ORDER CARD --}}
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 mb-8 overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">

                {{-- ORDER HEADER --}}
                @php
                    $gradients = [
                        'pending' => 'from-amber-500 via-orange-500 to-orange-600',
                        'preparing' => 'from-blue-500 via-indigo-500 to-purple-600',
                        'ready' => 'from-green-500 via-emerald-500 to-teal-600',
                        'cancelled' => 'from-red-500 via-red-600 to-rose-600',
                    ];

                    $statusText = [
                        'pending' => 'Order Received',
                        'preparing' => 'Being Prepared',
                        'ready' => 'Ready for Pickup',
                        'cancelled' => 'Order Cancelled',
                    ];

                    $statusIcons = [
                        'pending' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>',
                        'preparing' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>',
                        'ready' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
                        'cancelled' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
                    ];
                @endphp

                <div class="bg-gradient-to-r {{ $gradients[$order->status] }} px-8 py-6 text-white relative overflow-hidden">
                    {{-- Decorative background pattern --}}
                    <div class="absolute inset-0 opacity-10">
                        <div class="absolute -right-4 -top-4 w-40 h-40 bg-white rounded-full"></div>
                        <div class="absolute -left-8 -bottom-8 w-56 h-56 bg-white rounded-full"></div>
                    </div>

                    <div class="relative flex justify-between items-start flex-wrap gap-4">
                        <div class="flex-1 min-w-[280px]">
                            <div class="flex items-center gap-3 mb-2">
                                <h3 class="text-3xl font-bold">Order #{{ $order->id }}</h3>
                                <svg class="w-6 h-6 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    {!! $statusIcons[$order->status] !!}
                                </svg>
                            </div>
                            <p class="text-sm opacity-90 mb-3 font-medium">
                                {{ $order->created_at->format('M d, Y • h:i A') }}
                            </p>
                            <span class="inline-flex items-center gap-2 bg-white/25 backdrop-blur-sm px-4 py-2 rounded-full text-sm font-bold shadow-lg">
                                <span class="w-2 h-2 bg-white rounded-full animate-pulse"></span>
                                {{ $statusText[$order->status] }}
                            </span>
                        </div>

                        <div class="text-right bg-white/15 backdrop-blur-sm rounded-2xl px-6 py-4 shadow-lg">
                            <p class="text-sm opacity-90 font-medium mb-1">Total Amount</p>
                            <p class="text-4xl font-black tracking-tight">
                                RM {{ number_format($order->total_price, 2) }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- BODY --}}
                <div class="p-8">

                    {{-- ITEMS --}}
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold text-gray-900">
                            Order Items
                        </h3>
                        <span class="bg-indigo-100 text-indigo-700 px-4 py-1.5 rounded-full text-sm font-semibold">
                            {{ $order->items->count() }} {{ $order->items->count() === 1 ? 'Item' : 'Items' }}
                        </span>
                    </div>

                    <div class="grid md:grid-cols-2 gap-5 mb-8">
                        @foreach ($order->items as $item)
                        <div class="bg-gradient-to-br from-gray-50 to-gray-100/50 rounded-2xl p-5 border border-gray-200 hover:shadow-lg transition-all duration-300 hover:border-indigo-300">
                            <div class="flex items-center gap-4">
                                <div class="w-20 h-20 rounded-xl overflow-hidden bg-gray-200 flex-shrink-0 shadow-md">
                                    @if ($item->menuItem && $item->menuItem->image)
                                        <img
                                            src="{{ asset('storage/' . $item->menuItem->image) }}"
                                            class="w-full h-full object-cover"
                                            alt="{{ $item->menuItem->name }}"
                                        >
                                    @else
                                        <div class="w-full h-full flex items-center justify-center">
                                            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                    @endif
                                </div>

                                <div class="flex-1 min-w-0">
                                    <p class="font-bold text-gray-900 truncate text-lg mb-1">
                                        {{ $item->menuItem->name }}
                                    </p>
                                    <div class="flex items-center gap-2 text-sm text-gray-600">
                                        <span class="font-semibold">RM {{ number_format($item->price, 2) }}</span>
                                        <span class="text-gray-400">×</span>
                                        <span class="bg-gray-200 px-2 py-0.5 rounded-full font-semibold">{{ $item->quantity }}</span>
                                    </div>
                                </div>

                                <p class="font-black text-gray-900 text-xl">
                                    RM {{ number_format($item->price * $item->quantity, 2) }}
                                </p>
                            </div>

                            {{-- REVIEW --}}
                            @if ($order->status === 'ready')
                            <div class="mt-4 pt-4 border-t border-gray-200">
                                @if (!$item->menuItem->reviews->where('user_id', auth()->id())->count())
                                    <a
                                        href="{{ route('reviews.create', $item->menuItem->id) }}"
                                        class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-white bg-gradient-to-r from-orange-500 to-orange-600 rounded-xl hover:from-orange-600 hover:to-orange-700 transition-all duration-300 shadow-md hover:shadow-lg"
                                    >
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                        Rate this item
                                    </a>
                                @else
                                    <div class="flex items-center gap-2 text-sm text-green-700 bg-green-50 px-4 py-2 rounded-lg border border-green-200">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        <span class="font-semibold">You already rated this item</span>
                                    </div>
                                @endif
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>

                    {{-- CANCEL --}}
                    @if ($order->status === 'pending')
                    <form
                        action="{{ route('orders.cancel', $order->id) }}"
                        method="POST"
                        onsubmit="return confirm('Are you sure you want to cancel this order?')"
                    >
                        @csrf
                        <div class="flex items-center gap-4 p-5 bg-gradient-to-r from-red-50 to-rose-50 border-2 border-red-200 rounded-2xl hover:border-red-300 transition-colors duration-300">
                            <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="font-bold text-red-900 text-lg">Cancel Order</p>
                                <p class="text-sm text-red-700">This action cannot be undone</p>
                            </div>
                            <button
                                type="submit"
                                class="px-6 py-3 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-xl hover:from-red-700 hover:to-red-800 font-semibold shadow-md hover:shadow-lg transition-all duration-300"
                            >
                                Cancel Order
                            </button>
                        </div>
                    </form>
                    @endif

                    {{-- STATUS ANIMATION --}}
                    @if ($order->status !== 'cancelled')
                    <div class="mt-8 bg-gradient-to-br from-gray-50 to-white rounded-2xl border-2 border-gray-200 p-8 shadow-sm">
                        <h3 class="font-bold text-gray-900 mb-8 text-xl flex items-center gap-2">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            Order Progress
                        </h3>

                        <div class="flex items-center justify-between">
                            {{-- RECEIVED --}}
                            <div class="flex flex-col items-center flex-1">
                                <div class="w-14 h-14 rounded-2xl flex items-center justify-center shadow-lg transition-all duration-300
                                    {{ in_array($order->status, ['pending','preparing','ready']) ? 'bg-gradient-to-br from-green-500 to-emerald-600' : 'bg-gray-300' }}">
                                    <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                            clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <p class="text-sm mt-3 font-bold text-gray-700">Received</p>
                            </div>

                            <div class="flex-1 h-2 mx-2 rounded-full transition-all duration-500
                                {{ in_array($order->status, ['preparing','ready']) ? 'bg-gradient-to-r from-green-500 to-emerald-600' : 'bg-gray-300' }}">
                            </div>

                            {{-- PREPARING --}}
                            <div class="flex flex-col items-center flex-1">
                                <div class="w-14 h-14 rounded-2xl flex items-center justify-center shadow-lg transition-all duration-300
                                    {{ in_array($order->status, ['preparing','ready']) ? 'bg-gradient-to-br from-blue-500 to-indigo-600' : 'bg-gray-300' }}">
                                    <svg class="w-7 h-7 text-white {{ $order->status === 'preparing' ? 'animate-spin' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                    </svg>
                                </div>
                                <p class="text-sm mt-3 font-bold text-gray-700">Preparing</p>
                            </div>

                            <div class="flex-1 h-2 mx-2 rounded-full transition-all duration-500
                                {{ $order->status === 'ready' ? 'bg-gradient-to-r from-emerald-500 to-teal-600' : 'bg-gray-300' }}">
                            </div>

                            {{-- READY --}}
                            <div class="flex flex-col items-center flex-1">
                                <div class="w-14 h-14 rounded-2xl flex items-center justify-center shadow-lg transition-all duration-300
                                    {{ $order->status === 'ready' ? 'bg-gradient-to-br from-green-500 to-emerald-600 animate-pulse' : 'bg-gray-300' }}">
                                    <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 008 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"/>
                                    </svg>
                                </div>
                                <p class="text-sm mt-3 font-bold text-gray-700">Ready</p>
                            </div>
                        </div>

                        {{-- Timeline Status Text --}}
                        <div class="mt-6 text-center">
                            @if ($order->status === 'pending')
                                <p class="text-sm text-gray-600">
                                    <span class="font-semibold text-amber-600">Your order has been received</span> and will be prepared shortly
                                </p>
                            @elseif ($order->status === 'preparing')
                                <p class="text-sm text-gray-600">
                                    <span class="font-semibold text-blue-600">Your order is being prepared</span> by our kitchen staff
                                </p>
                            @elseif ($order->status === 'ready')
                                <p class="text-sm text-gray-600">
                                    <span class="font-semibold text-green-600">Your order is ready!</span> Please proceed to the pickup counter
                                </p>
                            @endif
                        </div>
                    </div>
                    @endif

                </div>
            </div>

            @empty
            <div class="bg-white rounded-3xl shadow-xl p-20 text-center">
                <div class="w-24 h-24 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-lg">
                    <svg class="w-12 h-12 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>
                <h3 class="text-3xl font-bold mb-4 text-gray-900">No Orders Yet</h3>
                <p class="text-gray-600 mb-8 text-lg max-w-md mx-auto">
                    You haven't placed any orders yet. Start exploring our cafeterias and place your first order!
                </p>
                <a
                    href="{{ route('home') }}"
                    class="inline-flex items-center gap-2 px-10 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-2xl hover:from-indigo-700 hover:to-purple-700 font-semibold text-lg shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    Browse Cafeterias
                </a>
            </div>
            @endforelse

        </div>
    </div>
</x-app-layout>