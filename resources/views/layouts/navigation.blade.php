<nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
    <!-- Top utility bar -->
    <div class="bg-black text-white text-xs py-2">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <div class="flex space-x-6">
                <span>Mac official website Egypt</span>
            </div>
            <div class="flex space-x-4">
                <a href="#" class="hover:underline">help</a>
                <a href="#" class="hover:underline">orders and returns</a>
                <a href="#" class="hover:underline">macclub</a>
                @guest
                    <a href="{{ route('login') }}" class="hover:underline">login</a>
                @else
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center">
                            {{ Auth::user()->name }}
                            <svg class="ml-1 h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                            @if (Route::has('profile.edit'))
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile</a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Log Out</button>
                            </form>
                        </div>
                    </div>
                @endguest
            </div>
        </div>
    </div>

    <!-- Main navigation bar -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center py-4">
            <a href="{{ route('home') }}" class="text-2xl font-bold tracking-tighter">MAC-UFO</a>

            <div class="hidden md:flex space-x-6">
                <!-- MEN dropdown -->
                <div x-data="{ open: false, timeout: null }" class="relative">
                    <button @mouseenter="clearTimeout(timeout); open = true"
                            @mouseleave="timeout = setTimeout(() => { open = false }, 200)"
                            class="text-gray-800 hover:text-black font-medium">
                        MEN
                    </button>
                    <div x-show="open"
                         @mouseenter="clearTimeout(timeout); open = true"
                         @mouseleave="open = false"
                         class="absolute left-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                        <a href="{{ route('category', 'men-shoes') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Shoes</a>
                        <a href="{{ route('category', 'men-clothes') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Clothes</a>
                    </div>
                </div>

                <!-- WOMEN dropdown -->
                <div x-data="{ open: false, timeout: null }" class="relative">
                    <button @mouseenter="clearTimeout(timeout); open = true"
                            @mouseleave="timeout = setTimeout(() => { open = false }, 200)"
                            class="text-gray-800 hover:text-black font-medium">
                        WOMEN
                    </button>
                    <div x-show="open"
                         @mouseenter="clearTimeout(timeout); open = true"
                         @mouseleave="open = false"
                         class="absolute left-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                        <a href="{{ route('category', 'women-shoes') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Shoes</a>
                        <a href="{{ route('category', 'women-clothes') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Clothes</a>
                    </div>
                </div>

                <!-- KIDS dropdown -->
                <div x-data="{ open: false, timeout: null }" class="relative">
                    <button @mouseenter="clearTimeout(timeout); open = true"
                            @mouseleave="timeout = setTimeout(() => { open = false }, 200)"
                            class="text-gray-800 hover:text-black font-medium">
                        KIDS
                    </button>
                    <div x-show="open"
                         @mouseenter="clearTimeout(timeout); open = true"
                         @mouseleave="open = false"
                         class="absolute left-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                        <a href="{{ route('category', 'kids-shoes') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Shoes</a>
                        <a href="{{ route('category', 'kids-clothes') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Clothes</a>
                    </div>
                </div>

                <!-- static links -->
                <a href="#" class="text-gray-800 hover:text-black font-medium">NEW</a>
                <a href="#" class="text-gray-800 hover:text-black font-medium">SHOES</a>
                <a href="#" class="text-gray-800 hover:text-black font-medium">SPORTS</a>
                <a href="#" class="text-gray-800 hover:text-black font-medium">LIFESTYLE</a>
                <a href="#" class="text-gray-800 hover:text-black font-medium">SALE</a>
            </div>

            <div class="flex items-center space-x-4">
                <form action="{{ route('search') }}" method="GET" class="flex items-center">
                    <input type="text" name="q" placeholder="Search products..." class="border rounded-l px-3 py-1 text-sm focus:outline-none">
                    <button type="submit" class="bg-black text-white px-3 py-1 rounded-r text-sm">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </form>

                @auth
                    @php $cartCount = auth()->user()->cart?->items()->sum('quantity') ?? 0; @endphp
                    <a href="{{ route('cart.index') }}" class="relative text-gray-700 hover:text-black">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        @if($cartCount > 0)
                            <span class="absolute -top-2 -right-2 bg-black text-white text-xs rounded-full h-4 w-4 flex items-center justify-center">{{ $cartCount }}</span>
                        @endif
                    </a>
                @endauth
            </div>
        </div>
    </div>
    @auth
    @if(Auth::user()->is_admin)
        <a href="{{ route('admin.products.index') }}" class="text-gray-800 hover:text-black font-medium">Admin</a>
    @endif
@endauth
</nav>