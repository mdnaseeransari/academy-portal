@extends('layouts.app')

@push('sidebar-links')
    @include('partials.student-sidebar-links')
@endpush

@section('content')

<!-- Exam Notification Bars (Dynamic) -->
@if(isset($upcoming_exams) && $upcoming_exams->isNotEmpty())
    <div id="dynamicExamNotifications">
        @foreach($upcoming_exams as $exam)
            <div id="exam-notification-{{ $exam->id }}" class="hidden mb-4 bg-[#eef2fb] border border-[#2c3e80]/20 border-l-4 border-l-[#d97706] p-4 rounded-xl shadow-sm flex items-start justify-between transition-all duration-300">
                <div class="flex gap-3">
                    <svg class="w-6 h-6 text-[#2c3e80] mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <h3 class="text-sm font-bold text-[#121b3d]">Upcoming {{ $exam->exam_type }}: {{ $exam->subject }}</h3>
                        <p class="text-sm text-slate-700 mt-1">
                            Topic: <span class="font-semibold text-slate-900">{{ $exam->topic }}</span> | 
                            Date: <span class="font-semibold text-slate-900">{{ $exam->scheduled_date->format('M d, Y') }}</span>
                        </p>
                    </div>
                </div>
                <button onclick="dismissExamNotification({{ $exam->id }})" class="text-slate-400 hover:text-[#2c3e80] transition focus:outline-none p-1 rounded-lg" aria-label="Dismiss notification">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        @endforeach
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @foreach($upcoming_exams as $exam)
                if (!localStorage.getItem('examNotificationDismissed_{{ $exam->id }}')) {
                    const el = document.getElementById('exam-notification-{{ $exam->id }}');
                    if (el) el.classList.remove('hidden');
                }
            @endforeach
        });

        function dismissExamNotification(id) {
            const el = document.getElementById('exam-notification-' + id);
            if (el) {
                el.classList.add('hidden');
                localStorage.setItem('examNotificationDismissed_' + id, 'true');
            }
        }
    </script>
@endif

<!-- Welcome Banner -->
<div class="mb-8 bg-gradient-to-r from-[#121b3d] via-[#1e2d5e] to-[#2c3e80] p-6 sm:p-8 rounded-2xl shadow-lg text-white flex flex-col md:flex-row md:items-center justify-between gap-4 relative overflow-hidden">
    <div class="relative z-10">
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Welcome back, {{ $student->user->name }}</h1>
        <p class="text-blue-100 mt-1 font-medium text-sm sm:text-base">Here's your academic performance summary for today.</p>
    </div>
    <div class="relative z-10 md:text-right bg-white/10 backdrop-blur-sm border border-white/15 rounded-xl px-4 py-3">
        <p class="text-base sm:text-lg font-bold text-white">{{ now()->toFormattedDateString() }}</p>
        <p class="text-xs text-amber-300 font-semibold uppercase tracking-wider capitalize">{{ now()->format('l') }}</p>
    </div>
</div>

