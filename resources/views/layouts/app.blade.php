<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Optimal Classes') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-50 text-slate-700 selection:bg-[#2c3e80] selection:text-white" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">
    <!-- Mobile Sidebar Backdrop -->
    <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-40 lg:hidden" x-cloak></div>

    <!-- Sidebar -->
    <aside :class="sidebarOpen && '!translate-x-0'"
        class="-translate-x-full lg:translate-x-0 fixed left-0 top-0 h-screen w-64 bg-gradient-to-b from-[#121b3d] via-[#1e2d5e] to-[#2c3e80] text-white z-50 transition-transform duration-300 ease-in-out shadow-2xl overflow-y-auto border-r border-white/10">

        <!-- Logo Area -->
        <div class="h-16 flex items-center justify-between px-5 border-b border-white/10">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 rounded-lg focus-visible:outline-none">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-[#d97706] text-white font-extrabold text-sm shadow-sm">OC</span>
                <span class="text-lg font-extrabold tracking-tight text-white">Optimal Classes</span>
            </a>
            <button type="button" aria-label="Close menu" @click="sidebarOpen = false" class="p-1.5 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 lg:hidden transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <!-- Navigation Links -->
        <nav class="mt-4 pb-6 space-y-1" aria-label="Portal Navigation">
            @stack('sidebar-links')
        </nav>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="lg:ml-64 min-h-screen min-w-0 flex flex-col">
        <!-- Navbar -->
        <header class="bg-white/95 backdrop-blur-md border-b border-slate-200/80 h-16 flex items-center justify-between px-4 sm:px-6 sticky top-0 z-30 shadow-sm">
            <div class="flex items-center gap-3 min-w-0">
                <!-- Hamburger -->
                <button type="button" aria-label="Open menu" @click="sidebarOpen = true" class="p-2 -ml-1 rounded-xl border border-slate-200 bg-white lg:hidden text-slate-700 hover:bg-slate-100 hover:text-[#2c3e80] transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <h2 class="text-base sm:text-lg font-extrabold text-slate-900 lg:hidden truncate">Dashboard</h2>
            </div>

            <!-- User Menu -->
            <div class="flex items-center gap-3 sm:gap-4 shrink-0">
                <div class="hidden sm:flex flex-col items-end">
                    <span class="text-sm font-bold text-slate-900 leading-tight">{{ Auth::user()->name }}</span>
                    <span class="inline-flex items-center rounded-full bg-[#eef2fb] text-[#2c3e80] px-2.5 py-0.5 text-[11px] font-bold capitalize mt-0.5">{{ Auth::user()->role }}</span>
                </div>

                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 text-slate-600 hover:text-red-700 hover:bg-red-50 hover:border-red-200 transition text-xs sm:text-sm font-semibold" title="Logout">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        <span class="hidden sm:inline">Logout</span>
                    </button>
                </form>
            </div>
        </header>

        <!-- Page Content -->
        <main class="p-4 sm:p-6 lg:p-8 flex-grow min-w-0">
            <!-- Error Alert -->
            @if ($errors->any() || session('error'))
                <div class="mb-6 p-4 bg-red-50 border border-red-200 border-l-4 border-l-red-600 rounded-xl shadow-sm">
                    @if (session('error'))
                        <p class="text-red-800 text-sm font-semibold">{{ session('error') }}</p>
                    @endif
                    @if ($errors->any())
                        @foreach ($errors->all() as $error)
                            <p class="text-red-700 text-sm">{{ $error }}</p>
                        @endforeach
                    @endif
                </div>
            @endif

            <!-- Success Alert -->
            @if (session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 border-l-4 border-l-emerald-600 rounded-xl shadow-sm">
                    <p class="text-emerald-800 text-sm font-semibold">{{ session('success') }}</p>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-slate-200/80 py-5 px-4 text-center">
            <p class="text-xs sm:text-sm text-slate-500">Optimal Classes &copy; {{ date('Y') }}. All rights reserved.</p>
        </footer>
    </div>

    @stack('scripts')
</body>
</html>
