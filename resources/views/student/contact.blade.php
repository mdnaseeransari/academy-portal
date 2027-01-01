@extends('layouts.app')

@push('sidebar-links')
    @include('partials.student-sidebar-links')
@endpush

@section('content')
<div class="mb-8">
    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Contact Support</h1>
    <p class="text-sm text-slate-600 font-medium mt-1">Need help? Send us a message and we'll get back to you.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
    <!-- Left Column: Contact Form -->
    <div class="lg:col-span-3">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 sm:p-8">
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl p-4 mb-6 flex items-center gap-3 text-sm font-medium">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('student.contact.submit') }}" method="POST" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Your Name</label>
                        <input type="text" id="name" name="name" value="{{ auth()->user()->name }}" readonly 
                               class="w-full bg-slate-100 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-500 cursor-not-allowed focus:ring-0 focus:border-slate-200">
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Email Address</label>
                        <input type="email" id="email" name="email" value="{{ auth()->user()->email }}" readonly 
                               class="w-full bg-slate-100 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-500 cursor-not-allowed focus:ring-0 focus:border-slate-200">
                        @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Phone -->
                    <div>
                        <label for="phone" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Phone Number (Optional)</label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="10 Digit Mobile Number"
                               minlength="10" maxlength="10" pattern="[0-9]{10}"
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80]/20 focus:border-[#2c3e80] transition">
                        @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Subject -->
                    <div>
                        <label for="subject" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Subject</label>
                        <input type="text" id="subject" name="subject" value="{{ old('subject') }}" placeholder="Reason for contact" required
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80]/20 focus:border-[#2c3e80] transition">
                        @error('subject') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Message -->
                <div>
                    <label for="message" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Message</label>
                    <textarea id="message" name="message" rows="5" placeholder="How can we help you?" required
                              class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80]/20 focus:border-[#2c3e80] transition">{{ old('message') }}</textarea>
                    @error('message') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="btn-accent w-full py-3 px-6 rounded-xl text-sm">
                    Send Message
                </button>
            </form>
        </div>
    </div>

    <!-- Right Column: Info Cards -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Contact Info Card -->
        <div class="card-modern p-6 sm:p-8">
            <h3 class="text-lg font-extrabold text-slate-900 mb-6 pb-3 border-b border-slate-100">Contact Information</h3>
            
            <div class="space-y-6">
                <div class="flex items-start gap-4">
                    <div class="w-9 h-9 rounded-xl bg-[#eef2fb] text-[#2c3e80] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-slate-900">Address</p>
                        <p class="text-sm text-slate-600 leading-relaxed">Optimal Classes, New Colony Kakarmatta Varanasi, Uttar Pradesh</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-9 h-9 rounded-xl bg-[#eef2fb] text-[#2c3e80] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-slate-900">Phone</p>
                        <p class="text-sm text-slate-600">+91 9415228666 | +91 7380922230</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-9 h-9 rounded-xl bg-[#eef2fb] text-[#2c3e80] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-slate-900">Email</p>
                        <p class="text-sm text-slate-600">support@optimalclasses.com</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-9 h-9 rounded-xl bg-[#eef2fb] text-[#2c3e80] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-slate-900">Working Hours</p>
                        <p class="text-sm text-slate-600">Mon–Sat, 8:00 AM – 5:00 PM</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Tips Card -->
        <div class="card-modern p-6 sm:p-8">
            <h3 class="text-lg font-extrabold text-slate-900 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path d="M11 3a1 1 0 10-2 0v1a1 1 0 102 0V3zM5.884 6.607a1 1 0 01-.226 1.394l-1.1 1.1a1 1 0 01-1.394-1.414l1.1-1.1a1 1 0 011.62.02zM14.116 6.607a1 1 0 011.62-.02l1.1 1.1a1 1 0 01-1.394 1.414l-1.1-1.1a1 1 0 01.226-1.394zM12 11a2 2 0 11-4 0 2 2 0 014 0zM7 13a5 5 0 005 5h1a1 1 0 100-2h-1a3 3 0 01-3-3V7a1 1 0 10-2 0v6z"></path></svg>
                Quick Tips
            </h3>
            <ul class="space-y-3">
                <li class="text-sm text-slate-600 flex items-start gap-2.5">
                    <span class="text-[#2c3e80] font-bold mt-0.5">•</span>
                    We typically respond within 24 hours.
                </li>
                <li class="text-sm text-slate-600 flex items-start gap-2.5">
                    <span class="text-[#2c3e80] font-bold mt-0.5">•</span>
                    For urgent matters, call directly.
                </li>
                <li class="text-sm text-slate-600 flex items-start gap-2.5">
                    <span class="text-[#2c3e80] font-bold mt-0.5">•</span>
                    Include your roll number in the message.
                </li>
            </ul>
        </div>
    </div>
</div>
@endsection
