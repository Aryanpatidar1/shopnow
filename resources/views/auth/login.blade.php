<x-guest-layout>
    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-semibold text-gray-300 mb-2 pl-1">Email Address</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <i class="fas fa-envelope text-gray-500"></i>
                </div>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                    class="input-glass w-full rounded-xl py-3.5 pl-11 pr-4 text-sm" placeholder="hello@example.com">
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-pink-500 text-sm pl-1" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex justify-between items-center mb-2 pl-1 pr-1">
                <label for="password" class="block text-sm font-semibold text-gray-300">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-purple-400 hover:text-pink-400 transition-colors">
                        Forgot password?
                    </a>
                @endif
            </div>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <i class="fas fa-lock text-gray-500"></i>
                </div>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                    class="input-glass w-full rounded-xl py-3.5 pl-11 pr-4 text-sm" placeholder="••••••••">
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-pink-500 text-sm pl-1" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center pl-1">
            <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 rounded bg-gray-900 border-gray-700 text-purple-500 focus:ring-purple-500 focus:ring-offset-gray-900 cursor-pointer">
            <label for="remember_me" class="ml-2 text-sm text-gray-400 cursor-pointer select-none">Remember me for 30 days</label>
        </div>

        <!-- Submit -->
        <button type="submit" class="btn-gradient w-full text-white font-bold rounded-xl py-4 flex justify-center items-center gap-2 mt-4 text-sm tracking-wide">
            Sign In <i class="fas fa-arrow-right text-xs"></i>
        </button>

        <p class="text-center text-sm text-gray-500 mt-8">
            Don't have an account? 
            <a href="{{ route('register') }}" class="font-bold text-white hover:text-purple-400 transition-colors">Sign up now</a>
        </p>
    </form>
</x-guest-layout>
