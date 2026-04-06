<x-guest-layout>
    <div class="max-w-md mx-auto py-12">
        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <h1 class="text-2xl font-bold tracking-tight text-gray-900 mb-6">LOG IN</h1>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Address -->
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                    class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @else
                    <p class="mt-1 text-sm text-gray-500">Please enter a valid e-mail address</p>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password *</label>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                    class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('password') border-red-500 @enderror">
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Forgot Password & Remember Me Row -->
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center">
                    <input id="remember_me" type="checkbox" name="remember"
                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                    <label for="remember_me" class="ml-2 block text-sm text-gray-700">
                        Keep me logged in. <a href="#" class="text-gray-500 underline">More info</a>
                    </label>
                </div>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm font-medium text-gray-700 hover:text-gray-900">
                        FORGOT PASSWORD
                    </a>
                @endif
            </div>

            <!-- Login Button -->
            <div class="mb-4">
                <button type="submit"
                    class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-black hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                    LOG IN →
                </button>
            </div>

            <!-- Sign Up Button -->
            <div class="mb-6">
                <a href="{{ route('register') }}"
                    class="w-full flex justify-center py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    SIGN UP
                </a>
            </div>

            <!-- Social Login Buttons (Placeholder) -->
            <div class="mb-6">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-300"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-white text-gray-500">Or continue with</span>
                    </div>
                </div>
                <div class="mt-4 flex gap-4">
                    <a href="#" class="flex-1 inline-flex justify-center py-2 px-4 border border-gray-300 rounded-md shadow-sm bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">
                        FACEBOOK
                    </a>
                    <a href="#" class="flex-1 inline-flex justify-center py-2 px-4 border border-gray-300 rounded-md shadow-sm bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">
                        GOOGLE
                    </a>
                </div>
            </div>

            <!-- Terms & Conditions -->
            <p class="text-center text-xs text-gray-500">
                I have read and accepted
                <a href="#" class="text-gray-700 underline">adiClub Terms & Conditions</a>
                and the
                <a href="#" class="text-gray-700 underline">adidas Privacy Notice</a>
            </p>
        </form>
    </div>
</x-guest-layout>