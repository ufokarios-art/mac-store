<x-app-layout>
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb (كما هو) -->
        <nav class="text-sm mb-6">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-black">Home</a>
            @foreach($category->ancestors() as $ancestor)
                <span class="mx-2">/</span>
                <a href="{{ route('category', $ancestor->slug) }}" class="text-gray-500 hover:text-black">
                    {{ $ancestor->name }}
                </a>
            @endforeach
            <span class="mx-2">/</span>
            <span class="font-medium">{{ $category->name }}</span>
        </nav>

        <h1 class="text-3xl font-bold uppercase tracking-tight">
            {{ strtoupper($category->getRootParent()->name) }}'S {{ strtoupper($category->name) }}
        </h1>
        <p class="text-gray-500 text-sm mt-1">{{ $products->total() }} products</p>

        @if($category->description)
            <div class="mt-4 text-gray-600">
                {{ $category->description }}
                <a href="#" class="text-black underline ml-2">Show more</a>
            </div>
        @endif

        <!-- Subcategory links -->
        @if($category->children->count())
            <div class="mt-8 border-b border-gray-200">
                <ul class="flex space-x-6 overflow-x-auto pb-2">
                    @foreach($category->children as $child)
                        <li>
                            <a href="{{ route('category', $child->slug) }}" class="text-sm font-medium text-gray-700 hover:text-black whitespace-nowrap">
                                {{ $child->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Product Grid -->
        <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($products as $product)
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
            @empty
                <div class="col-span-full text-center py-12 text-gray-500">
                    No products found in this category.
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if(method_exists($products, 'links'))
            <div class="mt-8">
                {{ $products->links() }}
            </div>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const initialFavourites = @json(auth()->user()?->favourites()->pluck('product_id')->toArray() ?? []);

            document.querySelectorAll('.product-card').forEach(card => {
                const productId = parseInt(card.dataset.productId);
                const heartIcon = card.querySelector('.heart-icon');
                if (initialFavourites.includes(productId)) {
                    heartIcon.classList.remove('text-gray-400');
                    heartIcon.classList.add('text-red-500', 'fill-current');
                }
            });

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