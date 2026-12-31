@extends('layouts.public')
@section('title', 'Courses & Fee 2027-28 | Class 6-12, IIT JEE, NEET | Optimal Classes Varanasi')
@section('meta_description', 'Coaching fee for Class 6-12, IIT JEE and NEET at Optimal Classes Kakarmatta Varanasi. Session 2027-28 starts at ₹23,400 with easy installments available.')
@section('meta_keywords', 'coaching fee varanasi, IIT JEE coaching fee varanasi, NEET coaching fee kakarmatta, class 6 to 12 fee varanasi')

@section('content')
<!-- Page Header -->
<section class="bg-gradient-to-br from-[#1e2d5e] via-[#2c3e80] to-[#1e2d5e] text-white py-14 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-flex items-center rounded-full bg-amber-400/20 border border-amber-300/40 px-4 py-1 text-xs font-bold uppercase tracking-widest text-amber-200 mb-4">
            Session 2027-28
        </span>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight mb-3">Courses &amp; Fee Structure</h1>
        <p class="text-base sm:text-lg text-slate-200">Session 2027-28</p>
    </div>
</section>

<div class="bg-slate-50 py-14 sm:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Classes 6-10 -->
        <div class="mb-16 sm:mb-20">
            <div class="flex items-center gap-4 mb-8 sm:mb-10">
                <div class="w-12 h-12 bg-[#2c3e80] text-white rounded-2xl flex items-center justify-center shadow-md shrink-0">
                    <svg class="w-6 h-6 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Secondary Division (Class 6 - 10)</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                @php
                    $secondaryCourses = [
                        ['title' => 'Pre-Foundation', 'class' => 'Class VI', 'desc' => 'Build a strong Pre-foundation with our tailored program.', 'fee' => '23,400', 'inst' => ['9,500', '9,500', '4,400']],
                        ['title' => 'Foundation', 'class' => 'Class VII', 'desc' => 'Build a strong foundation with our tailored program.', 'fee' => '23,400', 'inst' => ['9,500', '9,500', '4,400']],
                        ['title' => 'Spark', 'class' => 'Class VIII', 'desc' => 'Ignite the spark of learning with our advanced curriculum.', 'fee' => '23,400', 'inst' => ['9,500', '9,500', '4,400']],
                        ['title' => 'Maverick', 'class' => 'Class IX', 'desc' => 'Empower young minds to excel with comprehensive learning.', 'fee' => '32,000', 'inst' => ['12,800', '12,800', '6,400']],
                        ['title' => 'Ace', 'class' => 'Class X', 'desc' => 'Achieve excellence and ace your board exams with expert guidance.', 'fee' => '32,000', 'inst' => ['12,800', '12,800', '6,400']],
                    ];
                @endphp

                @foreach($secondaryCourses as $course)
                <div class="group card-modern overflow-hidden flex flex-col">
                    <!-- Coloured Header -->
                    <div class="bg-gradient-to-r from-[#2c3e80] to-[#1e2d5e] text-white px-6 py-5 border-b-4 border-[#d97706]">
                        <span class="inline-block rounded-full bg-white/15 px-3 py-0.5 text-[11px] font-bold uppercase tracking-widest text-amber-200 mb-2">{{ $course['class'] }}</span>
                        <h3 class="text-2xl font-extrabold">{{ $course['title'] }}</h3>
                    </div>

                    <div class="p-6 sm:p-7 flex flex-col flex-1">
                        <p class="text-slate-600 text-sm leading-relaxed mb-6">{{ $course['desc'] }}</p>

                        <div class="mt-auto">
                            <div class="rounded-2xl bg-[#eef2fb]/70 border border-[#2c3e80]/15 p-5 mb-5">
                                <div class="flex items-baseline gap-1">
                                    <span class="text-[#2c3e80] text-lg font-extrabold">₹</span>
                                    <span class="text-4xl font-black text-[#2c3e80] tracking-tight">{{ $course['fee'] }}</span>
                                    <span class="text-slate-600 text-xs font-semibold ml-1">/ session</span>
                                </div>
                            </div>
                            <div class="space-y-2.5 pt-2 border-t border-slate-200/80">
                                @foreach($course['inst'] as $index => $amt)
                                <div class="flex justify-between items-center text-sm">
                                    <span class="text-slate-600 font-medium">Installment {{ $index + 1 }}</span>
                                    <span class="font-bold text-slate-900">₹{{ $amt }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Classes 11-12 -->
        <div class="mb-16 sm:mb-20">
            <div class="flex items-center gap-4 mb-8 sm:mb-10">
                <div class="w-12 h-12 bg-[#b45309] text-white rounded-2xl flex items-center justify-center shadow-md shrink-0">
                    <svg class="w-6 h-6 text-amber-100" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Senior Division (Class 11 - 12)</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
                @php
                    $seniorCourses = [
                        ['title' => 'Pioneers', 'class' => 'Class XI', 'desc' => 'Lead the way with in-depth preparation for Class XI and competitive exams.', 'fee' => '48,000', 'inst' => ['19,200', '19,200', '9,600']],
                        ['title' => 'Gurus', 'class' => 'Class XII', 'desc' => 'Master your subjects with advanced learning strategies for board success.', 'fee' => '48,000', 'inst' => ['19,200', '19,200', '9,600']],
                    ];
                @endphp

                @foreach($seniorCourses as $course)
                <div class="group card-modern overflow-hidden flex flex-col">
                    <!-- Coloured Header -->
                    <div class="bg-gradient-to-r from-[#2c3e80] to-[#1e2d5e] text-white px-7 py-6 border-b-4 border-[#d97706]">
                        <span class="inline-block rounded-full bg-white/15 px-3 py-0.5 text-[11px] font-bold uppercase tracking-widest text-amber-200 mb-2">{{ $course['class'] }}</span>
                        <h3 class="text-2xl sm:text-3xl font-extrabold">{{ $course['title'] }}</h3>
                    </div>

                    <div class="p-7 sm:p-8 flex flex-col flex-1">
                        <p class="text-slate-600 leading-relaxed mb-6">{{ $course['desc'] }}</p>

                        <div class="mt-auto">
                            <div class="rounded-2xl bg-[#eef2fb]/70 border border-[#2c3e80]/15 p-6 mb-6">
                                <div class="flex flex-wrap items-baseline gap-2">
                                    <span class="text-slate-700 text-sm font-bold">Total Fee: ₹</span>
                                    <span class="text-4xl sm:text-5xl font-black text-[#2c3e80] tracking-tight">{{ $course['fee'] }}</span>
                                </div>
                            </div>
                            <div class="grid grid-cols-3 gap-3 sm:gap-4 pt-4 border-t border-slate-200/80">
                                @foreach($course['inst'] as $index => $amt)
                                <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-3 text-center">
                                    <p class="text-[11px] text-slate-600 font-bold uppercase mb-1">Inst. {{ $index + 1 }}</p>
                                    <p class="text-sm sm:text-base font-extrabold text-slate-900">₹{{ $amt }}</p>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Fee Terms -->
        <div class="card-modern p-6 sm:p-8 mb-12 border-t-4 border-t-[#2c3e80]">
            <h3 class="text-2xl font-extrabold text-slate-900 mb-6">Fee Terms &amp; Conditions</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-slate-700">
                <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-5">
                    <p class="font-bold text-slate-900 mb-2">One-Time Payment Discount:</p>
                    <p class="text-base sm:text-lg text-[#2c3e80] font-bold">₹1,400 for Class VI/VII/VIII</p>
                    <p class="text-base sm:text-lg text-[#2c3e80] font-bold">₹2,000 for Class IX/X</p>
                    <p class="text-base sm:text-lg text-[#2c3e80] font-bold">₹3,000 for Class XI/XII</p>
                </div>
                <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-5">
                    <p class="font-bold text-slate-900 mb-2">Registration Fee:</p>
                    <p class="text-2xl text-[#b45309] font-extrabold">₹700</p>
                </div>
                <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-5">
                    <p class="font-bold text-slate-900 mb-2">Fee Submission Schedule:</p>
                    <p class="text-slate-700 leading-relaxed">Gap of 60 days between 1st and 2nd installments, and 45 days between 2nd and 3rd installments.</p>
                </div>
                <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-5">
                    <p class="font-bold text-slate-900 mb-2">Late Fee Penalty:</p>
                    <p class="text-lg font-bold text-slate-900">₹50 per day</p>
                </div>
            </div>
        </div>

        <!-- Bottom Info Section -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-10">
            <h2 class="text-2xl font-extrabold text-slate-900 mb-4">
                Best Coaching for Class 6-12 near Kakarmatta, Varanasi
            </h2>
            <p class="text-slate-600 mb-4 leading-relaxed">
                Whether your child is in Class 6 building their foundation
                or in Class 12 preparing for IIT JEE and NEET, Optimal
                Classes near DLW Colony Varanasi has the right program
                with experienced faculty and proven results.
            </p>
            <p class="text-slate-600 leading-relaxed">
                Our fee structure is designed to be affordable with easy
                installments, making quality education accessible to all
                students in Kakarmatta, BLW, Sunderpur and surrounding areas.
            </p>
        </div>
    </div>
</div>
@endsection
