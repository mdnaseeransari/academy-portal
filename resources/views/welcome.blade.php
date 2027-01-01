@extends('layouts.public')
@section('title', 'Best Coaching Institute near Kakarmatta & DLW Varanasi | Optimal Classes')
@section('meta_description', 'Optimal Classes — Top rated coaching near Kakarmatta and DLW Colony, Varanasi. Class 6-12, IIT-JEE and NEET coaching at New Colony Kakarmatta. Call +91 9415228666.')
@section('meta_keywords', 'coaching near kakarmatta, coaching near DLW varanasi, best coaching institute varanasi, IIT JEE NEET coaching varanasi, optimal classes varanasi')

@section('head')
    <link rel="preload" as="image" href="{{ asset('images/back.webp') }}" fetchpriority="high">
@endsection

@section('content')
<!-- Uncropped Hero Banner -->
<section id="hero-section" class="relative bg-[#121b3d] overflow-hidden">
    <div id="hero-bg-wrapper" class="max-w-7xl mx-auto">
        <img src="{{ asset('images/back.webp') }}"
             class="w-full h-auto block object-contain"
             alt="Optimal Classes Hero"
             loading="eager"
             fetchpriority="high"
             decoding="async"
             width="1920"
             height="1080">
    </div>
</section>

<!-- Direct Banner CTA Bar -->
<section class="bg-white border-b border-slate-200/80 py-6 sm:py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-center gap-3.5 sm:gap-4">
        @auth
            @if (auth()->user()->status === 'approved')
                <a href="{{ url('/dashboard') }}" class="btn-brand w-full sm:w-auto px-8 py-3.5">Go to Dashboard</a>
            @endif
        @endauth
        <a href="{{ route('courses') }}" class="btn-accent w-full sm:w-auto px-8 py-3.5 text-base shadow-md">
            View Courses
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
            </svg>
        </a>
        <a href="{{ route('contact') }}" class="btn-brand-outline w-full sm:w-auto px-8 py-3.5 text-base">
            Contact Us
        </a>
    </div>
</section>

<!-- Core Feature Cards -->
<section class="bg-slate-50 py-14 sm:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
            <div class="card-modern p-7 sm:p-8 text-center">
                <div class="bg-[#eef2fb] w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-sm">
                    <svg class="w-8 h-8 text-[#2c3e80]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-2.5">Quality Education</h3>
                <p class="text-slate-600 text-sm sm:text-base leading-relaxed">Access top-tier resources and learning materials designed for excellence.</p>
            </div>
            <div class="card-modern p-7 sm:p-8 text-center">
                <div class="bg-amber-50 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-sm">
                    <svg class="w-8 h-8 text-[#b45309]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-2.5">Easy Management</h3>
                <p class="text-slate-600 text-sm sm:text-base leading-relaxed">Seamlessly track attendance, marks, and assignments in one place.</p>
            </div>
            <div class="card-modern p-7 sm:p-8 text-center">
                <div class="bg-[#eef2fb] w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-sm">
                    <svg class="w-8 h-8 text-[#2c3e80]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-2.5">Real-time Timetables</h3>
                <p class="text-slate-600 text-sm sm:text-base leading-relaxed">Stay organized with live timetable updates and scheduling notifications.</p>
            </div>
        </div>
    </div>
</section>

