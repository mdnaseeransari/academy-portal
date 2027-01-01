@extends('layouts.app')

@push('sidebar-links')
    @include('partials.teacher-sidebar-links')
@endpush

@section('content')
<!-- Welcome Banner -->
<div class="mb-8 bg-gradient-to-r from-[#121b3d] via-[#1e2d5e] to-[#2c3e80] p-6 sm:p-8 rounded-2xl shadow-lg text-white flex flex-col md:flex-row md:items-center justify-between gap-4 relative overflow-hidden">
    <div class="relative z-10">
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Welcome, {{ $teacher->user->name }}</h1>
        <p class="text-blue-100 mt-1 font-medium text-sm sm:text-base">{{ $teacher->subject }} Teacher</p>
    </div>
    <div class="relative z-10 md:text-right bg-white/10 backdrop-blur-sm border border-white/15 rounded-xl px-4 py-3">
        <p class="text-base sm:text-lg font-bold text-white">{{ now()->toFormattedDateString() }}</p>
        <p class="text-xs text-amber-300 font-semibold uppercase tracking-wider capitalize">{{ now()->format('l') }}</p>
    </div>
</div>

<!-- Quick Actions -->
<div class="mb-8">
    <h3 class="text-lg font-extrabold text-slate-900 mb-4">Quick Actions</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Mark Attendance -->
        <a href="{{ route('teacher.attendance') }}" class="group card-modern p-6">
            <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
            </div>
            <h4 class="text-lg font-bold text-slate-900 group-hover:text-[#2c3e80] transition-colors mb-1">Mark Attendance</h4>
            <p class="text-sm text-slate-600">Record student presence for your class today.</p>
        </a>

        <!-- Upload Marks -->
        <a href="{{ route('teacher.marks') }}" class="group card-modern p-6">
            <div class="w-12 h-12 bg-[#eef2fb] text-[#2c3e80] rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path></svg>
            </div>
            <h4 class="text-lg font-bold text-slate-900 group-hover:text-[#2c3e80] transition-colors mb-1">Upload Marks</h4>
            <p class="text-sm text-slate-600">Enter exam and test results for your students.</p>
        </a>

        <!-- Add Remark -->
        <a href="{{ route('teacher.remarks') }}" class="group card-modern p-6">
            <div class="w-12 h-12 bg-amber-50 text-[#b45309] rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path></svg>
            </div>
            <h4 class="text-lg font-bold text-slate-900 group-hover:text-[#2c3e80] transition-colors mb-1">Add Remark</h4>
            <p class="text-sm text-slate-600">Write constructive feedback for a specific student.</p>
        </a>
    </div>
</div>

<!-- Today's Schedule -->
<div>
    <h3 class="text-lg font-extrabold text-slate-900 mb-4">Today's Schedule</h3>
    <div class="space-y-4">
        @forelse($today_timetable as $entry)
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 border-l-4 border-l-[#2c3e80] p-5 flex flex-col md:flex-row md:items-center justify-between gap-4 hover:shadow-md transition-all">
                <div class="flex items-center gap-4">
                    <div class="bg-[#eef2fb] px-4 py-2.5 rounded-xl text-center min-w-[130px] border border-[#2c3e80]/10">
                        <p class="text-[10px] font-bold text-[#2c3e80] uppercase tracking-wider">Time Slot</p>
                        <p class="text-sm font-bold text-slate-800 mt-0.5">
                            {{ \Carbon\Carbon::parse($entry->time_start)->format('h:i A') }} - {{ \Carbon\Carbon::parse($entry->time_end)->format('h:i A') }}
                        </p>
                    </div>
                    <div>
                        <h4 class="text-lg font-bold text-slate-900">{{ $entry->academicClass->name ?? 'N/A' }}</h4>
                        <p class="text-sm text-slate-600 font-medium">{{ $entry->subject }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="px-3.5 py-1 bg-[#eef2fb] text-[#2c3e80] text-xs font-bold rounded-full uppercase tracking-wider border border-[#2c3e80]/15">In Progress</span>
                </div>
            </div>
        @empty
            <div class="py-12 text-center bg-white rounded-2xl border border-slate-200/80 shadow-sm">
                <p class="text-slate-500 font-medium italic">No classes scheduled today.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
