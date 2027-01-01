@extends('layouts.app')

@push('sidebar-links')
    @include('partials.teacher-sidebar-links')
@endpush

@section('content')
<div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">My Teaching Schedule</h1>
        <p class="text-sm text-slate-600 font-medium mt-1">{{ $timetable->flatten()->count() }} classes this week</p>
    </div>
    <div class="no-print">
        <button onclick="window.print()" class="btn-brand-outline px-6 py-2.5 rounded-xl text-sm flex items-center gap-2">
            <svg class="w-4 h-4 text-[#2c3e80]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
            Print Timetable
        </button>
    </div>
</div>

@if($timetable->isNotEmpty())
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-[#2c3e80] text-white">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-widest border-r border-white/10 min-w-[150px]">Time Slot</th>
                        @foreach(['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'] as $day)
                            <th class="day-header px-6 py-4 text-sm font-bold border-r border-white/10 text-center min-w-[160px]" data-day="{{ $day }}">
                                {{ $day }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @php
                        $time_slots = $timetable->flatten()->sortBy('time_start')->unique(function ($item) {
                            return $item->time_start . $item->time_end;
                        });
                        $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                    @endphp

                    @foreach($time_slots as $slot)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="px-6 py-6 border-r border-slate-100 bg-slate-50/50">
                            <div class="flex items-center gap-3">
                                <div class="w-1.5 h-10 bg-[#2c3e80] rounded-full"></div>
                                <div>
                                    <p class="text-sm font-bold text-slate-900">
                                        {{ \Carbon\Carbon::parse($slot->time_start)->format('h:i A') }}
                                    </p>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase">to</p>
                                    <p class="text-sm font-bold text-slate-900">
                                        {{ \Carbon\Carbon::parse($slot->time_end)->format('h:i A') }}
                                    </p>
                                </div>
                            </div>
                        </td>

                        @foreach($days as $day)
                            <td class="px-4 py-6 border-r border-slate-100 text-center">
                                @php
                                    $entry = $timetable->get($day)?->first(function($item) use ($slot) {
                                        return $item->time_start == $slot->time_start && $item->time_end == $slot->time_end;
                                    });
                                @endphp

                                @if($entry)
                                    <div class="bg-[#eef2fb] rounded-xl p-3 border border-[#2c3e80]/15">
                                        <p class="text-sm font-bold text-[#2c3e80] leading-tight mb-1">
                                            {{ $entry->academicClass->name ?? 'Class' }}
                                        </p>
                                        <p class="text-[11px] font-semibold text-slate-600">
                                            {{ $entry->subject }}
                                        </p>
                                    </div>
                                @else
                                    <span class="text-slate-300 font-bold">-</span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@else
    <div class="py-24 text-center bg-white rounded-2xl border border-slate-200/80 shadow-sm px-6">
        <div class="w-20 h-20 bg-[#eef2fb] rounded-2xl flex items-center justify-center mx-auto mb-4 text-[#2c3e80]">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
        <h3 class="text-lg font-extrabold text-slate-900">No schedule found</h3>
        <p class="text-slate-500 font-medium italic mt-1 text-sm">Please contact the administrator to assign your classes.</p>
    </div>
@endif

@push('scripts')
<style>
@media print {
    aside, #sidebar, #navbar, .no-print, .sidebar-links { display: none !important; }
    .content-area { margin: 0 !important; width: 100% !important; padding: 0 !important; }
    body { background: white !important; }
    .bg-white { border: none !important; box-shadow: none !important; }
    .day-header.bg-\[\#1e2d5e\] { background-color: #2c3e80 !important; -webkit-print-color-adjust: exact; }
}
</style>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        const today = days[new Date().getDay()];
        
        document.querySelectorAll('.day-header').forEach(th => {
            if (th.dataset.day === today) {
                th.classList.add('bg-[#1e2d5e]', 'text-amber-300');
                
                // Highlight the entire column cells slightly
                const index = Array.from(th.parentNode.children).indexOf(th);
                document.querySelectorAll('tbody tr').forEach(tr => {
                    const td = tr.children[index];
                    if (td) td.classList.add('bg-[#eef2fb]/40');
                });
            }
        });
    });
</script>
@endpush
@endsection
