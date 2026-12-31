@extends('layouts.public')
@section('title', 'Student Results & Toppers | Board, IIT JEE, NEET | Optimal Classes Varanasi')
@section('meta_description', 'Optimal Classes students consistently score 90%+ in Board exams. 100+ toppers from Kakarmatta, DLW, Varanasi in Class 10, Class 12, IIT JEE and NEET.')
@section('meta_keywords', 'optimal classes results varanasi, board exam toppers kakarmatta, IIT JEE NEET results varanasi coaching')

@section('content')
<!-- Results Header Section -->
<section class="bg-gradient-to-br from-[#1e2d5e] via-[#2c3e80] to-[#1e2d5e] py-16 sm:py-20 text-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold mb-4 tracking-tight">Our Wall of Fame</h1>
        <p class="text-base sm:text-xl text-slate-200 max-w-3xl mx-auto leading-relaxed font-medium">
            Celebrating the consistent excellence and hard work of our top performers.
        </p>

        @php
            $fameDir = public_path('images/fame');
            $files = is_dir($fameDir) ? scandir($fameDir) : [];
            $class12 = [];
            $class10 = [];

            foreach ($files as $file) {
                if ($file === '.' || $file === '..') continue;
                if (strpos($file, 'fame') === false) continue;

                $isClass10 = (strpos($file, '10') !== false || stripos($file, 'x') !== false) && (strpos($file, 'class 12') === false && strpos($file, 'class12') === false);
                $isClass12 = (strpos($file, '12') !== false || stripos($file, 'xii') !== false) && (strpos($file, 'class 10') === false && strpos($file, 'class10') === false);

                if ($isClass12) {
                    $class12[] = $file;
                } elseif ($isClass10) {
                    $class10[] = $file;
                }
            }

            sort($class12);
            sort($class10);
        @endphp

        <!-- Student Photo Grid Section -->
        <div class="fame-grid mt-12">
            @foreach($class12 as $file)
                <div class="fame-card ring-1 ring-white/20 shadow-lg bg-[#121b3d]">
                    <img src="{{ asset('images/fame/' . $file) }}" class="fame-image" alt="Class XII Top Scorer" loading="lazy">
                </div>
            @endforeach
            @foreach($class10 as $file)
                <div class="fame-card ring-1 ring-white/20 shadow-lg bg-[#121b3d]">
                    <img src="{{ asset('images/fame/' . $file) }}" class="fame-image" alt="Class X Top Scorer" loading="lazy">
                </div>
            @endforeach
        </div>
    </div>
</section>

