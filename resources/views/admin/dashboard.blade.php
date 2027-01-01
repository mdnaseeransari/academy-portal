@extends('layouts.app')

@push('sidebar-links')
    @include('partials.admin-sidebar-links')
@endpush

@section('content')
<div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Admin Dashboard</h1>
        <p class="text-sm text-slate-500 font-medium mt-1">System overview and management console.</p>
    </div>
</div>

<!-- Stats Row -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6 mb-8">
    <div class="card-modern p-5 border-t-4 border-t-[#2c3e80]">
        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Students</p>
        <p class="text-3xl font-extrabold text-slate-900 mt-1.5">{{ number_format($stats['students']) }}</p>
    </div>
    <div class="card-modern p-5 border-t-4 border-t-emerald-600">
        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Teachers</p>
        <p class="text-3xl font-extrabold text-slate-900 mt-1.5">{{ number_format($stats['teachers']) }}</p>
    </div>
    <div class="card-modern p-5 border-t-4 border-t-red-600 relative">
        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Unread Messages</p>
        <div class="flex items-center gap-2.5 mt-1.5">
            <p class="text-3xl font-extrabold text-slate-900">{{ $stats['unread_contacts'] }}</p>
            @if($stats['unread_contacts'] > 0)
                <span class="relative flex h-3 w-3">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-red-600"></span>
                </span>
            @endif
        </div>
    </div>
    <div class="card-modern p-5 border-t-4 border-t-[#d97706] relative">
        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Pending Approvals</p>
        <div class="flex items-center gap-2.5 mt-1.5">
            <p class="text-3xl font-extrabold text-slate-900">{{ $stats['pending_count'] }}</p>
            @if($stats['pending_count'] > 0)
                <span class="relative flex h-3 w-3">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-[#d97706]"></span>
                </span>
            @endif
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-5 gap-6 lg:gap-8">
    <!-- Attendance Overview -->
    <div class="lg:col-span-3 flex flex-col min-w-0">
        <div class="mb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <h3 class="text-lg font-extrabold text-slate-900">Attendance Overview</h3>
            <form action="{{ route('admin.dashboard') }}" method="GET" class="flex items-center gap-2">
                @if(isset($selected_class_id))
                    <input type="hidden" name="class_id" value="{{ $selected_class_id }}">
                @endif
                <label class="sr-only">Date</label>
                <input type="date" name="date" value="{{ $selected_date ?? date('Y-m-d') }}" onchange="this.form.submit()"
                       class="border border-slate-300 rounded-xl px-3.5 py-2 text-xs focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] text-slate-700 bg-white shadow-sm font-semibold">
            </form>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden flex-1">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-[#2c3e80] text-white">
                        <tr>
                            <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider">Class Name</th>
                            <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-center">Present</th>
                            <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-center">Absent</th>
                            <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-center">Total</th>
                            <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-right">Percentage</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($attendance_overview as $item)
                        @php
                            $percentage = $item['percentage'] ?? 0;
                            $badgeColor = $percentage >= 75 ? 'bg-emerald-100 text-emerald-800' : ($percentage >= 50 ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800');
                        @endphp
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 font-bold text-slate-800 text-sm">{{ $item['class_name'] }}</td>
                            <td class="px-6 py-4 text-center text-sm font-semibold text-emerald-700">{{ $item['present'] }}</td>
                            <td class="px-6 py-4 text-center text-sm font-semibold text-red-600">{{ $item['absent'] }}</td>
                            <td class="px-6 py-4 text-center text-sm font-bold text-slate-600">{{ $item['total'] }}</td>
                            <td class="px-6 py-4 text-right">
                                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $badgeColor }}">
                                    {{ $percentage }}%
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-400 italic text-sm">No attendance recorded for this date.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Registrations -->
    <div class="lg:col-span-2 flex flex-col min-w-0">
        <h3 class="text-lg font-extrabold text-slate-900 mb-4">Recent Student Admissions</h3>
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 flex-1">
            <div class="space-y-5">
                @forelse($recent_students as $student)
                <div class="flex items-center justify-between pb-5 border-b border-slate-100 last:border-0 last:pb-0 gap-3">
                    <div class="min-w-0">
                        <p class="font-bold text-slate-900 text-sm truncate">{{ $student->user->name }}</p>
                        <p class="text-xs text-[#2c3e80] font-semibold mt-1">{{ $student->academicClass->name ?? 'Unassigned' }}</p>
                    </div>
                    <div class="text-right shrink-0">
                        <p class="text-xs font-bold text-slate-500">
                            {{ \Carbon\Carbon::parse($student->created_at)->format('d M Y') }}
                        </p>
                    </div>
                </div>
                @empty
                <p class="text-center text-slate-400 italic text-sm py-4">No recent registrations.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