<!-- Home Section -->
<section id="home" class="bg-gradient-to-br from-[#1e2d5e] via-[#2c3e80] to-[#1e2d5e] text-white py-16 sm:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-flex items-center rounded-full bg-amber-400/20 border border-amber-300/40 px-4 py-1 text-xs font-bold uppercase tracking-widest text-amber-200 mb-5">
            New Colony Kakarmatta &bull; Varanasi
        </span>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight mb-5 max-w-4xl mx-auto leading-tight">
            Top Rated Coaching Institute in Varanasi, Uttar Pradesh
        </h1>
        <p class="text-base sm:text-lg lg:text-xl text-slate-100 mb-8 max-w-3xl mx-auto leading-relaxed">
            Optimal Classes is a top rated educational institute in Varanasi offering result-oriented coaching for CBSE, ICSE/ISC, Olympiad, IIT JEE and NEET preparation.
        </p>

        <div class="flex flex-wrap justify-center gap-2.5 sm:gap-3">
            <span class="inline-flex items-center gap-2 bg-white/15 border border-white/20 text-white px-4 py-2 rounded-full text-sm font-semibold"><svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg> Class 6-12</span>
            <span class="inline-flex items-center gap-2 bg-white/15 border border-white/20 text-white px-4 py-2 rounded-full text-sm font-semibold"><svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8V5a3 3 0 013-3h4a3 3 0 013 3v3a4 4 0 01-4 4H11a4 4 0 01-4-4z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 21h6"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14v7"/></svg> Board Exams</span>
            <span class="inline-flex items-center gap-2 bg-white/15 border border-white/20 text-white px-4 py-2 rounded-full text-sm font-semibold"><svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg> Olympiad</span>
            <span class="inline-flex items-center gap-2 bg-white/15 border border-white/20 text-white px-4 py-2 rounded-full text-sm font-semibold"><svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8a4 4 0 11-4 4 4 4 0 014-4zm0 0v-3m0 12v-3m9-6h-3M6 12H3m15.364-6.364l-2.121 2.121M8.757 15.243l-2.121 2.121m0-10.607l2.121 2.121M15.243 15.243l2.121 2.121"/></svg> IIT JEE</span>
            <span class="inline-flex items-center gap-2 bg-white/15 border border-white/20 text-white px-4 py-2 rounded-full text-sm font-semibold"><svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 016.364 0L12 7.636l1.318-1.318a4.5 4.5 0 116.364 6.364L12 20.182l-7.682-7.682a4.5 4.5 0 010-6.364z"/></svg> NEET</span>
        </div>
    </div>
</section>

<!-- Why Choose Optimal Classes -->
<section class="py-16 sm:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 sm:mb-14">
            <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight mb-4">Why Choose Optimal Classes in Varanasi?</h2>
            <p class="text-base sm:text-lg text-slate-600 max-w-2xl mx-auto">At Optimal Classes, we focus on personalized learning, conceptual clarity, and result-driven preparation.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-7">
            <div class="card-modern p-7 text-center">
                <div class="w-14 h-14 rounded-2xl bg-[#eef2fb] text-[#2c3e80] flex items-center justify-center mx-auto mb-5">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1M17 10a4 4 0 100-8 4 4 0 000 8zM7 10a4 4 0 100-8 4 4 0 000 8z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Experienced faculty members from top educational backgrounds</h3>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">Our teachers bring years of expertise and proven teaching methodologies.</p>
            </div>
            <div class="card-modern p-7 text-center">
                <div class="w-14 h-14 rounded-2xl bg-amber-50 text-[#b45309] flex items-center justify-center mx-auto mb-5">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7V5a2 2 0 012-2h6a2 2 0 012 2v2"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h10M7 11h6M7 15h6M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Regular tests and doubt-solving sessions</h3>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">Continuous assessment and personalized doubt clearing for better understanding.</p>
            </div>
            <div class="card-modern p-7 text-center">
                <div class="w-14 h-14 rounded-2xl bg-[#eef2fb] text-[#2c3e80] flex items-center justify-center mx-auto mb-5">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16a2 2 0 012 2v10a2 2 0 01-2 2H4a2 2 0 01-2-2V8a2 2 0 012-2z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 18h8"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Smart classrooms and interactive learning tools</h3>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">Modern technology integrated with traditional teaching methods.</p>
            </div>
            <div class="card-modern p-7 text-center">
                <div class="w-14 h-14 rounded-2xl bg-amber-50 text-[#b45309] flex items-center justify-center mx-auto mb-5">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14a3 3 0 100-6H6"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 17h10a2 2 0 100-4H7"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Fully air-conditioned classrooms</h3>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">Comfortable learning environment for focused studies.</p>
            </div>
            <div class="card-modern p-7 text-center">
                <div class="w-14 h-14 rounded-2xl bg-[#eef2fb] text-[#2c3e80] flex items-center justify-center mx-auto mb-5">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Comprehensive study material for CBSE, ICSE, and State Board</h3>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">Complete coverage of all board syllabi with practice materials.</p>
            </div>
            <div class="card-modern p-7 text-center">
                <div class="w-14 h-14 rounded-2xl bg-amber-50 text-[#b45309] flex items-center justify-center mx-auto mb-5">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Strong focus on IIT JEE and NEET foundation building</h3>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">Early preparation and conceptual clarity for competitive exams.</p>
            </div>
        </div>
    </div>
</section>

