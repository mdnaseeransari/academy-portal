@php
    $navItems = [
        ['route' => 'teacher.dashboard', 'match' => 'teacher.dashboard', 'label' => 'Dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
        ['route' => 'teacher.attendance', 'match' => 'teacher.attendance*', 'label' => 'Mark Attendance', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002-2z'],
        ['route' => 'teacher.marks', 'match' => 'teacher.marks*', 'label' => 'Upload Marks', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
        ['route' => 'teacher.remarks', 'match' => 'teacher.remarks*', 'label' => 'Add Remark', 'icon' => 'M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z'],
        ['route' => 'teacher.students', 'match' => 'teacher.students*', 'label' => 'My Students', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'],
        ['route' => 'teacher.assignments', 'match' => ['teacher.assignments*', 'teacher.submissions*'], 'label' => 'Assignments', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01'],
        ['route' => 'teacher.timetable', 'match' => 'teacher.timetable*', 'label' => 'Timetable', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
    ];
@endphp

@foreach($navItems as $item)
    @php
        $isActive = request()->routeIs($item['match']);
    @endphp
    <a href="{{ route($item['route']) }}"
       @click="sidebarOpen = false"
       @if($isActive) aria-current="page" @endif
       class="flex items-center gap-3 px-4 py-2.5 rounded-xl mx-2.5 text-sm transition-all duration-150 {{ $isActive ? 'bg-white/15 text-white font-bold border-l-4 border-[#d97706] shadow-sm' : 'text-slate-200 hover:text-white hover:bg-white/10 font-medium' }}">
        <svg class="w-5 h-5 shrink-0 {{ $isActive ? 'text-amber-300' : 'text-slate-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"></path>
        </svg>
        <span class="truncate">{{ $item['label'] }}</span>
    </a>
@endforeach
