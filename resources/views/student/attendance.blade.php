@extends('layouts.app')

@push('sidebar-links')
    @include('partials.student-sidebar-links')
@endpush

@section('content')
<style>
@media (max-width: 768px) {
    /* Filter form — stack and full-width button */
    .student-attendance-filter {
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 12px !important;
    }
    .student-attendance-filter button[type="submit"] {
        width: 100% !important;
    }
    .student-attendance-filter .flex-grow {
        min-width: 0 !important;
        width: 100% !important;
    }

    /* Table cells — tighter padding on mobile */
    .student-attendance-table th,
    .student-attendance-table td {
        padding-left: 10px !important;
        padding-right: 10px !important;
        font-size: 12px !important;
    }

    /* Summary cards — min padding */
    .summary-card {
        padding: 14px !important;
    }
    .summary-card .text-3xl {
        font-size: 1.5rem !important;
    }

    /* Filter tabs — smaller text on mobile */
    .filter-tabs a {
        padding-left: 12px !important;
        padding-right: 12px !important;
        font-size: 12px !important;
    }
}
</style>

<div class="mb-8">
    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">My Attendance</h1>
    <p class="text-sm text-slate-600 font-medium mt-1">View and filter your attendance history.</p>
</div>

<!-- Summary Cards Row -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Classes -->
    <div class="card-modern p-5 border-l-4 border-l-purple-500 summary-card">
        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Classes</p>
        <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $summary['total'] }}</p>
    </div>

    <!-- Present -->
    <div class="card-modern p-5 border-l-4 border-l-emerald-500 summary-card">
        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Present</p>
        <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $summary['present'] }}</p>
    </div>

    <!-- Absent -->
    <div class="card-modern p-5 border-l-4 border-l-red-500 summary-card">
        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Absent</p>
        <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $summary['absent'] }}</p>
    </div>

    <!-- Attendance % -->
    <div class="card-modern p-5 border-l-4 border-l-[#2c3e80] summary-card">
        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Attendance %</p>
        <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $summary['percentage'] }}%</p>
        
        @php
            $percent = (float) $summary['percentage'];
            $progressColor = $percent >= 75 ? 'bg-emerald-500' : ($percent >= 50 ? 'bg-amber-500' : 'bg-red-500');
        @endphp
        <!-- Progress Bar -->
        <div class="w-full bg-slate-100 rounded-full h-2 mt-3">
            <div class="{{ $progressColor }} h-2 rounded-full" style="width: {{ min($percent, 100) }}%"></div>
        </div>
    </div>
</div>

<!-- Filter Tabs & Form -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 mb-8">
    <div class="flex border-b border-slate-200 mb-6 filter-tabs">
        <a href="{{ route('student.attendance', ['view_mode' => 'month']) }}" 
           class="px-5 py-2.5 border-b-2 text-sm font-bold transition-all flex items-center gap-2 {{ ($view_mode ?? 'month') === 'month' ? 'border-[#2c3e80] text-[#2c3e80]' : 'border-transparent text-slate-500 hover:text-slate-700' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002-2z"></path></svg>
            Filter by Month
        </a>
        <a href="{{ route('student.attendance', ['view_mode' => 'date']) }}" 
           class="px-5 py-2.5 border-b-2 text-sm font-bold transition-all flex items-center gap-2 {{ ($view_mode ?? 'month') === 'date' ? 'border-[#2c3e80] text-[#2c3e80]' : 'border-transparent text-slate-500 hover:text-slate-700' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002-2z"></path></svg>
            Filter by Date
        </a>
    </div>

    <form action="{{ route('student.attendance') }}" method="GET" class="flex flex-wrap items-end gap-4 student-attendance-filter">
        <input type="hidden" name="view_mode" value="{{ $view_mode ?? 'month' }}">

        @if(($view_mode ?? 'month') === 'date')
            <div class="flex-grow min-w-[200px]">
                <label for="date" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Select Date</label>
                <input type="date" name="date" id="date" value="{{ $selected_date ?? date('Y-m-d') }}" 
                       class="w-full bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80]/20 focus:border-[#2c3e80] text-sm py-2.5 px-3.5 text-slate-800 font-semibold transition">
            </div>
        @else
            <div class="flex-grow min-w-[200px]">
                <label for="month" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Select Month</label>
                <select name="month" id="month" class="w-full bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80]/20 focus:border-[#2c3e80] text-sm px-3.5 py-2.5 text-slate-800">
                    @foreach(range(1, 12) as $m)
                        <option value="{{ $m }}" {{ $selected_month == $m ? 'selected' : '' }}>
                            {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex-grow min-w-[200px]">
                <label for="year" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Select Year</label>
                <select name="year" id="year" class="w-full bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80]/20 focus:border-[#2c3e80] text-sm px-3.5 py-2.5 text-slate-800">
                    @foreach(range(date('Y') - 1, date('Y') + 1) as $y)
                        <option value="{{ $y }}" {{ $selected_year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        <button type="submit" class="btn-brand px-6 py-2.5 rounded-xl text-sm h-[42px]">
            Filter Records
        </button>
    </form>
</div>

<!-- Attendance Table -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
    @if($attendance->isEmpty())
        <div class="p-20 text-center">
            <svg class="w-16 h-16 text-slate-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002-2z"></path></svg>
            <p class="text-slate-500 font-medium italic text-sm">No attendance records found for this period.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left student-attendance-table">
                <thead class="bg-[#2c3e80] text-white">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Date</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Day of Week</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Subject / Slot</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Marked By</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($attendance as $record)
                    @php
                        $statusBadge = match($record->status) {
                            'present' => 'bg-emerald-100 text-emerald-800',
                            'absent' => 'bg-red-100 text-red-800',
                            'late' => 'bg-amber-100 text-amber-800',
                            default => 'bg-slate-100 text-slate-700'
                        };
                    @endphp
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="px-6 py-4">
                            <span class="text-sm font-bold text-slate-900">{{ \Carbon\Carbon::parse($record->date)->format('M d, Y') }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm text-slate-500">{{ \Carbon\Carbon::parse($record->date)->format('l') }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm font-bold text-slate-700">{{ $record->period_slot ?? 'General Slot' }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $statusBadge }}">
                                {{ $record->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm text-slate-600">{{ $record->marker->name ?? 'System' }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <!-- Pagination -->
        <div class="px-6 py-4 bg-slate-50/70 border-t border-slate-100">
            {{ $attendance->appends([
                'view_mode' => $view_mode ?? 'month',
                'month' => $selected_month,
                'year' => $selected_year,
                'date' => $selected_date
            ])->links() }}
        </div>
    @endif
</div>
@endsection