<!-- Coloured Statistics Band -->
<section class="bg-[#2c3e80] text-white py-14 sm:py-16 border-y border-[#1e2d5e]">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 sm:gap-8 text-center">
            <div class="rounded-2xl bg-white/10 border border-white/15 px-6 py-7 backdrop-blur-sm">
                <div class="text-4xl sm:text-5xl font-extrabold text-amber-300 mb-2">10+</div>
                <p class="text-slate-100 font-semibold text-base">Dedicated Teachers</p>
            </div>
            <div class="rounded-2xl bg-white/10 border border-white/15 px-6 py-7 backdrop-blur-sm">
                <div class="text-4xl sm:text-5xl font-extrabold text-amber-300 mb-2">1000+</div>
                <p class="text-slate-100 font-semibold text-base">Students since 2022</p>
            </div>
            <div class="rounded-2xl bg-white/10 border border-white/15 px-6 py-7 backdrop-blur-sm">
                <div class="text-4xl sm:text-5xl font-extrabold text-amber-300 mb-2">100+</div>
                <p class="text-slate-100 font-semibold text-base">Toppers</p>
            </div>
        </div>
    </div>
</section>

<!-- Student Testimonials -->
<section class="py-16 sm:py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 sm:mb-14">
            <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight mb-3">What Our Students Say</h2>
            <div class="w-16 h-1.5 bg-[#d97706] rounded-full mx-auto"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
            <article class="card-modern p-7 flex flex-col justify-between border-t-4 border-t-[#2c3e80]">
                <div>
                    <div class="text-[#d97706] text-3xl font-extrabold leading-none mb-3" aria-hidden="true">&ldquo;</div>
                    <p class="text-slate-600 italic leading-relaxed mb-6">"Best Faculty for its optimal price and the effort made by the teachers... regular evaluation of results, competitive environment, and obviously, the skills are outstanding... definitely way to go"</p>
                </div>
                <div class="flex items-center justify-between gap-3 pt-4 border-t border-slate-100">
                    <div>
                        <p class="font-bold text-slate-900">Anas Siddqui</p>
                        <p class="text-sm font-medium text-[#b45309]">Scored 96% marks in Boards</p>
                    </div>
                    <div class="flex text-amber-400 shrink-0" aria-label="5 out of 5 stars">
                        @for($i = 0; $i < 5; $i++)
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                </div>
            </article>

            <article class="card-modern p-7 flex flex-col justify-between border-t-4 border-t-[#d97706]">
                <div>
                    <div class="text-[#d97706] text-3xl font-extrabold leading-none mb-3" aria-hidden="true">&ldquo;</div>
                    <p class="text-slate-600 italic leading-relaxed mb-6">"I would like to express my sincere gratitude to optimal classes... Shobhit sir has been a great mentor. He is always helped me in my understanding of concepts, and he not only supports my academics but also motivated me to stay on course."</p>
                </div>
                <div class="flex items-center justify-between gap-3 pt-4 border-t border-slate-100">
                    <div>
                        <p class="font-bold text-slate-900">Niyati V. Singh</p>
                        <p class="text-sm font-medium text-[#b45309]">Scored 93.5% marks in Boards</p>
                    </div>
                    <div class="flex text-amber-400 shrink-0" aria-label="5 out of 5 stars">
                        @for($i = 0; $i < 5; $i++)
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                </div>
            </article>

            <article class="card-modern p-7 flex flex-col justify-between border-t-4 border-t-[#2c3e80]">
                <div>
                    <div class="text-[#d97706] text-3xl font-extrabold leading-none mb-3" aria-hidden="true">&ldquo;</div>
                    <p class="text-slate-600 italic leading-relaxed mb-6">"Really having a good service by the tutorial staff here. I am provided with excellent support great knowledge by Shobhit Sir. His teaching is simple yet incredibly powerful. Highly recommended."</p>
                </div>
                <div class="flex items-center justify-between gap-3 pt-4 border-t border-slate-100">
                    <div>
                        <p class="font-bold text-slate-900">Sakshi Srivastava</p>
                        <p class="text-sm font-medium text-[#b45309]">Scored 93% marks in Boards</p>
                    </div>
                    <div class="flex text-amber-400 shrink-0" aria-label="5 out of 5 stars">
                        @for($i = 0; $i < 5; $i++)
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20" aria-hidden="true"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                </div>
            </article>
        </div>
    </div>
</section>

