<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50">
        <div class="max-w-7xl mx-auto px-4 py-10">
            {{-- Header Section --}}
            <div class="mb-10">
                <div class="inline-flex items-center gap-2 text-sm text-gray-600 mb-3 bg-white px-4 py-2 rounded-full shadow-sm">
                    <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span class="font-medium">{{ $cafeteria->location }}</span>
                </div>
                <h1 class="text-5xl font-bold text-gray-900 mb-3">{{ $cafeteria->name }}</h1>
                <div class="h-1.5 w-24 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-full"></div>
            </div>

            @php
                $groupedMenu = $cafeteria->menuItems->groupBy(
                    fn($item) => optional($item->category)->name ?? 'Others'
                );
            @endphp

            @forelse ($groupedMenu as $categoryName => $items)
                {{-- Category Header --}}
                <div class="mb-10">
                    <div class="flex items-center gap-3 mb-6">
                        <h2 class="text-3xl font-bold text-gray-800">{{ $categoryName }}</h2>
                        <span class="bg-indigo-100 text-indigo-700 text-sm font-semibold px-3 py-1 rounded-full">
                            {{ $items->count() }} {{ $items->count() > 1 ? 'items' : 'item' }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($items as $item)
                            <div class="group bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border border-gray-100">
                                
                                {{-- Image Container --}}
                                <div class="relative overflow-hidden bg-gray-200 h-56">
                                    @if ($item->image)
                                        <img
                                            src="{{ asset('storage/'.$item->image) }}"
                                            alt="{{ $item->name }}"
                                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                        >
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200">
                                            <svg class="w-20 h-20 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                    @endif

                                    {{-- Sold Out Overlay --}}
                                    @if (!$item->status)
                                        <div class="absolute inset-0 bg-black bg-opacity-70 backdrop-blur-sm flex items-center justify-center">
                                            <span class="bg-red-600 text-white font-bold text-lg px-6 py-3 rounded-full shadow-lg transform -rotate-12 animate-pulse">
                                                SOLD OUT
                                            </span>
                                        </div>
                                    @endif

                                    {{-- Rating Badge (Top Right) --}}
                                    @php
                                        $avg = round($item->reviews->avg('rating'), 1);
                                    @endphp
                                    @if ($avg)
                                        <div class="absolute top-3 right-3 bg-white/95 backdrop-blur-sm px-3 py-1.5 rounded-full shadow-lg flex items-center gap-1">
                                            <svg class="w-4 h-4 text-yellow-500 fill-current" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                            <span class="font-bold text-gray-900">{{ $avg }}</span>
                                            <span class="text-xs text-gray-500">({{ $item->reviews->count() }})</span>
                                        </div>
                                    @endif
                                </div>

                                {{-- Content --}}
                                <div class="p-5">
                                    <h3 class="font-bold text-xl text-gray-900 mb-3 line-clamp-1 group-hover:text-indigo-600 transition-colors">
                                        {{ $item->name }}
                                    </h3>
                                    
                                    {{-- Price and Rating Section --}}
                                    <div class="mb-4">
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="text-3xl font-bold text-indigo-600">
                                                RM {{ number_format($item->price, 2) }}
                                            </span>
                                        </div>
                                        
                                        {{-- Rating (if no reviews) --}}
                                        @if (!$avg)
                                            <p class="text-sm text-gray-400 flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                                </svg>
                                                No reviews yet
                                            </p>
                                        @endif
                                    </div>

                                    {{-- Action Button --}}
                                    @if ($item->status)
                                        <form action="{{ route('cart.add', $item->id) }}" method="POST">
                                            @csrf
                                            <button
                                                type="submit"
                                                class="w-full py-3 px-4 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold rounded-xl hover:from-indigo-700 hover:to-purple-700 transform hover:-translate-y-1 transition-all duration-200 shadow-md hover:shadow-xl flex items-center justify-center gap-2 group-button">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                                </svg>
                                                <span>Add to Cart</span>
                                            </button>
                                        </form>
                                    @else
                                        <button
                                            disabled
                                            class="w-full py-3 px-4 bg-gray-100 text-gray-400 font-semibold rounded-xl cursor-not-allowed flex items-center justify-center gap-2 border-2 border-gray-200">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                            </svg>
                                            <span>Currently Unavailable</span>
                                        </button>
                                    @endif
                                </div>

                                {{-- Bottom Gradient Accent --}}
                                <div class="h-1 bg-gradient-to-r from-indigo-500 to-purple-500 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left"></div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl shadow-lg p-16 text-center border border-gray-100">
                    <div class="max-w-md mx-auto">
                        <div class="w-32 h-32 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-700 mb-3">No Menu Items Available</h3>
                        <p class="text-gray-500 mb-8">This cafeteria hasn't added any items yet. Check back soon for delicious options!</p>
                        
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold rounded-xl hover:from-indigo-700 hover:to-purple-700 transition-all duration-200 shadow-md hover:shadow-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            <span>Back to Cafeterias</span>
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>