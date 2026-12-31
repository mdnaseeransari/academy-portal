<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Optimal Classes - Authentication</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gradient-to-br from-[#121b3d] via-[#2c3e80] to-[#1e2d5e] text-slate-900">
    <div class="min-h-screen flex flex-col justify-center items-center px-4 sm:px-6 py-10 sm:py-12">
        <div class="w-full sm:max-w-md bg-white rounded-2xl shadow-2xl border border-slate-200/80 border-t-4 border-t-[#d97706] p-6 sm:p-8 overflow-hidden">
            <div class="flex flex-col items-center mb-7">
                <a href="{{ url('/') }}" class="inline-flex flex-col items-center gap-2 rounded-xl p-1">
                    <img src="{{ asset('images/logo-optimal-classes.webp') }}" alt="Optimal Classes" class="h-11 w-auto">
                    <span class="text-xl sm:text-2xl font-extrabold text-[#2c3e80] tracking-tight">Optimal Classes</span>
                </a>
            </div>

            <!-- Error Alert -->
            @if ($errors->any() || session('error'))
                <div class="mb-5 p-4 bg-red-50 border border-red-200 rounded-xl">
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

            {{ $slot }}
        </div>
    </div>
</body>
</html>
