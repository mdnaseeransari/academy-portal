@extends('layouts.public')
@section('title', 'Contact Optimal Classes | Coaching near Kakarmatta & DLW Varanasi')
@section('meta_description', 'Contact Optimal Classes at New Colony Kakarmatta, Varanasi. Call +91 9415228666. Best coaching near DLW Colony for Class 6-12, IIT-JEE and NEET.')
@section('meta_keywords', 'contact optimal classes varanasi, coaching near kakarmatta contact, DLW varanasi coaching enquiry')

@section('content')
<!-- Page Header -->
<section class="bg-gradient-to-br from-[#1e2d5e] via-[#2c3e80] to-[#1e2d5e] text-white py-14 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight mb-3">Any Enquiry?</h1>
        <p class="text-base sm:text-lg text-slate-200">Get in touch with us. We're here to help!</p>
    </div>
</section>

<div class="bg-slate-50 py-14 sm:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Contact Form Section -->
        <div class="max-w-2xl mx-auto mb-16 sm:mb-20">
            @if (session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl font-medium shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl font-medium shadow-sm">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('contact.submit') }}" class="card-modern p-6 sm:p-8 border-t-4 border-t-[#2c3e80]">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 sm:gap-6 mb-5 sm:mb-6">
                    <div>
                        <label for="first_name" class="block text-sm font-bold text-slate-800 mb-2">First Name *</label>
                        <input type="text" name="first_name" id="first_name" value="{{ old('first_name') }}" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 focus:bg-white focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] outline-none transition">
                        @error('first_name') <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="last_name" class="block text-sm font-bold text-slate-800 mb-2">Last Name *</label>
                        <input type="text" name="last_name" id="last_name" value="{{ old('last_name') }}" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 focus:bg-white focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] outline-none transition">
                        @error('last_name') <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mb-5 sm:mb-6">
                    <label for="email" class="block text-sm font-bold text-slate-800 mb-2">Email Address *</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 focus:bg-white focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] outline-none transition">
                    @error('email') <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                <div class="mb-5 sm:mb-6">
                    <label for="phone" class="block text-sm font-bold text-slate-800 mb-2">Phone Number *</label>
                    <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 focus:bg-white focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] outline-none transition" placeholder="+91">
                    @error('phone') <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                <div class="mb-6">
                    <label for="message" class="block text-sm font-bold text-slate-800 mb-2">Message *</label>
                    <textarea name="message" id="message" rows="5" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-slate-900 focus:bg-white focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] outline-none transition">{{ old('message') }}</textarea>
                    @error('message') <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="btn-accent w-full py-3.5 text-base">Send Message</button>
            </form>
        </div>

        <!-- FAQ Section -->
        <div class="max-w-2xl mx-auto">
            <h2 class="text-3xl font-extrabold text-slate-900 text-center tracking-tight mb-10">Frequently Asked Questions</h2>

            <div class="space-y-4">
                <details class="card-modern p-5 sm:p-6 cursor-pointer group">
                    <summary class="flex items-center justify-between gap-4 font-bold text-slate-900 text-base sm:text-lg list-none">
                        <span>Q1. What subjects do you teach at Optimal Classes?</span>
                        <span class="transition-transform duration-200 group-open:rotate-180 text-[#b45309] shrink-0">▼</span>
                    </summary>
                    <p class="text-slate-600 mt-4 leading-relaxed">We offer coaching in all major subjects including Physics, Chemistry, Biology, and Mathematics for CBSE, ICSE, and ISC students from Classes 8–12.</p>
                </details>

                <details class="card-modern p-5 sm:p-6 cursor-pointer group">
                    <summary class="flex items-center justify-between gap-4 font-bold text-slate-900 text-base sm:text-lg list-none">
                        <span>Q2. Do you provide IIT JEE and NEET preparation?</span>
                        <span class="transition-transform duration-200 group-open:rotate-180 text-[#b45309] shrink-0">▼</span>
                    </summary>
                    <p class="text-slate-600 mt-4 leading-relaxed">Yes. We are a leading IIT JEE and NEET coaching institute in Varanasi with expert faculty, regular tests, and performance tracking.</p>
                </details>

                <details class="card-modern p-5 sm:p-6 cursor-pointer group">
                    <summary class="flex items-center justify-between gap-4 font-bold text-slate-900 text-base sm:text-lg list-none">
                        <span>Q3. Are foundation and pre-foundation courses available?</span>
                        <span class="transition-transform duration-200 group-open:rotate-180 text-[#b45309] shrink-0">▼</span>
                    </summary>
                    <p class="text-slate-600 mt-4 leading-relaxed">Absolutely. Our pre-foundation coaching in Varanasi helps younger students strengthen their basics early for future academic challenges.</p>
                </details>

                <details class="card-modern p-5 sm:p-6 cursor-pointer group">
                    <summary class="flex items-center justify-between gap-4 font-bold text-slate-900 text-base sm:text-lg list-none">
                        <span>Q4. Which locations do you serve?</span>
                        <span class="transition-transform duration-200 group-open:rotate-180 text-[#b45309] shrink-0">▼</span>
                    </summary>
                    <p class="text-slate-600 mt-4 leading-relaxed">We serve students across BLW, Kakarmatta, Sunderpur, Lanka, Manduadih, Chitaipur, Cantt, Lahartara, Durgakund, and nearby areas.</p>
                </details>

                <details class="card-modern p-5 sm:p-6 cursor-pointer group">
                    <summary class="flex items-center justify-between gap-4 font-bold text-slate-900 text-base sm:text-lg list-none">
                        <span>Q5. Why choose Optimal Classes over other institutes?</span>
                        <span class="transition-transform duration-200 group-open:rotate-180 text-[#b45309] shrink-0">▼</span>
                    </summary>
                    <p class="text-slate-600 mt-4 leading-relaxed">Our unique combination of experienced teachers, personalized attention, quality study materials, and consistent results makes us the best coaching institute in Varanasi.</p>
                </details>

                <details class="card-modern p-5 sm:p-6 cursor-pointer group">
                    <summary class="flex items-center justify-between gap-4 font-bold text-slate-900 text-base sm:text-lg list-none">
                        <span>Q6. Where exactly is Optimal Classes located?</span>
                        <span class="transition-transform duration-200 group-open:rotate-180 text-[#b45309] shrink-0">▼</span>
                    </summary>
                    <p class="text-slate-600 mt-4 leading-relaxed">Near Indrani Gas Agency, New Colony Kakarmatta, Varanasi — just 5 minutes from DLW gate and 10 minutes from BLW Colony.</p>
                </details>

                <details class="card-modern p-5 sm:p-6 cursor-pointer group">
                    <summary class="flex items-center justify-between gap-4 font-bold text-slate-900 text-base sm:text-lg list-none">
                        <span>Q7. How do I get admission at Optimal Classes?</span>
                        <span class="transition-transform duration-200 group-open:rotate-180 text-[#b45309] shrink-0">▼</span>
                    </summary>
                    <p class="text-slate-600 mt-4 leading-relaxed">Simply call +91 9415228666 or fill the enquiry form above. Walk-in visits are welcome at our Kakarmatta centre during working hours (9 AM to 8 PM).</p>
                </details>
            </div>
        </div>
    </div>
</div>
@endsection
