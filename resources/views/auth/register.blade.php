<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="mb-4">
            <label for="name" class="block text-sm font-bold text-slate-800 mb-1.5">Full Name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition @error('name') border-red-500 @enderror">
            @error('name')
                <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <!-- Username -->
        <div class="mb-4">
            <label for="email_username" class="block text-sm font-bold text-slate-800 mb-1.5">Username</label>
            <div class="flex rounded-xl shadow-sm">
                <input id="email_username" type="text" name="email_username" value="{{ old('email_username') }}" required autocomplete="username" placeholder="john_doe"
                    class="flex-1 min-w-0 block w-full px-3.5 py-2.5 bg-slate-50 rounded-none rounded-l-xl text-sm text-slate-900 border border-slate-300 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition @error('email_username') border-red-500 @enderror">
                <span class="inline-flex items-center px-3 rounded-r-xl border border-l-0 border-slate-300 bg-slate-100 text-slate-600 text-sm font-semibold">
                    @gmail.com
                </span>
            </div>
            @error('email_username')
                <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-4">
            <label for="password" class="block text-sm font-bold text-slate-800 mb-1.5">Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition @error('password') border-red-500 @enderror">
            @error('password')
                <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="mb-4">
            <label for="password_confirmation" class="block text-sm font-bold text-slate-800 mb-1.5">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition">
        </div>

        <!-- Phone -->
        <div class="mb-4">
            <label for="phone" class="block text-sm font-bold text-slate-800 mb-1.5">Phone Number (Optional)</label>
            <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" minlength="10" maxlength="10" pattern="[0-9]{10}"
                class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition @error('phone') border-red-500 @enderror">
            @error('phone')
                <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <!-- Class -->
        <div class="mb-4">
            <label for="class_id" class="block text-sm font-bold text-slate-800 mb-1.5">Class</label>
            <select id="class_id" name="class_id" required
                class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition @error('class_id') border-red-500 @enderror">
                <option value="">Select your class</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ old('class_id') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                @endforeach
            </select>
            @error('class_id')
                <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <!-- Parent Name -->
        <div class="mb-4">
            <label for="parent_name" class="block text-sm font-bold text-slate-800 mb-1.5">Parent's Name</label>
            <input id="parent_name" type="text" name="parent_name" value="{{ old('parent_name') }}" required
                class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition @error('parent_name') border-red-500 @enderror">
            @error('parent_name')
                <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <!-- Parent Phone -->
        <div class="mb-6">
            <label for="parent_phone" class="block text-sm font-bold text-slate-800 mb-1.5">Parent's Phone</label>
            <input id="parent_phone" type="tel" name="parent_phone" value="{{ old('parent_phone') }}" required minlength="10" maxlength="10" pattern="[0-9]{10}"
                class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition @error('parent_phone') border-red-500 @enderror">
            @error('parent_phone')
                <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col gap-4">
            <button type="submit" class="btn-accent w-full py-3 text-sm sm:text-base">
                Create Account
            </button>

            <p class="text-center text-sm text-slate-600 mt-1">
                Already have an account?
                <a href="{{ route('login') }}" class="text-[#2c3e80] font-bold hover:text-[#b45309] hover:underline transition">Login</a>
            </p>
        </div>
    </form>
</x-guest-layout>
