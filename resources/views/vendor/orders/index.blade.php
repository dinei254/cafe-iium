<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-12">
        <div class="max-w-7xl mx-auto px-4">
            
            {{-- Header Section --}}
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                </svg>
                            </div>
                            <h1 class="text-4xl font-bold text-gray-900">Incoming Orders</h1>
                        </div>
                        <p class="text-gray-600 ml-15">Manage and track customer orders in real-time</p>
                    </div>

                    {{-- Stats Summary --}}
                    <div class="hidden lg:flex items-center gap-4">
                        <div class="bg-white rounded-xl px-6 py-3 shadow-md border border-gray-100">
                            <p class="text-sm text-gray-600">Total Orders</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $orders->count() }}</p>
                        </div>
                        <div class="bg-white rounded-xl px-6 py-3 shadow-md border border-gray-100">
                            <p class="text-sm text-gray-600">Pending</p>
                            <p class="text-2xl font-bold text-amber-600">{{ $orders->where('status', 'pending')->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>

            @forelse ($orders as $order)
                <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100 mb-6 group">
                    
                    {{-- Order Header --}}
                    <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b border-gray-200">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                {{-- Order ID Badge --}}
                                <div class="bg-white rounded-lg px-4 py-2 shadow-sm border border-gray-200">
                                    <p class="text-xs text-gray-500 mb-0.5">Order ID</p>
                                    <p class="text-lg font-bold text-indigo-600">#{{ $order->id }}</p>
                                </div>

                                {{-- Customer Info --}}
                                <div>
                                    <div class="flex items-center gap-2 mb-1">
                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                        <p class="text-sm text-gray-600">Customer</p>
                                    </div>
                                    <p class="font-semibold text-gray-900">{{ $order->user->name }}</p>
                                </div>
                            </div>

                            {{-- Status & Price --}}
                            <div class="text-right">
                                {{-- Status Badge --}}
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-amber-100 text-amber-700 border-amber-200',
                                        'preparing' => 'bg-blue-100 text-blue-700 border-blue-200',
                                        'ready ' => 'bg-green-100 text-green-700 border-green-200',
                                        
                                    ];
                                    $statusIcons = [
                                        'pending' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
                                        'preparing' => 'M13 10V3L4 14h7v7l9-11h-7z',
                                        'ready' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
                                        
                                    ];
                                @endphp
                                
                                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full border-2 {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-700 border-gray-200' }} font-semibold text-sm mb-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $statusIcons[$order->status] ?? 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z' }}"/>
                                    </svg>
                                    {{ ucfirst($order->status) }}
                                </div>

                                {{-- Total Price --}}
                                <p class="text-3xl font-bold text-gray-900">
                                    RM {{ number_format($order->total_price, 2) }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Order Items --}}
                    <div class="px-6 py-5">
                        <div class="flex items-center gap-2 mb-4">
                            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                            </svg>
                            <p class="font-bold text-gray-900">Order Items</p>
                            <span class="text-sm text-gray-500">({{ $order->items->count() }} {{ $order->items->count() > 1 ? 'items' : 'item' }})</span>
                        </div>

                        <div class="space-y-3">
                            @foreach ($order->items as $item)
                                <div class="flex items-center justify-between bg-gray-50 rounded-xl p-4 border border-gray-100 hover:border-indigo-200 transition-colors">
                                    <div class="flex items-center gap-4">
                                       {{-- Item Image --}}
                                    <div class="w-12 h-12 rounded-lg overflow-hidden flex-shrink-0 bg-gray-100">
                                        @if ($item->menuItem && $item->menuItem->image)
                                            <img
                                                src="{{ asset('storage/' . $item->menuItem->image) }}"
                                                alt="{{ $item->menuItem->name }}"
                                                class="w-full h-full object-cover"
                                            >
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-400 text-xs">
                                                No Image
                                            </div>
                                        @endif
                                    </div>


                                        {{-- Item Details --}}
                                        <div>
                                            <p class="font-semibold text-gray-900">{{ $item->menuItem->name }}</p>
                                            <p class="text-sm text-gray-600">
                                                RM {{ number_format($item->menuItem->price, 2) }} each
                                            </p>
                                        </div>
                                    </div>

                                    {{-- Quantity Badge --}}
                                    <div class="bg-white rounded-lg px-4 py-2 border-2 border-indigo-200 shadow-sm">
                                        <p class="text-xs text-gray-500 text-center">Qty</p>
                                        <p class="text-xl font-bold text-indigo-600">{{ $item->quantity }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Action Button --}}
                        @if ($order->status !== 'ready')
                            <form action="{{ route('vendor.orders.updateStatus', $order->id) }}"
                                  method="POST"
                                  class="mt-6">
                                @csrf
                                @method('PATCH')

                                @if ($order->status === 'pending')
                                    <button
                                        type="submit"
                                        class="w-full py-4 bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold rounded-xl hover:from-blue-700 hover:to-indigo-700 transform hover:scale-105 transition-all duration-200 shadow-lg hover:shadow-xl flex items-center justify-center gap-3 group">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                        </svg>
                                        <span>Start Preparing Order</span>
                                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                        </svg>
                                    </button>
                                @elseif ($order->status === 'preparing')
                                    <button
                                        type="submit"
                                        class="w-full py-4 bg-gradient-to-r from-green-600 to-emerald-600 text-white font-bold rounded-xl hover:from-green-700 hover:to-emerald-700 transform hover:scale-105 transition-all duration-200 shadow-lg hover:shadow-xl flex items-center justify-center gap-3 group">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <span>Mark as Ready for Pickup</span>
                                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                        </svg>
                                    </button>
                                @endif
                            </form>
                        @else
                            <div class="mt-6 bg-green-50 border-2 border-green-200 rounded-xl p-4 flex items-center justify-center gap-3">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="font-semibold text-green-700">Order Ready for Customer Pickup</p>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                {{-- Empty State --}}
                <div class="bg-white rounded-2xl shadow-md p-16 text-center">
                    <div class="max-w-md mx-auto">
                        <div class="w-32 h-32 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">No Orders Yet</h3>
                        <p class="text-gray-600 mb-8">You don't have any incoming orders at the moment. New orders will appear here automatically.</p>
                        
                        <div class="flex items-center justify-center gap-2 text-sm text-gray-500">
                            <svg class="w-5 h-5 text-indigo-600 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            <span>Waiting for orders...</span>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>