<div class="bg-slate-50 py-14 sm:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Year Tabs -->
        <div class="flex flex-wrap justify-center gap-3 sm:gap-4 mb-12 sm:mb-16">
            @foreach([2026, 2025, 2024, 2023, 2022] as $year)
            <button
                type="button"
                onclick="showYear({{ $year }})"
                id="btn-{{ $year }}"
                class="year-btn px-6 sm:px-9 py-3 sm:py-3.5 rounded-2xl font-extrabold text-sm sm:text-base transition-all duration-200 border-2 {{ $year == 2026 ? 'bg-[#b45309] text-white border-[#b45309] shadow-lg' : 'bg-white text-[#2c3e80] border-slate-200 hover:border-[#2c3e80]' }}">
                {{ $year }}
            </button>
            @endforeach
        </div>

        <div class="relative">
            <!-- 2026 Results -->
            <div id="year-2026" class="year-content animate-fade-in">
                <div class="text-center mb-10">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Session 2025 - 2026</h2>
                    <div class="w-16 h-1.5 bg-[#d97706] mx-auto rounded-full mt-3"></div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8 max-w-5xl mx-auto">
                    <div class="card-modern p-6 sm:p-8 border-t-4 border-t-[#2c3e80]">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-11 h-11 bg-[#2c3e80] text-white rounded-xl flex items-center justify-center shadow-sm">
                                <span class="font-extrabold">12</span>
                            </div>
                            <h3 class="text-xl font-extrabold text-slate-900">Class 12 (Board)</h3>
                        </div>
                        <div class="space-y-3.5">
                            <div class="flex justify-between items-center p-4 bg-slate-50 border border-slate-200/70 rounded-xl">
                                <span class="text-sm font-semibold text-slate-700">Distinction (&gt;90%)</span>
                                <span class="text-2xl font-black text-[#2c3e80]">01</span>
                            </div>
                            <div class="flex justify-between items-center p-4 bg-slate-50 border border-slate-200/70 rounded-xl">
                                <span class="text-sm font-semibold text-slate-700">First Div (&gt;80%)</span>
                                <span class="text-2xl font-black text-[#2c3e80]">18</span>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-gradient-to-br from-[#2c3e80] to-[#1e2d5e] p-6 sm:p-8 shadow-xl text-white border-t-4 border-t-[#d97706]">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-11 h-11 bg-white/15 rounded-xl flex items-center justify-center border border-white/20">
                                <span class="font-extrabold text-amber-300">10</span>
                            </div>
                            <h3 class="text-xl font-extrabold">Class 10 (Board)</h3>
                        </div>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center p-4 bg-white/10 rounded-xl border border-white/10">
                                <span class="text-sm font-semibold text-slate-100">Merit (&gt;95%)</span>
                                <span class="text-2xl font-black text-amber-300">02</span>
                            </div>
                            <div class="flex justify-between items-center p-4 bg-white/10 rounded-xl border border-white/10">
                                <span class="text-sm font-semibold text-slate-100">Distinction (&gt;90%)</span>
                                <span class="text-2xl font-black text-amber-300">07</span>
                            </div>
                            <div class="flex justify-between items-center p-4 bg-white/10 rounded-xl border border-white/10">
                                <span class="text-sm font-semibold text-slate-100">First Div (&gt;80%)</span>
                                <span class="text-2xl font-black text-amber-300">31</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2025 Results -->
            <div id="year-2025" class="year-content hidden animate-fade-in">
                <div class="text-center mb-10">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Session 2024 - 2025</h2>
                    <div class="w-16 h-1.5 bg-[#d97706] mx-auto rounded-full mt-3"></div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8 max-w-5xl mx-auto">
                    <div class="card-modern p-6 sm:p-8 border-t-4 border-t-[#2c3e80]">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-11 h-11 bg-[#2c3e80] text-white rounded-xl flex items-center justify-center shadow-sm">
                                <span class="font-extrabold">12</span>
                            </div>
                            <h3 class="text-xl font-extrabold text-slate-900">Class 12 (Board)</h3>
                        </div>
                        <div class="space-y-3.5">
                            <div class="flex justify-between items-center p-4 bg-slate-50 border border-slate-200/70 rounded-xl">
                                <span class="text-sm font-semibold text-slate-700">Distinction (&gt;90%)</span>
                                <span class="text-2xl font-black text-[#2c3e80]">06</span>
                            </div>
                            <div class="flex justify-between items-center p-4 bg-slate-50 border border-slate-200/70 rounded-xl">
                                <span class="text-sm font-semibold text-slate-700">First Div (&gt;80%)</span>
                                <span class="text-2xl font-black text-[#2c3e80]">14</span>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-gradient-to-br from-[#2c3e80] to-[#1e2d5e] p-6 sm:p-8 shadow-xl text-white border-t-4 border-t-[#d97706]">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-11 h-11 bg-white/15 rounded-xl flex items-center justify-center border border-white/20">
                                <span class="font-extrabold text-amber-300">10</span>
                            </div>
                            <h3 class="text-xl font-extrabold">Class 10 (Board)</h3>
                        </div>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center p-4 bg-white/10 rounded-xl border border-white/10">
                                <span class="text-sm font-semibold text-slate-100">Merit (&gt;95%)</span>
                                <span class="text-2xl font-black text-amber-300">03</span>
                            </div>
                            <div class="flex justify-between items-center p-4 bg-white/10 rounded-xl border border-white/10">
                                <span class="text-sm font-semibold text-slate-100">Distinction (&gt;90%)</span>
                                <span class="text-2xl font-black text-amber-300">10</span>
                            </div>
                            <div class="flex justify-between items-center p-4 bg-white/10 rounded-xl border border-white/10">
                                <span class="text-sm font-semibold text-slate-100">First Div (&gt;80%)</span>
                                <span class="text-2xl font-black text-amber-300">30</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2024 Results -->
            <div id="year-2024" class="year-content hidden animate-fade-in">
                <div class="text-center mb-10">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Session 2023 - 2024</h2>
                    <div class="w-16 h-1.5 bg-[#d97706] mx-auto rounded-full mt-3"></div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8 max-w-5xl mx-auto">
                    <div class="card-modern p-6 sm:p-8 border-t-4 border-t-[#2c3e80]">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-11 h-11 bg-[#2c3e80] text-white rounded-xl flex items-center justify-center shadow-sm">
                                <span class="font-extrabold">12</span>
                            </div>
                            <h3 class="text-xl font-extrabold text-slate-900">Class 12 (Board)</h3>
                        </div>
                        <div class="space-y-3.5">
                            <div class="flex justify-between items-center p-4 bg-slate-50 border border-slate-200/70 rounded-xl">
                                <span class="text-sm font-semibold text-slate-700">Distinction (&gt;90%)</span>
                                <span class="text-2xl font-black text-[#2c3e80]">05</span>
                            </div>
                            <div class="flex justify-between items-center p-4 bg-slate-50 border border-slate-200/70 rounded-xl">
                                <span class="text-sm font-semibold text-slate-700">First Div (&gt;80%)</span>
                                <span class="text-2xl font-black text-[#2c3e80]">16</span>
                            </div>
                        </div>
                    </div>
                    <div class="rounded-2xl bg-gradient-to-br from-[#2c3e80] to-[#1e2d5e] p-6 sm:p-8 shadow-xl text-white border-t-4 border-t-[#d97706]">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-11 h-11 bg-white/15 rounded-xl flex items-center justify-center border border-white/20">
                                <span class="font-extrabold text-amber-300">10</span>
                            </div>
                            <h3 class="text-xl font-extrabold">Class 10 (Board)</h3>
                        </div>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center p-4 bg-white/10 rounded-xl border border-white/10">
                                <span class="text-sm font-semibold text-slate-100">Merit (&gt;95%)</span>
                                <span class="text-2xl font-black text-amber-300">01</span>
                            </div>
                            <div class="flex justify-between items-center p-4 bg-white/10 rounded-xl border border-white/10">
                                <span class="text-sm font-semibold text-slate-100">Distinction (&gt;90%)</span>
                                <span class="text-2xl font-black text-amber-300">04</span>
                            </div>
                            <div class="flex justify-between items-center p-4 bg-white/10 rounded-xl border border-white/10">
                                <span class="text-sm font-semibold text-slate-100">First Div (&gt;80%)</span>
                                <span class="text-2xl font-black text-amber-300">18</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2023 Results -->
            <div id="year-2023" class="year-content hidden animate-fade-in">
                <div class="text-center mb-10">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Session 2022 - 2023</h2>
                    <div class="w-16 h-1.5 bg-[#d97706] mx-auto rounded-full mt-3"></div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8 max-w-5xl mx-auto">
                    <div class="card-modern p-6 sm:p-8 border-t-4 border-t-[#2c3e80]">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-11 h-11 bg-[#2c3e80] text-white rounded-xl flex items-center justify-center shadow-sm">
                                <span class="font-extrabold">12</span>
                            </div>
                            <h3 class="text-xl font-extrabold text-slate-900">Class 12 (Board)</h3>
                        </div>
                        <div class="space-y-3.5">
                            <div class="flex justify-between items-center p-4 bg-slate-50 border border-slate-200/70 rounded-xl">
                                <span class="text-sm font-semibold text-slate-700">Merit (&gt;95%)</span>
                                <span class="text-2xl font-black text-[#2c3e80]">01</span>
                            </div>
                            <div class="flex justify-between items-center p-4 bg-slate-50 border border-slate-200/70 rounded-xl">
                                <span class="text-sm font-semibold text-slate-700">Distinction (&gt;90%)</span>
                                <span class="text-2xl font-black text-[#2c3e80]">03</span>
                            </div>
                            <div class="flex justify-between items-center p-4 bg-slate-50 border border-slate-200/70 rounded-xl">
                                <span class="text-sm font-semibold text-slate-700">First Div (&gt;80%)</span>
                                <span class="text-2xl font-black text-[#2c3e80]">10</span>
                            </div>
                        </div>
                    </div>
                    <div class="rounded-2xl bg-gradient-to-br from-[#2c3e80] to-[#1e2d5e] p-6 sm:p-8 shadow-xl text-white border-t-4 border-t-[#d97706]">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-11 h-11 bg-white/15 rounded-xl flex items-center justify-center border border-white/20">
                                <span class="font-extrabold text-amber-300">10</span>
                            </div>
                            <h3 class="text-xl font-extrabold">Class 10 (Board)</h3>
                        </div>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center p-4 bg-white/10 rounded-xl border border-white/10">
                                <span class="text-sm font-semibold text-slate-100">Merit (&gt;95%)</span>
                                <span class="text-2xl font-black text-amber-300">01</span>
                            </div>
                            <div class="flex justify-between items-center p-4 bg-white/10 rounded-xl border border-white/10">
                                <span class="text-sm font-semibold text-slate-100">Distinction (&gt;90%)</span>
                                <span class="text-2xl font-black text-amber-300">03</span>
                            </div>
                            <div class="flex justify-between items-center p-4 bg-white/10 rounded-xl border border-white/10">
                                <span class="text-sm font-semibold text-slate-100">First Div (&gt;80%)</span>
                                <span class="text-2xl font-black text-amber-300">12</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2022 Results -->
            <div id="year-2022" class="year-content hidden animate-fade-in">
                <div class="text-center mb-10">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Session 2021 - 2022</h2>
                    <div class="w-16 h-1.5 bg-[#d97706] mx-auto rounded-full mt-3"></div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8 max-w-5xl mx-auto">
                    <div class="card-modern p-6 sm:p-8 border-t-4 border-t-[#2c3e80]">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-11 h-11 bg-[#2c3e80] text-white rounded-xl flex items-center justify-center shadow-sm">
                                <span class="font-extrabold">12</span>
                            </div>
                            <h3 class="text-xl font-extrabold text-slate-900">Class 12 (Board)</h3>
                        </div>
                        <div class="space-y-3.5">
                            <div class="flex justify-between items-center p-4 bg-slate-50 border border-slate-200/70 rounded-xl">
                                <span class="text-sm font-semibold text-slate-700">Distinction (&gt;90%)</span>
                                <span class="text-2xl font-black text-[#2c3e80]">04</span>
                            </div>
                            <div class="flex justify-between items-center p-4 bg-slate-50 border border-slate-200/70 rounded-xl">
                                <span class="text-sm font-semibold text-slate-700">First Div (&gt;80%)</span>
                                <span class="text-2xl font-black text-[#2c3e80]">08</span>
                            </div>
                        </div>
                    </div>
                    <div class="rounded-2xl bg-gradient-to-br from-[#2c3e80] to-[#1e2d5e] p-6 sm:p-8 shadow-xl text-white border-t-4 border-t-[#d97706]">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-11 h-11 bg-white/15 rounded-xl flex items-center justify-center border border-white/20">
                                <span class="font-extrabold text-amber-300">10</span>
                            </div>
                            <h3 class="text-xl font-extrabold">Class 10 (Board)</h3>
                        </div>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center p-4 bg-white/10 rounded-xl border border-white/10">
                                <span class="text-sm font-semibold text-slate-100">Merit (&gt;95%)</span>
                                <span class="text-2xl font-black text-amber-300">01</span>
                            </div>
                            <div class="flex justify-between items-center p-4 bg-white/10 rounded-xl border border-white/10">
                                <span class="text-sm font-semibold text-slate-100">Distinction (&gt;90%)</span>
                                <span class="text-2xl font-black text-amber-300">02</span>
                            </div>
                            <div class="flex justify-between items-center p-4 bg-white/10 rounded-xl border border-white/10">
                                <span class="text-sm font-semibold text-slate-100">First Div (&gt;80%)</span>
                                <span class="text-2xl font-black text-amber-300">08</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SEO Copy Section -->
        <div class="mt-16 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-10 max-w-5xl mx-auto">
            <h2 class="text-2xl font-extrabold text-slate-900 mb-6">
                Why Our Results Speak for Themselves
            </h2>
            <p class="text-slate-600 mb-4 leading-relaxed">
                At Optimal Classes, Kakarmatta Varanasi, our students
                consistently achieve outstanding results in CBSE and ICSE
                board examinations. From Anas Siddiqui scoring 96% to
                Khushi Yadav, Anant Srivastava and Khushi Raj all scoring
                96.2% — our toppers speak for themselves.
            </p>
            <p class="text-slate-600 mb-4 leading-relaxed">
                In Session 2025-26, Kartikey Tripathi scored 94.6% in
                Class XII PCM, Harshit Tiwari scored 92% in Class X,
                Arohi Rai scored 91.6% and multiple students crossed
                90% in both Class 10 and Class 12 boards.
            </p>
            <p class="text-slate-600 mb-4 leading-relaxed">
                Our structured approach combining weekly Sunday tests,
                dedicated doubt sessions and customized study material
                ensures every student from Kakarmatta, DLW, BLW,
                Sunderpur and across Varanasi reaches their full potential.
            </p>
            <p class="text-slate-600 leading-relaxed">
                Join the growing list of 100+ toppers who have achieved
                their dreams with Optimal Classes.
            </p>
        </div>
    </div>
</div>

<script>
function showYear(year) {
    document.querySelectorAll('.year-content').forEach(el => el.classList.add('hidden'));
    document.getElementById('year-' + year).classList.remove('hidden');

    document.querySelectorAll('.year-btn').forEach(btn => {
        btn.classList.remove('bg-[#b45309]', 'text-white', 'border-[#b45309]', 'shadow-lg');
        btn.classList.add('bg-white', 'text-[#2c3e80]', 'border-slate-200');
    });

    const activeBtn = document.getElementById('btn-' + year);
    activeBtn.classList.add('bg-[#b45309]', 'text-white', 'border-[#b45309]', 'shadow-lg');
    activeBtn.classList.remove('bg-white', 'text-[#2c3e80]', 'border-slate-200');
}
</script>

<style>
.fame-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
}

@media (max-width: 992px) {
    .fame-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media (max-width: 576px) {
    .fame-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }
}

.fame-card {
    border-radius: 14px;
    aspect-ratio: 3/4;
    overflow: hidden;
}

.fame-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

@keyframes fade-in {
    from { opacity: 0; transform: scale(0.98); }
    to { opacity: 1; transform: scale(1); }
}
.animate-fade-in {
    animation: fade-in 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}
</style>
@endsection
