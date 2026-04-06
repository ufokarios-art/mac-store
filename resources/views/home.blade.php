<x-app-layout>
    <!-- Hero Section (كما هو) -->
    <div class="bg-gray-100">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8 text-center">
            <div class="mb-6 text-sm text-gray-600">
                Buy2Get20%Off | Buy3Get30%Off | Buy4Get40%Off. <a href="#" class="underline font-medium">Shop Now</a>
            </div>
            <h2 class="text-4xl font-bold tracking-tight text-gray-900 sm:text-5xl md:text-6xl">
                Your favorite pairs,<br />your favorite week.
            </h2>
            <p class="mt-4 text-xl text-gray-600">SNEAKERS WEEK</p>
            <div class="mt-6">
                <a href="#" class="inline-block bg-black text-white px-8 py-3 rounded-md font-medium hover:bg-gray-800 transition">SHOP NOW</a>
            </div>
            <div class="mt-8 text-sm text-gray-500">
                30% OFF ON SELECTED SNEAKERS
            </div>
        </div>
    </div>

    <!-- Product Grid -->
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($products as $product)
                <div class="product-card group relative" data-product-id="{{ $product->id }}">
                    <div class="w-full min-h-80 bg-gray-200 rounded-lg overflow-hidden relative">
                        <a href="{{ url('/product/' . $product->slug) }}" class="block w-full h-full">
                            <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:opacity-75">
                        </a>
                        <button class="favourite-btn absolute top-2 right-2 p-2 rounded-full bg-white shadow hover:bg-gray-100 z-10">
                            <svg class="heart-icon h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                        </button>
                    </div>
                    <div class="mt-4 flex justify-between">
                        <div>
                            <h3 class="text-sm text-gray-700">
                                <a href="{{ url('/product/' . $product->slug) }}">
                                    {{ $product->name }}
                                </a>
                            </h3>
                            <p class="mt-1 text-sm text-gray-500">{{ $product->category->name }}</p>
                        </div>
                        <p class="text-sm font-medium text-gray-900">${{ number_format($product->price, 2) }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Get initial favourites from server
            const initialFavourites = @json(auth()->user()?->favourites()->pluck('product_id')->toArray() ?? []);

            // Set initial heart colours
            document.querySelectorAll('.product-card').forEach(card => {
                const productId = parseInt(card.dataset.productId);
                const heartIcon = card.querySelector('.heart-icon');
                if (initialFavourites.includes(productId)) {
                    heartIcon.classList.remove('text-gray-400');
                    heartIcon.classList.add('text-red-500', 'fill-current');
                }
            });

            // Handle heart clicks
            document.querySelectorAll('.favourite-btn').forEach(btn => {
                btn.addEventListener('click', async function(e) {
                    e.preventDefault();
                    e.stopPropagation(); // Prevents navigating to product page

                    const card = this.closest('.product-card');
                    const productId = card.dataset.productId;
                    const heartIcon = this.querySelector('.heart-icon');

                    try {
                        const response = await fetch(`/favourite/toggle/${productId}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                            }
                        });
                        const data = await response.json();

                        if (data.favourited) {
                            heartIcon.classList.remove('text-gray-400');
                            heartIcon.classList.add('text-red-500', 'fill-current');
                        } else {
                            heartIcon.classList.remove('text-red-500', 'fill-current');
                            heartIcon.classList.add('text-gray-400');
                        }
                    } catch (error) {
                        console.error('Error toggling favourite:', error);
                    }
                });
            });
        });
    </script>
    <script>
    // Pass initial favourites from Laravel to JavaScript
    window.initialFavourites = @json(auth()->user()?->favourites()->pluck('product_id')->toArray() ?? []);

    document.addEventListener('DOMContentLoaded', function() {
        // Colour hearts based on initial favourites
        document.querySelectorAll('.product-card').forEach(card => {
            const productId = parseInt(card.dataset.productId);
            const heartIcon = card.querySelector('.heart-icon');
            if (window.initialFavourites.includes(productId)) {
                heartIcon.classList.remove('text-gray-400');
                heartIcon.classList.add('text-red-500', 'fill-current');
            }
        });

        // Handle heart clicks
        document.querySelectorAll('.favourite-btn').forEach(btn => {
            btn.addEventListener('click', async function(e) {
                e.preventDefault();
                e.stopPropagation();

                const card = this.closest('.product-card');
                const productId = card.dataset.productId;
                const heartIcon = this.querySelector('.heart-icon');

                try {
                    const response = await fetch(`/favourite/toggle/${productId}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                        }
                    });
                    const data = await response.json();

                    if (data.favourited) {
                        heartIcon.classList.remove('text-gray-400');
                        heartIcon.classList.add('text-red-500', 'fill-current');
                    } else {
                        heartIcon.classList.remove('text-red-500', 'fill-current');
                        heartIcon.classList.add('text-gray-400');
                    }
                } catch (error) {
                    console.error('Error toggling favourite:', error);
                }
            });
        });
    });
</script>
</x-app-layout>