<!-- Courses & Fee Section -->
<section id="courses" class="py-16 sm:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 sm:mb-14">
            <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight">Our Coaching Programs</h2>
            <p class="text-slate-600 mt-4 max-w-2xl mx-auto text-base sm:text-lg">Choose the right program for your child with focused coaching for boards, competitive exams, and early foundation.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-7 mb-16">
            <div class="card-modern p-7 text-center flex flex-col">
                <div class="w-14 h-14 rounded-2xl bg-[#eef2fb] text-[#2c3e80] flex items-center justify-center mx-auto mb-5">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-3">Class 6 to 10 — CBSE, ICSE and ISC Coaching</h3>
                <p class="text-slate-600 mb-6 flex-1 text-sm sm:text-base leading-relaxed">Comprehensive coaching focusing on concept clarity, NCERT coverage and exam-oriented preparation.</p>
                <a href="{{ route('courses') }}" class="btn-accent w-full">Enquire Now</a>
            </div>
            <div class="card-modern p-7 text-center flex flex-col">
                <div class="w-14 h-14 rounded-2xl bg-amber-50 text-[#b45309] flex items-center justify-center mx-auto mb-5">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-3">PCM & PCB Coaching</h3>
                <p class="text-slate-600 mb-6 flex-1 text-sm sm:text-base leading-relaxed">Expert guidance in Physics, Chemistry, Mathematics and Biology for Class 11 and 12.</p>
                <a href="{{ route('courses') }}" class="btn-accent w-full">Enquire Now</a>
            </div>
            <div class="card-modern p-7 text-center flex flex-col">
                <div class="w-14 h-14 rounded-2xl bg-[#eef2fb] text-[#2c3e80] flex items-center justify-center mx-auto mb-5">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-3">IIT JEE Coaching in Varanasi</h3>
                <p class="text-slate-600 mb-6 flex-1 text-sm sm:text-base leading-relaxed">Structured preparation for JEE Main and Advanced with advanced problem-solving techniques and regular mock tests.</p>
                <a href="{{ route('courses') }}" class="btn-accent w-full">Enquire Now</a>
            </div>
            <div class="card-modern p-7 text-center flex flex-col">
                <div class="w-14 h-14 rounded-2xl bg-amber-50 text-[#b45309] flex items-center justify-center mx-auto mb-5">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 016.364 0L12 7.636l1.318-1.318a4.5 4.5 0 116.364 6.364L12 20.182l-7.682-7.682a4.5 4.5 0 010-6.364z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-3">NEET Coaching in Varanasi</h3>
                <p class="text-slate-600 mb-6 flex-1 text-sm sm:text-base leading-relaxed">Result-driven NEET coaching with experienced biology faculty and regular assessments.</p>
                <a href="{{ route('courses') }}" class="btn-accent w-full">Enquire Now</a>
            </div>
            <div class="card-modern p-7 text-center flex flex-col">
                <div class="w-14 h-14 rounded-2xl bg-[#eef2fb] text-[#2c3e80] flex items-center justify-center mx-auto mb-5">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-3">ICSE / ISC Coaching</h3>
                <p class="text-slate-600 mb-6 flex-1 text-sm sm:text-base leading-relaxed">Strong academic foundation for ICSE and ISC science students with comprehensive study material.</p>
                <a href="{{ route('courses') }}" class="btn-accent w-full">Enquire Now</a>
            </div>
            <div class="card-modern p-7 text-center flex flex-col">
                <div class="w-14 h-14 rounded-2xl bg-amber-50 text-[#b45309] flex items-center justify-center mx-auto mb-5">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-3">Foundation & Pre-Foundation Classes</h3>
                <p class="text-slate-600 mb-6 flex-1 text-sm sm:text-base leading-relaxed">Help students build strong fundamentals from an early stage for future competitive exams.</p>
                <a href="{{ route('courses') }}" class="btn-accent w-full">Enquire Now</a>
            </div>
        </div>

        <!-- Serving Varanasi Localities -->
        <div class="bg-slate-50 rounded-3xl border border-slate-200/80 p-6 sm:p-10 shadow-sm">
            <div class="max-w-4xl mx-auto">
                <div class="text-center mb-8">
                    <h3 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Serving students across Varanasi</h3>
                    <p class="text-slate-600 mt-3 text-base">Our coaching centers and services are easily accessible from the following prime locations.</p>
                </div>
                <div class="flex flex-wrap justify-center gap-2.5 sm:gap-3">
                    @foreach (['BLW', 'Sunderpur', 'Susuwahi', 'Bajardhia', 'Chitaipur', 'Manduwadih', 'Lahartara', 'Lanka', 'Naria', 'Bhelupur', 'Khojwan', 'Durgakund', 'Shivpur', 'Kakarmatta', 'Bhagwanpur', 'Varanasi Cantonment'] as $locality)
                        <div class="inline-flex items-center bg-white border border-slate-200 rounded-full px-4 py-2 shadow-sm text-sm font-semibold text-slate-800 hover:border-[#2c3e80] hover:text-[#2c3e80] transition">
                            <svg class="w-4 h-4 text-[#b45309] mr-2 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span>{{ $locality }}</span>
                        </div>
                    @endforeach
                </div>
                <p class="text-center text-sm text-slate-600 mt-8">If you&apos;re searching for "best coaching classes in Varanasi" or "coaching institute in Varanasi", you&apos;ll find Optimal Classes conveniently located and ready to help.</p>
            </div>
        </div>
    </div>
