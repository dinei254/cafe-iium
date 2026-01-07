<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Left -->
            <div class="flex items-center space-x-8">
                @auth
                    <!-- Home -->
                    <a href="{{ route('home') }}"
                       class="text-sm font-medium text-gray-700 hover:text-gray-900">
                        Home
                    </a>

                    <!-- Customer -->
                    @if (auth()->user()->role === 'customer')
                        <a href="{{ route('cart.index') }}" class="text-sm text-gray-600 hover:text-gray-900">
                            Cart
                        </a>
                        <a href="{{ route('orders') }}" class="text-sm text-gray-600 hover:text-gray-900">
                            Orders
                        </a>
                    @endif

                    <!-- Vendor -->
                    @if (auth()->user()->role === 'vendor')
                        <a href="{{ route('vendor.orders') }}" class="text-sm text-gray-600 hover:text-gray-900">
                            Orders
                        </a>
                        <a href="{{ route('vendor.menu') }}" class="text-sm text-gray-600 hover:text-gray-900">
                            Menu
                        </a>
                      
                    @endif
                @endauth
            </div>

            <!-- Right -->
            <div class="flex items-center">
                @auth
                    <x-dropdown aliggn="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 text-sm text-gray-500 hover:text-gray-700">
                                {{ Auth::user()->name }}
                                <svg class="ms-1 h-4 w-4 fill-current" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                          d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/>
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                Profile
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    Log Out
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <div class="flex space-x-4">
                        <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-gray-900">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="text-sm text-gray-600 hover:text-gray-900">
                            Register
                        </a>
                    </div>
                @endauth

                <!-- Hamburger -->
                <div class="sm:hidden ml-2">
                    <button @click="open = !open" class="p-2 text-gray-400 hover:text-gray-500">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path :class="{ 'hidden': open, 'inline-flex': !open }"
                                  class="inline-flex"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M4 6h16M4 12h16M4 18h16"/>
                            <path :class="{ 'hidden': !open, 'inline-flex': open }"
                                  class="hidden"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile -->
    <div x-show="open" class="sm:hidden border-t">
        @auth
            <div class="p-4 space-y-2">
                <a href="{{ route('home') }}" class="block text-sm">Home</a>

                @if (auth()->user()->role === 'customer')
                    <a href="{{ route('cart.index') }}" class="block text-sm">Cart</a>
                    <a href="{{ route('orders') }}" class="block text-sm">Orders</a>
                @endif

                @if (auth()->user()->role === 'vendor')
                    <a href="{{ route('vendor.orders') }}" class="block text-sm">Orders</a>
                    <a href="{{ route('vendor.menu') }}" class="block text-sm">Menu</a>
                   
                @endif

                <hr>

                <a href="{{ route('profile.edit') }}" class="block text-sm">Profile</a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-sm text-red-600">Log Out</button>
                </form>
            </div>
        @else
            <div class="p-4 space-y-2">
                <a href="{{ route('login') }}" class="block text-sm">Login</a>
                <a href="{{ route('register') }}" class="block text-sm">Register</a>
            </div>
        @endauth
    </div>
</nav>
