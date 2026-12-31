<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Error Alert -->
    @if ($errors->any() || session('error') || request()->get('expired'))
        <div class="mb-5 p-4 bg-red-50 border border-red-200 rounded-xl">
            @if (session('error'))
                <p class="text-red-800 text-sm font-semibold">{{ session('error') }}</p>
            @elseif (request()->get('expired'))
                <p class="text-red-800 text-sm font-semibold">⚠️ Your session expired. Please login again.</p>
            @endif
            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    <p class="text-red-700 text-sm">{{ $error }}</p>
                @endforeach
            @endif
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-4">
            <label for="email" class="block text-sm font-bold text-slate-800 mb-1.5">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition @error('email') border-red-500 @enderror">
            @error('email')
                <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-5">
            <label for="password" class="block text-sm font-bold text-slate-800 mb-1.5">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition @error('password') border-red-500 @enderror">
            @error('password')
                <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="flex flex-wrap items-center justify-between gap-2 mb-6">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-[#2c3e80] shadow-sm focus:ring-[#2c3e80]" name="remember">
                <span class="ms-2 text-sm text-slate-700">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm font-semibold text-[#2c3e80] hover:text-[#b45309] hover:underline transition" href="{{ route('password.request') }}">
                    {{ __('Forgot password?') }}
                </a>
            @endif
        </div>

        <div class="flex flex-col gap-4">
            <button type="submit" class="btn-accent w-full py-3 text-sm sm:text-base">
                Login to Dashboard
            </button>

            <p class="text-center text-sm text-slate-600 mt-1">
                Don't have an account?
                <a href="{{ route('register') }}" class="text-[#2c3e80] font-bold hover:text-[#b45309] hover:underline transition">Register</a>
            </p>
        </div>
    </form>
</x-guest-layout>
