@extends('layouts.app')

@push('sidebar-links')
    @include('partials.admin-sidebar-links')
@endpush

@section('content')
<div class="mb-8 no-print">
    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Academic Reports</h1>
    <p class="text-sm text-slate-500 font-medium mt-1">Generate and view detailed analytical reports.</p>
</div>

<!-- Tabs Navigation -->
<div class="flex flex-wrap gap-2 mb-8 no-print">
    <a href="{{ route('admin.reports', ['tab' => 'attendance']) }}"
       class="px-5 py-2.5 rounded-xl text-sm font-bold transition {{ $tab == 'attendance' ? 'bg-[#b45309] text-white shadow-sm' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50' }}">
        Attendance Report
    </a>
    <a href="{{ route('admin.reports', ['tab' => 'marks']) }}"
       class="px-5 py-2.5 rounded-xl text-sm font-bold transition {{ $tab == 'marks' ? 'bg-[#b45309] text-white shadow-sm' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50' }}">
        Marks Analytics
    </a>
    <a href="{{ route('admin.reports', ['tab' => 'student']) }}"
       class="px-5 py-2.5 rounded-xl text-sm font-bold transition {{ $tab == 'student' ? 'bg-[#b45309] text-white shadow-sm' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50' }}">
        Student Profile Report
    </a>
    <a href="{{ route('admin.reports', ['tab' => 'overview']) }}"
       class="px-5 py-2.5 rounded-xl text-sm font-bold transition {{ $tab == 'overview' ? 'bg-[#b45309] text-white shadow-sm' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50' }}">
        Student Overview
    </a>
</div>