<!-- Stats Row -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Time Table -->
    <a href="{{ route('student.timetable') }}" class="card-modern p-5 border-l-4 border-l-[#2c3e80] group">
        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider group-hover:text-[#2c3e80] transition">Time Table</p>
        <div class="mt-2">
            @if($stats['current_class'])
                <p class="text-xl font-extrabold text-slate-900 leading-tight">{{ $stats['current_class']->subject }}</p>
                <p class="text-xs text-slate-500 font-bold uppercase mt-1">{{ \Carbon\Carbon::parse($stats['current_class']->time_start)->format('h:i A') }} - {{ \Carbon\Carbon::parse($stats['current_class']->time_end)->format('h:i A') }}</p>
            @elseif($stats['next_class'])
                <p class="text-xl font-extrabold text-slate-900 leading-tight">{{ $stats['next_class']->subject }}</p>
                <p class="text-xs text-slate-500 font-bold uppercase mt-1">{{ \Carbon\Carbon::parse($stats['next_class']->time_start)->format('h:i A') }}</p>
            @else
                <p class="text-xl font-extrabold text-slate-400 italic leading-tight">No more classes</p>
                <p class="text-xs text-slate-400 font-bold uppercase mt-1">Today</p>
            @endif
        </div>
    </a>

    <!-- Total Aggregate Marks -->
    <a href="{{ route('student.marks') }}" class="card-modern p-5 border-l-4 border-l-purple-500 group">
        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider group-hover:text-purple-700 transition">Total Score</p>
        <div class="flex items-baseline gap-1 mt-2">
            <p class="text-3xl font-extrabold text-slate-900">{{ $stats['total_obtained'] }}</p>
            <p class="text-sm font-bold text-slate-400">/ {{ $stats['total_possible'] }}</p>
        </div>
        <p class="text-[10px] text-slate-500 font-bold uppercase mt-1">Cumulative Marks</p>
    </a>

    <!-- Attendance % -->
    <a href="{{ route('student.attendance') }}" class="card-modern p-5 border-l-4 border-l-blue-500 group">
        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider group-hover:text-blue-700 transition">Attendance %</p>
        <div class="flex items-center justify-between mt-2 mb-2">
            <p class="text-3xl font-extrabold text-slate-900">{{ $stats['percentage'] }}%</p>
        </div>
        <!-- Progress Bar -->
        <div class="w-full bg-slate-100 rounded-full h-2">
            <div class="bg-[#2c3e80] h-2 rounded-full transition-all" style="width: {{ $stats['percentage'] }}%"></div>
        </div>
    </a>

    <!-- Pending Assignments -->
    <a href="{{ route('student.assignments') }}" class="card-modern p-5 border-l-4 border-l-[#d97706] group">
        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider group-hover:text-[#b45309] transition">Pending Tasks</p>
        <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $stats['pending_assignments'] }}</p>
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Recent Marks Table -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-lg font-extrabold text-slate-900">Recent Marks</h3>
                <a href="{{ route('student.marks') }}" class="text-sm text-[#2c3e80] font-bold hover:underline">View All</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-[#2c3e80] text-white">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Subject</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Exam Type</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Score</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentMarks as $mark)
                        @php
                            $percentage = $mark->total_marks > 0 ? ($mark->marks_obtained / $mark->total_marks) * 100 : 0;
                            $badgeClass = $percentage >= 75 ? 'bg-emerald-100 text-emerald-800' : ($percentage >= 50 ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800');
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-6 py-4">
                                <span class="text-sm font-bold text-slate-900">{{ $mark->subject }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-slate-600 capitalize">{{ str_replace('_', ' ', $mark->exam_type) }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm font-bold text-slate-900">{{ $mark->marks_obtained }}/{{ $mark->total_marks }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $badgeClass }}">
                                    {{ number_format($percentage, 0) }}%
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-sm text-slate-500 italic">No marks recorded yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Remarks -->
    <div class="space-y-4">
        <h3 class="text-lg font-extrabold text-slate-900 px-1">Teacher Remarks</h3>
        @forelse($recentRemarks as $remark)
        <div class="card-modern p-6 relative overflow-hidden">
            <!-- Decorative accent -->
            <div class="absolute top-0 right-0 w-1.5 h-full bg-[#2c3e80]/15"></div>
            
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-xl bg-[#2c3e80] text-white flex items-center justify-center font-bold text-sm shrink-0">
                    {{ substr($remark->teacher->name ?? 'T', 0, 1) }}
                </div>
                <div>
                    <h4 class="text-sm font-bold text-slate-900">{{ $remark->teacher->name ?? 'Teacher' }}</h4>
                    <p class="text-xs text-slate-500">{{ \Carbon\Carbon::parse($remark->date)->format('M d, Y') }}</p>
                </div>
            </div>
            <p class="text-sm text-slate-600 italic leading-relaxed">
                "{{ $remark->remark_text }}"
            </p>
        </div>
        @empty
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-8 text-center">
            <p class="text-sm text-slate-500 italic">No remarks from teachers yet.</p>
        </div>
        @endforelse
        
        <a href="{{ route('student.remarks') }}" class="block text-center py-3 bg-white text-[#2c3e80] rounded-xl border border-dashed border-[#2c3e80]/30 hover:bg-[#eef2fb] transition text-sm font-bold shadow-sm">
            View All Remarks
        </a>
    </div>
</div>
@endsection