</section>

<!-- Admission Call-to-Action -->
<section class="py-16 bg-gradient-to-r from-[#1e2d5e] via-[#2c3e80] to-[#1e2d5e] text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-flex items-center rounded-full bg-amber-400/20 border border-amber-300/40 px-4 py-1 text-xs font-bold uppercase tracking-widest text-amber-200 mb-4">
            Admissions Open
        </span>
        <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold mb-4 tracking-tight">
            Conveniently Located near Kakarmatta &amp; DLW, Varanasi
        </h2>
        <p class="text-slate-100 max-w-3xl mx-auto text-base sm:text-lg leading-relaxed mb-8">
            Optimal Classes is situated at New Colony, Kakarmatta,
            just minutes away from DLW Colony, BLW, and Sunderpur.
            Students from across Varanasi travel to us for expert
            coaching in Class 6-12, IIT JEE and NEET preparation.
            Visit us today or call +91 9415228666 for admissions.
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3.5 sm:gap-4">
            <a href="{{ route('courses') }}" class="btn-accent w-full sm:w-auto px-8 py-3.5 shadow-lg">
                View Courses &amp; Fee
            </a>
            <a href="{{ route('contact') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border-2 border-white/80 bg-white/10 px-8 py-3.5 text-base font-bold text-white hover:bg-white hover:text-[#2c3e80] transition-all duration-200 w-full sm:w-auto">
                Contact Us for Admission
            </a>
        </div>
    </div>
</section>

@php
    $showNewYearPopup = now('Asia/Kolkata')->lte(\Carbon\Carbon::parse('2027-01-10 23:59:59', 'Asia/Kolkata'));
@endphp

@if($showNewYearPopup)
<!-- Happy New Year 2027 Popup (until 10 January 2027, Asia/Kolkata) -->
<div id="newYearPopupModal"
     role="dialog"
     aria-modal="true"
     aria-label="Happy New Year 2027 from Optimal Classes"
     class="fixed inset-0 z-[10000] hidden items-center justify-center bg-slate-950/75 backdrop-blur-sm p-3 sm:p-6">
    <div id="newYearPopupFrame" class="relative flex flex-col items-end max-w-full max-h-[85vh]">
        <button type="button"
                id="closeNewYearPopup"
                aria-label="Close New Year popup"
                class="mb-2 inline-flex items-center justify-center w-10 h-10 rounded-full bg-white text-slate-900 hover:bg-amber-400 hover:text-slate-950 shadow-xl border-2 border-[#2c3e80] transition focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-300">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
        <img id="newYearPopupImage"
             src="{{ asset('images/new-year-2027.webp') }}"
             alt="Happy New Year 2027 greeting poster from Optimal Classes, Kakarmatta, Varanasi — wishing students and families good health, happiness, and continued success."
             width="1086"
             height="1448"
             decoding="async"
             class="block w-auto h-auto max-w-full max-h-[calc(85vh-3rem)] object-contain rounded-2xl shadow-2xl border-2 border-white/80 bg-white">
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('newYearPopupModal');
        const closeBtn = document.getElementById('closeNewYearPopup');
        const posterImg = document.getElementById('newYearPopupImage');
        if (!modal || !closeBtn || !posterImg) return;

        // Visible only through 10 January 2027 23:59:59 IST (UTC+05:30)
        const cutoffMs = Date.parse('2027-01-10T23:59:59+05:30');
        if (Date.now() > cutoffMs) return;

        const sessionKey = 'optimal_new_year_2027_shown';
        try {
            if (sessionStorage.getItem(sessionKey)) return;
            sessionStorage.setItem(sessionKey, '1');
        } catch (err) {
            // Proceed if sessionStorage is unavailable
        }

        const previousOverflow = document.body.style.overflow;
        const openPopup = function () {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
            closeBtn.focus();
        };

        const closePopup = function () {
            if (modal.classList.contains('hidden')) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = previousOverflow;
        };

        closeBtn.addEventListener('click', closePopup);

        modal.addEventListener('click', function (e) {
            if (e.target !== posterImg && !closeBtn.contains(e.target)) {
                closePopup();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                closePopup();
            }
        });

        openPopup();
    });
</script>
@endif
@endsection