<!-- Tab Content -->
@if($tab == 'attendance')
    <div class="bg-white p-5 sm:p-6 rounded-2xl shadow-sm border border-slate-200/80 mb-8 no-print">
        <form method="GET" action="{{ route('admin.reports') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <input type="hidden" name="tab" value="attendance">
            <div>
                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Class</label>
                <select name="class_id" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition">
                    <option value="">Select Class</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Month</label>
                <select name="month" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition">
                    @foreach(range(1, 12) as $m)
                        <option value="{{ $m }}" {{ (request('month') ?? date('n')) == $m ? 'selected' : '' }}>
                            {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Year</label>
                <select name="year" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition">
                    @foreach(range(date('Y')-2, date('Y')) as $y)
                        <option value="{{ $y }}" {{ (request('year') ?? date('Y')) == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="btn-brand w-full py-2.5 text-sm">
                    Generate Report
                </button>
            </div>
        </form>
    </div>

    @if(count($attendance_report) > 0)
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-[#2c3e80] text-white text-xs font-bold uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-3.5">Student Name</th>
                        <th class="px-6 py-3.5">Roll No</th>
                        <th class="px-6 py-3.5">Total Classes</th>
                        <th class="px-6 py-3.5">Present</th>
                        <th class="px-6 py-3.5">Absent</th>
                        <th class="px-6 py-3.5">Late</th>
                        <th class="px-6 py-3.5 text-right">Percentage</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($attendance_report as $data)
                    @php
                        $perc = $data['percentage'];
                        $color = $perc >= 75 ? 'bg-emerald-100 text-emerald-800' : ($perc >= 50 ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800');
                    @endphp
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 text-sm font-bold text-slate-900">{{ $data['name'] }}</td>
                        <td class="px-6 py-4 text-sm font-bold text-[#2c3e80]">{{ $data['roll_no'] }}</td>
                        <td class="px-6 py-4 text-sm text-slate-700">{{ $data['total_days'] }}</td>
                        <td class="px-6 py-4 text-sm font-bold text-emerald-700">{{ $data['present'] }}</td>
                        <td class="px-6 py-4 text-sm font-bold text-red-600">{{ $data['absent'] }}</td>
                        <td class="px-6 py-4 text-sm font-bold text-amber-700">{{ $data['late'] }}</td>
                        <td class="px-6 py-4 text-right">
                            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $color }}">
                                {{ $perc }}%
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @else
    <div class="bg-white py-20 rounded-2xl border border-dashed border-slate-300 flex flex-col items-center justify-center text-center">
        <p class="text-slate-400 italic">Select filters above to generate report.</p>
    </div>
    @endif

@elseif($tab == 'marks')
    <div class="bg-white p-5 sm:p-6 rounded-2xl shadow-sm border border-slate-200/80 mb-8 no-print">
        <form method="GET" action="{{ route('admin.reports') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <input type="hidden" name="tab" value="marks">
            <div>
                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Class</label>
                <select name="class_id" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition">
                    <option value="">Select Class</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Exam Type</label>
                <select name="exam_type" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition">
                    <option value="">All Exams</option>
                    <option value="weekly_assessment" {{ request('exam_type') == 'weekly_assessment' ? 'selected' : '' }}>Weekly Assessment</option>
                    <option value="mock_test" {{ request('exam_type') == 'mock_test' ? 'selected' : '' }}>Mock Test</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="btn-brand w-full py-2.5 text-sm">
                    Generate Report
                </button>
            </div>
        </form>
    </div>

    @if(count($marks_report) > 0)
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-[#2c3e80] text-white text-xs font-bold uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-3.5">Roll No</th>
                        <th class="px-6 py-3.5">Student Name</th>
                        <th class="px-6 py-3.5">Subject</th>
                        <th class="px-6 py-3.5">Exam Type</th>
                        <th class="px-6 py-3.5">Topic</th>
                        <th class="px-6 py-3.5">Date</th>
                        <th class="px-6 py-3.5">Marks Obtained</th>
                        <th class="px-6 py-3.5">Total Marks</th>
                        <th class="px-6 py-3.5 text-center">Percentage</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @php $sum_perc = 0; @endphp
                    @foreach($marks_report as $data)
                    @php $sum_perc += $data['percentage']; @endphp
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 text-sm font-bold text-[#2c3e80]">{{ $data['roll_no'] }}</td>
                        <td class="px-6 py-4 text-sm font-bold text-slate-900">{{ $data['name'] }}</td>
                        <td class="px-6 py-4 text-sm text-slate-700 font-semibold">{{ $data['subject'] }}</td>
                        <td class="px-6 py-4">
                            <span class="text-xs font-bold text-[#2c3e80] uppercase bg-[#eef2fb] px-2.5 py-1 rounded-md inline-block">{{ str_replace('_', ' ', $data['exam_type']) }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600">{{ $data['topic'] }}</td>
                        <td class="px-6 py-4 text-sm text-slate-500 whitespace-nowrap">{{ \Carbon\Carbon::parse($data['date'])->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-sm font-bold text-slate-900">{{ $data['marks'] }}</td>
                        <td class="px-6 py-4 text-sm text-slate-500">{{ $data['total'] }}</td>
                        <td class="px-6 py-4 text-center text-sm font-bold text-emerald-700">{{ $data['percentage'] }}%</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-slate-50 border-t border-slate-200">
                    <tr class="font-bold">
                        <td colspan="8" class="px-6 py-4 text-sm text-slate-600 uppercase tracking-wider text-right pr-12">Class Average</td>
                        <td class="px-6 py-4 text-center text-lg text-[#2c3e80]">{{ number_format($sum_perc / count($marks_report), 1) }}%</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    @else
    <div class="bg-white py-20 rounded-2xl border border-dashed border-slate-300 flex flex-col items-center justify-center text-center">
        <p class="text-slate-400 italic">Select filters above to generate marks report.</p>
    </div>
    @endif

@elseif($tab == 'student')
    <div class="bg-white p-5 sm:p-6 rounded-2xl shadow-sm border border-slate-200/80 mb-8 no-print">
        <form method="GET" action="{{ route('admin.reports') }}" class="flex flex-col sm:flex-row gap-4">
            <input type="hidden" name="tab" value="student">
            <div class="flex-grow">
                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Student Search</label>
                <input type="text" name="student_search" value="{{ request('student_search') }}" placeholder="Enter Student Name or Roll Number" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition">
            </div>
            <div class="flex items-end">
                <button type="submit" class="btn-brand px-8 py-2.5 text-sm w-full sm:w-auto">
                    Search Profile
                </button>
            </div>
        </form>
    </div>

    @if($selected_student)
    <div id="student-report-card">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 no-print">
            <h3 class="text-xl font-extrabold text-slate-900">Generated Report Card</h3>
            <button type="button" onclick="window.print()" class="bg-white text-slate-700 border border-slate-300 px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-slate-50 transition inline-flex items-center justify-center gap-2 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Print Report Card
            </button>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 border-t-4 border-t-[#2c3e80] p-6 sm:p-8 mb-8">
            <div class="flex flex-col md:flex-row gap-8 items-center md:items-start">
                <div class="w-24 h-24 sm:w-28 sm:h-28 bg-gradient-to-br from-[#2c3e80] to-[#1e2d5e] text-white rounded-full flex items-center justify-center text-4xl font-extrabold shrink-0 shadow-md">
                    {{ substr($selected_student->user->name, 0, 1) }}
                </div>
                <div class="flex-grow grid grid-cols-2 md:grid-cols-3 gap-6 w-full">
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Student Name</p>
                        <p class="text-lg font-extrabold text-slate-900">{{ $selected_student->user->name }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Roll Number</p>
                        <p class="text-lg font-extrabold text-[#2c3e80]">{{ $selected_student->roll_number }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Class</p>
                        <p class="text-lg font-extrabold text-slate-900">{{ $selected_student->academicClass->name }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Class Rank</p>
                        <p class="text-lg font-extrabold text-emerald-700">#{{ $selected_student->class_rank ?? 'N/A' }} <span class="text-xs text-slate-400 font-normal">/ {{ $selected_student->total_class_students ?? '-' }}</span></p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Admission Date</p>
                        <p class="text-sm font-bold text-slate-700">{{ \Carbon\Carbon::parse($selected_student->admission_date)->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Parent Name</p>
                        <p class="text-sm font-bold text-slate-700">{{ $selected_student->parent_name }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Contact</p>
                        <p class="text-sm font-bold text-slate-700">{{ $selected_student->parent_phone }}</p>
                    </div>
                </div>
            </div>

            <!-- Attendance Progress -->
            <div class="mt-8 pt-8 border-t border-slate-100">
                <div class="flex items-center justify-between mb-3">
                    <h4 class="font-bold text-slate-900">Academic Attendance Overview</h4>
                    <span class="text-lg font-extrabold text-[#2c3e80]">{{ $selected_student->attendance_percentage ?? 0 }}%</span>
                </div>
                <div class="w-full bg-slate-100 rounded-full h-3.5 overflow-hidden">
                    <div class="bg-[#2c3e80] h-full rounded-full transition-all duration-700" style="width: {{ $selected_student->attendance_percentage ?? 0 }}%"></div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8">
            <!-- Performance Table -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
                <div class="p-6 border-b border-slate-100 bg-slate-50">
                    <h4 class="font-extrabold text-slate-900">Recent Exam Results</h4>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-[#2c3e80] text-white text-xs font-bold uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-3">Subject</th>
                                <th class="px-6 py-3">Exam</th>
                                <th class="px-6 py-3 text-right">Marks</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($selected_student->marks as $mark)
                            <tr class="text-sm hover:bg-slate-50 transition">
                                <td class="px-6 py-4 font-bold text-slate-800">{{ $mark->subject }}</td>
                                <td class="px-6 py-4 text-slate-600 capitalize">{{ str_replace('_', ' ', $mark->exam_type) }}</td>
                                <td class="px-6 py-4 text-right font-bold text-[#2c3e80]">{{ $mark->marks_obtained }}/{{ $mark->total_marks }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="px-6 py-8 text-center text-slate-400 italic">No mark records found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Remarks -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6">
                <h4 class="font-extrabold text-slate-900 mb-6 border-b border-slate-100 pb-4">Teacher Observations</h4>
                <div class="space-y-6">
                    @forelse($selected_student->remarks as $remark)
                    <div class="relative pl-6 border-l-2 border-[#d97706]">
                        <div class="absolute -left-[5px] top-0 w-2.5 h-2.5 rounded-full bg-[#d97706]"></div>
                        <p class="text-sm text-slate-700 italic">"{{ $remark->remark_text }}"</p>
                        <p class="text-xs font-bold text-slate-500 uppercase mt-2">— {{ $remark->teacher->name }}, {{ \Carbon\Carbon::parse($remark->created_at)->format('d M Y') }}</p>
                    </div>
                    @empty
                    <p class="text-center text-slate-400 italic py-8">No specific remarks recorded.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="bg-white py-20 rounded-2xl border border-dashed border-slate-300 flex flex-col items-center justify-center text-center">
        <p class="text-slate-400 italic">Search for a student by name or roll number to view profile report.</p>
    </div>
    @endif

@elseif($tab == 'overview')
    @if(empty($classPerformance))
        <div class="bg-white py-20 rounded-2xl border border-dashed border-slate-300 flex flex-col items-center justify-center text-center">
            <p class="text-slate-400 italic">No marks data available to generate overview.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
            @foreach($classPerformance as $performance)
                <div class="card-modern overflow-hidden flex flex-col">
                    <div class="bg-[#2c3e80] px-6 py-4 border-b-4 border-b-[#d97706] flex justify-between items-center text-white">
                        <h3 class="text-lg font-extrabold">{{ $performance->class->name }}</h3>
                    </div>
                    <div class="p-6 flex-grow flex flex-col gap-5">
                        @if($performance->top_student)
                        <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4">
                            <h4 class="text-xs font-bold text-emerald-800 uppercase tracking-wider mb-1">Top Performer</h4>
                            <p class="text-sm font-bold text-slate-900">{{ $performance->top_student->user->name ?? 'Unknown' }}</p>
                            <p class="text-xs text-slate-600 mt-1">Roll No: {{ $performance->top_student->roll_number }}</p>
                            <p class="text-2xl font-extrabold text-emerald-700 mt-2">{{ number_format($performance->top_avg, 1) }}%</p>
                        </div>
                        @endif

                        @if($performance->weakest_student)
                        <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                            <h4 class="text-xs font-bold text-red-800 uppercase tracking-wider mb-1">Needs Attention</h4>
                            <p class="text-sm font-bold text-slate-900">{{ $performance->weakest_student->user->name ?? 'Unknown' }}</p>
                            <p class="text-xs text-slate-600 mt-1">Roll No: {{ $performance->weakest_student->roll_number }}</p>
                            <p class="text-2xl font-extrabold text-red-700 mt-2">{{ number_format($performance->weakest_avg, 1) }}%</p>
                        </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif

@endif

@push('scripts')
<style>
@media print {
    aside, header, .no-print, footer { display: none !important; }
    main { padding: 0 !important; margin: 0 !important; }
    .lg\:ml-64 { margin-left: 0 !important; }
    #student-report-card { border: none !important; box-shadow: none !important; }
    body { background: white !important; }
}
</style>
@endpush
@endsection
