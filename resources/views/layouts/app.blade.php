<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
          <link rel="stylesheet" href="{{ asset('build/assets/app-N2q06ORe.css') }}">
          <script type="module" src="{{ asset('build/assets/app-BIJoUbyE.js') }}"></script>
          </head>
           <body class="font-sans antialiased">
           <div class="font-sans antialiased bg-white">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                <main>
    {{ $slot }}
</main>
               <footer class="bg-gray-100 border-t mt-12 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Company -->
            <div>
                <h3 class="font-bold mb-2">Company</h3>
                <ul class="text-sm text-gray-600 space-y-1">
                    <li><a href="#" class="hover:text-black">About us</a></li>
                    <li><a href="#" class="hover:text-black">Careers</a></li>
                    <li><a href="#" class="hover:text-black">Sustainability</a></li>
                </ul>
            </div>
            <meta name="csrf-token" content="{{ csrf_token() }}">
            <!-- Support -->
            <div>
                <h3 class="font-bold mb-2">Support</h3>
                <ul class="text-sm text-gray-600 space-y-1">
                    <li><a href="#" class="hover:text-black">Help & FAQ</a></li>
                    <li><a href="#" class="hover:text-black">Returns</a></li>
                    <li><a href="#" class="hover:text-black">Order tracking</a></li>
                </ul>
            </div>

            <!-- Legal -->
            <div>
                <h3 class="font-bold mb-2">Legal</h3>
                <ul class="text-sm text-gray-600 space-y-1">
                    <li><a href="#" class="hover:text-black">Privacy policy</a></li>
                    <li><a href="#" class="hover:text-black">Terms of use</a></li>
                </ul>
            </div>

            <!-- Follow us -->
            <div>
                <h3 class="font-bold mb-2">Follow us</h3>
                <div class="flex space-x-4">
                    <a href="#" class="text-gray-600 hover:text-black">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.879v-6.99h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.99C18.343 21.128 22 16.991 22 12z"/>
                        </svg>
                    </a>
                    <a href="#" class="text-gray-600 hover:text-black">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.937 4.937 0 004.604 3.417 9.868 9.868 0 01-6.102 2.104c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 0021.67-12.08c0-.21-.005-.42-.015-.63a9.936 9.936 0 002.46-2.548z"/>
                        </svg>
                    </a>
                    <a href="#" class="text-gray-600 hover:text-black">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 1.366.062 2.633.336 3.608 1.31.975.975 1.248 2.242 1.31 3.608.058 1.266.07 1.646.07 4.85s-.012 3.584-.07 4.85c-.062 1.366-.336 2.633-1.31 3.608-.975.975-2.242 1.248-3.608 1.31-1.266.058-1.646.07-4.85.07s-3.584-.012-4.85-.07c-1.366-.062-2.633-.336-3.608-1.31-.975-.975-1.248-2.242-1.31-3.608-.058-1.266-.07-1.646-.07-4.85s.012-3.584.07-4.85c.062-1.366.336-2.633 1.31-3.608.975-.975 2.242-1.248 3.608-1.31 1.266-.058 1.646-.07 4.85-.07z"/>
                            <path d="M12 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8z"/>
                            <circle cx="18.406" cy="5.594" r="1.44"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
        <div class="mt-8 text-center text-xs text-gray-500">
            © {{ date('Y') }} Mac Store. All rights reserved.
        </div>
    </div>
</footer>

<script>
    window.initialFavourites = @json(auth()->user()?->favourites()->pluck('product_id')->toArray() ?? []);
</script>
    </body>
</html>