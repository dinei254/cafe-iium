<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-12">
        <div class="max-w-6xl mx-auto px-4">
            
            {{-- Header Section --}}
            <div class="mb-8">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div>
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-12 h-12 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                            </div>
                            <h1 class="text-4xl font-bold text-gray-900">My Orders</h1>
                        </div>
                        <p class="text-gray-600 ml-15">Track your order history and current status</p>
                    </div>

                    {{-- Order Count Badge --}}
                    <div class="bg-white rounded-xl px-6 py-3 shadow-md border border-gray-100">
                        <p class="text-sm text-gray-600">Total Orders</p>
                        <p class="text-3xl font-bold text-indigo-600">{{ auth()->user()->orders->count() }}</p>
                    </div>
                </div>
            </div>

            @php
                $orders = auth()->user()->orders->sortByDesc('created_at');
            @endphp

            @forelse ($orders as $order)
                <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100 mb-6 group">
                    
                    {{-- Order Header with Status --}}
                    <div class="relative overflow-hidden">
                        {{-- Status-based gradient background --}}
                        @php
                            $gradients = [
                                'pending' => 'from-amber-500 to-orange-500',
                                'preparing' => 'from-blue-500 to-indigo-500',
                                'ready' => 'from-green-500 to-emerald-500',
                                'completed' => 'from-gray-500 to-slate-500'
                            ];
                            $currentGradient = $gradients[$order->status] ?? 'from-gray-500 to-slate-500';
                        @endphp
                        
                        <div class="bg-gradient-to-r {{ $currentGradient }} px-6 py-5">
                            <div class="flex items-center justify-between">
                                {{-- Order ID & Date --}}
                                <div class="text-white">
                                    <div class="flex items-center gap-3 mb-2">
                                        <h3 class="text-2xl font-bold">Order #{{ $order->id }}</h3>
                                        @php
                                            $statusInfo = [
                                                'pending' => ['icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'text' => 'Order Received'],
                                                'preparing' => ['icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'text' => 'Being Prepared'],
                                                'ready' => ['icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'text' => 'Ready for Pickup'],
                                                'completed' => ['icon' => 'M5 13l4 4L19 7', 'text' => 'Completed']
                                            ];
                                            $currentStatus = $statusInfo[$order->status] ?? $statusInfo['pending'];
                                        @endphp
                                        <span class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm px-3 py-1.5 rounded-full text-sm font-semibold">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $currentStatus['icon'] }}"/>
                                            </svg>
                                            {{ $currentStatus['text'] }}
                                        </span>
                                    </div>
                                    <p class="text-white/80 text-sm flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        {{ $order->created_at->format('M d, Y • h:i A') }}
                                    </p>
                                </div>

                                {{-- Total Price --}}
                                <div class="text-right text-white">
                                    <p class="text-sm opacity-80 mb-1">Total Amount</p>
                                    <p class="text-4xl font-bold drop-shadow-lg">
                                        RM {{ number_format($order->total_price, 2) }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Decorative Wave --}}
                        <svg class="absolute bottom-0 left-0 w-full" viewBox="0 0 1200 120" preserveAspectRatio="none" style="height: 20px;">
                            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="fill-white"></path>
                        </svg>
                    </div>

                    {{-- Order Details --}}
                    <div class="px-6 py-6">
                        {{-- Order Items --}}
                        @if($order->items && $order->items->count() > 0)
                            <div class="mb-6">
                                <div class="flex items-center gap-2 mb-4">
                                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                                    </svg>
                                    <p class="font-bold text-gray-900">Order Items</p>
                                    <span class="text-sm text-gray-500">({{ $order->items->count() }} {{ $order->items->count() > 1 ? 'items' : 'item' }})</span>
                                </div>

                                <div class="grid md:grid-cols-2 gap-3">
                                    @foreach ($order->items as $item)
                                        <div class="flex items-center gap-4 bg-gray-50 rounded-xl p-4 border border-gray-100 hover:border-indigo-200 transition-colors">
                                            {{-- Item Icon --}}
                                            <div class="w-14 h-14 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                                <svg class="w-7 h-7 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                                </svg>
                                            </div>

                                            {{-- Item Details --}}
                                            <div class="flex-1 min-w-0">
                                                <p class="font-semibold text-gray-900 truncate">{{ $item->menuItem->name }}</p>
                                                <div class="flex items-center gap-3 mt-1">
                                                    <span class="text-sm text-gray-600">
                                                        RM {{ number_format($item->price, 2) }}
                                                    </span>
                                                    <span class="text-xs text-gray-400">×</span>
                                                    <span class="text-sm font-semibold text-indigo-600">
                                                        Qty: {{ $item->quantity }}
                                                    </span>
                                                </div>
                                            </div>

                                            {{-- Subtotal --}}
                                            <div class="text-right">
                                                <p class="font-bold text-gray-900">
                                                    RM {{ number_format($item->price * $item->quantity, 2) }}
                                                </p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- Order Status Timeline --}}
                        <div class="bg-gradient-to-r from-gray-50 to-blue-50 rounded-xl p-5 border border-gray-200">
                            <p class="font-semibold text-gray-900 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Order Status
                            </p>
                            
                            <div class="flex items-center justify-between">
                                {{-- Pending --}}
                                <div class="flex flex-col items-center relative z-10">
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center transition-all duration-500 {{ $order->status == 'pending' || $order->status == 'preparing' || $order->status == 'ready' || $order->status == 'completed' ? 'bg-green-500 scale-110' : 'bg-gray-300' }} {{ $order->status == 'pending' ? 'animate-pulse ring-4 ring-green-200' : '' }}">
                                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                    <p class="text-xs mt-2 font-medium {{ $order->status == 'pending' ? 'text-indigo-600 font-bold' : 'text-gray-600' }}">Received</p>
                                </div>

                                <div class="flex-1 h-1 mx-2 relative overflow-hidden {{ $order->status == 'preparing' || $order->status == 'ready' || $order->status == 'completed' ? 'bg-green-500' : 'bg-gray-300' }} transition-all duration-500">
                                    @if($order->status == 'pending')
                                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-green-400 to-transparent animate-shimmer"></div>
                                    @endif
                                </div>

                                {{-- Preparing --}}
                                <div class="flex flex-col items-center relative z-10">
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center transition-all duration-500 {{ $order->status == 'preparing' || $order->status == 'ready' || $order->status == 'completed' ? 'bg-green-500 scale-110' : 'bg-gray-300' }} {{ $order->status == 'preparing' ? 'animate-pulse ring-4 ring-blue-200' : '' }}">
                                        <svg class="w-5 h-5 text-white {{ $order->status == 'preparing' ? 'animate-spin' : '' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                    <p class="text-xs mt-2 font-medium {{ $order->status == 'preparing' ? 'text-indigo-600 font-bold' : 'text-gray-600' }}">Preparing</p>
                                </div>

                                <div class="flex-1 h-1 mx-2 relative overflow-hidden {{ $order->status == 'ready' || $order->status == 'completed' ? 'bg-green-500' : 'bg-gray-300' }} transition-all duration-500">
                                    @if($order->status == 'preparing')
                                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-green-400 to-transparent animate-shimmer"></div>
                                    @endif
                                </div>

                                {{-- Ready --}}
                                <div class="flex flex-col items-center relative z-10">
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center transition-all duration-500 {{ $order->status == 'ready' || $order->status == 'completed' ? 'bg-green-500 scale-110' : 'bg-gray-300' }} {{ $order->status == 'ready' ? 'animate-bounce ring-4 ring-green-200' : '' }}">
                                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                    <p class="text-xs mt-2 font-medium {{ $order->status == 'ready' ? 'text-indigo-600 font-bold' : 'text-gray-600' }}">Ready</p>
                                </div>

                                <div class="flex-1 h-1 mx-2 relative overflow-hidden {{ $order->status == 'completed' ? 'bg-green-500' : 'bg-gray-300' }} transition-all duration-500">
                                    @if($order->status == 'ready')
                                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-green-400 to-transparent animate-shimmer"></div>
                                    @endif
                                </div>

                                {{-- Completed --}}
                                <div class="flex flex-col items-center relative z-10">
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center transition-all duration-500 {{ $order->status == 'completed' ? 'bg-green-500 scale-110' : 'bg-gray-300' }} {{ $order->status == 'completed' ? 'animate-pulse ring-4 ring-green-200' : '' }}">
                                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                    <p class="text-xs mt-2 font-medium {{ $order->status == 'completed' ? 'text-indigo-600 font-bold' : 'text-gray-600' }}">Completed</p>
                                </div>
                            </div>
                        </div>

                        {{-- Action Message --}}
                        @if($order->status == 'ready')
                            <div class="mt-6 bg-green-50 border-2 border-green-200 rounded-xl p-4 flex items-center gap-3">
                                <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center flex-shrink-0 animate-pulse">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-bold text-green-800">Your order is ready!</p>
                                    <p class="text-sm text-green-700">Please proceed to the cafeteria counter for pickup</p>
                                </div>
                            </div>
                        @elseif($order->status == 'preparing')
                            <div class="mt-6 bg-blue-50 border-2 border-blue-200 rounded-xl p-4 flex items-center gap-3">
                                <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-white animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-bold text-blue-800">Your order is being prepared</p>
                                    <p class="text-sm text-blue-700">The cafeteria staff is working on your order</p>
                                </div>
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
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">No Orders Yet</h3>
                        <p class="text-gray-600 mb-8">You haven't placed any orders yet. Start exploring our cafeterias and order your favorite meals!</p>
                        
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold rounded-xl hover:from-indigo-700 hover:to-purple-700 transform hover:scale-105 transition-all duration-200 shadow-lg hover:shadow-2xl group">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                            <span>Browse Cafeterias</span>
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>