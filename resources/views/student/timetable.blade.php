@extends('layouts.app')

@push('sidebar-links')
    @include('partials.student-sidebar-links')
@endpush

@section('content')
<div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Class Timetable — {{ $class->name }}</h1>
        <p class="text-sm text-slate-600 font-medium mt-1">Weekly schedule for your academic sessions.</p>
    </div>
    <button onclick="window.print()" class="no-print btn-brand-outline px-6 py-2.5 rounded-xl text-sm flex items-center gap-2">
        <svg class="w-4 h-4 text-[#2c3e80]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
        Print Timetable
    </button>
</div>

@php
    $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
    
    // Flatten the grouped collection to find all unique time slots
    $allSlots = collect();
    foreach ($timetable as $day => $slots) {
        $allSlots = $allSlots->concat($slots);
    }
    
    $uniqueTimes = $allSlots->sortBy('time_start')->unique('time_start');
@endphp

<div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
    @if($allSlots->isEmpty())
        <div class="py-20 text-center px-6">
            <svg class="w-16 h-16 text-slate-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <p class="text-slate-500 font-medium italic text-sm">Timetable not yet set. Please contact admin.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse" id="timetable-table">
                <thead class="bg-[#2c3e80] text-white">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider border-b border-white/10">Time</th>
                        @foreach($days as $day)
                            <th data-day="{{ $day }}" class="px-6 py-4 text-xs font-bold uppercase tracking-wider border-b border-white/10 min-w-[150px]">
                                {{ $day }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($uniqueTimes as $timeRow)
                        <tr>
                            <td class="px-6 py-4 bg-slate-50/70 whitespace-nowrap">
                                <span class="text-xs font-bold text-[#2c3e80]">
                                    {{ \Carbon\Carbon::parse($timeRow->time_start)->format('h:i A') }}
                                </span>
                                <p class="text-[10px] text-slate-500 mt-1 font-medium">
                                    {{ \Carbon\Carbon::parse($timeRow->time_end)->format('h:i A') }}
                                </p>
                            </td>
                            
                            @foreach($days as $day)
                                @php
                                    $period = $timetable->has($day) 
                                        ? $timetable->get($day)->where('time_start', $timeRow->time_start)->first() 
                                        : null;
                                @endphp
                                <td data-day="{{ $day }}" class="px-6 py-4 border-l border-slate-100 transition hover:bg-slate-50/50">
                                    @if($period)
                                        <p class="text-sm font-bold text-slate-900">{{ $period->subject }}</p>
                                        <p class="text-[11px] text-slate-500 mt-1 flex items-center gap-1 font-medium">
                                            {{ $period->teacher->name ?? 'Staff' }}
                                        </p>
                                    @else
                                        <p class="text-sm text-slate-300 text-center">-</p>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@push('scripts')
<style>
    @media print {
        aside, #sidebar, #navbar, .no-print, .sidebar-overlay { display: none !important; }
        .ml-64 { margin-left: 0 !important; }
        .p-6 { padding: 0 !important; }
        body { background: white !important; }
        .bg-white { box-shadow: none !important; border: 1px solid #eee !important; }
        table { width: 100% !important; }
        th, td { padding: 8px !important; border: 1px solid #eee !important; }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        const todayName = days[new Date().getDay()];
        
        // Highlight today's column
        const headers = document.querySelectorAll('th[data-day]');
        const cells = document.querySelectorAll('td[data-day]');
        
        headers.forEach(header => {
            if (header.getAttribute('data-day') === todayName) {
                header.classList.add('bg-[#1e2d5e]', 'text-amber-300');
            }
        });
        
        cells.forEach(cell => {
            if (cell.getAttribute('data-day') === todayName) {
                cell.classList.add('bg-[#eef2fb]/40');
            }
        });
    });
</script>
@endpush
@endsection
