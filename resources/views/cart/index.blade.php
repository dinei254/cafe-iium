<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-12">
        <div class="max-w-5xl mx-auto px-4">
            
            {{-- Header --}}
            <div class="mb-8">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-10 h-10 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <h1 class="text-4xl font-bold text-gray-900">Your Cart</h1>
                </div>
                <p class="text-gray-600 ml-13">Review your items before checkout</p>
            </div>

            @if (count($cart) > 0)
                <div class="grid lg:grid-cols-3 gap-8">
                    
                    {{-- Cart Items --}}
                    <div class="lg:col-span-2 space-y-4">
                        @php $total = 0; @endphp

                        @foreach ($cart as $item)
                            @php
                                $subtotal = $item['price'] * $item['quantity'];
                                $total += $subtotal;
                            @endphp

                            <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100 group">
                                <div class="p-6">
                                    <div class="flex items-start gap-6">
                                        
                                        {{-- Item Image Placeholder --}}
                                        <div class="w-24 h-24 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-xl flex-shrink-0 flex items-center justify-center group-hover:scale-105 transition-transform">
                                            <svg class="w-12 h-12 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                            </svg>
                                        </div>

                                        {{-- Item Details --}}
                                        <div class="flex-1 min-w-0">
                                            <h2 class="text-lg font-bold text-gray-900 mb-1 truncate">
                                                {{ $item['name'] }}
                                            </h2>
                                            
                                            <div class="flex items-center gap-2 mb-3">
                                                <span class="text-sm text-gray-600">Unit Price:</span>
                                                <span class="text-lg font-semibold text-indigo-600">
                                                    RM {{ number_format($item['price'], 2) }}
                                                </span>
                                            </div>

                                            {{-- Quantity Display --}}
                                            <div class="flex items-center gap-3">
                                                <span class="text-sm text-gray-600">Quantity:</span>
                                                <div class="flex items-center gap-3 bg-gray-50 rounded-lg px-4 py-2 border border-gray-200">
                                                    <span class="text-sm font-semibold text-gray-700">
                                                        {{ $item['quantity'] }}
                                                    </span>
                                                    <span class="text-xs text-gray-500">
                                                        {{ $item['quantity'] > 1 ? 'items' : 'item' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Item Subtotal --}}
                                        <div class="text-right flex-shrink-0">
                                            <p class="text-xs text-gray-500 mb-1">Subtotal</p>
                                            <p class="text-2xl font-bold text-gray-900">
                                                RM {{ number_format($subtotal, 2) }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Order Summary Sidebar --}}
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden sticky top-24">
                            
                            {{-- Summary Header --}}
                            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-4">
                                <h3 class="text-xl font-bold text-white flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                    Order Summary
                                </h3>
                            </div>

                            <div class="p-6">
                                {{-- Summary Details --}}
                                <div class="space-y-4 mb-6">
                                    <div class="flex justify-between text-gray-600">
                                        <span>Items ({{ count($cart) }})</span>
                                        <span class="font-semibold">RM {{ number_format($total, 2) }}</span>
                                    </div>
                                    
                                    <div class="flex justify-between text-gray-600">
                                        <span class="flex items-center gap-1">
                                            Service Fee
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                        </span>
                                        <span class="font-semibold">RM 0.00</span>
                                    </div>

                                    <div class="border-t border-gray-200 pt-4">
                                        <div class="flex justify-between items-center">
                                            <span class="text-lg font-bold text-gray-900">Total</span>
                                            <div class="text-right">
                                                <p class="text-3xl font-bold text-indigo-600">
                                                    RM {{ number_format($total, 2) }}
                                                </p>
                                                <p class="text-xs text-gray-500 mt-1">Tax included</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Checkout Button --}}
                                <form action="{{ route('checkout') }}" method="POST">
                                    @csrf
                                    <button
                                        type="submit"
                                        class="w-full py-4 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold rounded-xl hover:from-indigo-700 hover:to-purple-700 transform hover:scale-105 transition-all duration-200 shadow-lg hover:shadow-2xl flex items-center justify-center gap-2 group"
                                    >
                                        <span>Proceed to Checkout</span>
                                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                        </svg>
                                    </button>
                                </form>

                                {{-- Security Badge --}}
                                <div class="mt-6 flex items-center justify-center gap-2 text-xs text-gray-500">
                                    <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>Secure Checkout</span>
                                </div>
                            </div>
                        </div>

                        {{-- Continue Shopping --}}
                        <a href="{{ route('home') }}" class="mt-4 flex items-center justify-center gap-2 text-indigo-600 hover:text-indigo-700 font-medium transition-colors group">
                            <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"/>
                            </svg>
                            <span>Continue Shopping</span>
                        </a>
                    </div>
                </div>
            @else
                {{-- Empty Cart State --}}
                <div class="bg-white rounded-2xl shadow-md p-16 text-center">
                    <div class="max-w-md mx-auto">
                        <div class="w-32 h-32 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">Your Cart is Empty</h3>
                        <p class="text-gray-600 mb-8">Looks like you haven't added any items to your cart yet. Start exploring our delicious menu!</p>
                        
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
            @endif
        </div>
    </div>
</x-app-layout>