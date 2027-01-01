@php
    $navItems = [
        ['route' => 'student.dashboard', 'match' => 'student.dashboard', 'label' => 'Dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
        ['route' => 'student.attendance', 'match' => 'student.attendance*', 'label' => 'View Attendance', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002-2z'],
        ['route' => 'student.marks', 'match' => 'student.marks*', 'label' => 'View Marks', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
        ['route' => 'student.assignments', 'match' => 'student.assignments*', 'label' => 'Assignments', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
        ['route' => 'student.remarks', 'match' => 'student.remarks*', 'label' => 'Remarks', 'icon' => 'M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z'],
        ['route' => 'student.timetable', 'match' => 'student.timetable*', 'label' => 'Timetable', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['route' => 'student.contact', 'match' => 'student.contact*', 'label' => 'Contact Us', 'icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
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
