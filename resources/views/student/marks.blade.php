@extends('layouts.app')

@push('sidebar-links')
    @include('partials.student-sidebar-links')
@endpush

@section('content')
<div class="mb-8">
    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">My Exam Marks</h1>
    <p class="text-sm text-slate-600 font-medium mt-1">View your performance across different subjects and exams.</p>
</div>

<!-- Filter Tabs -->
<div class="flex flex-wrap gap-2 mb-8 bg-white p-2 rounded-2xl border border-slate-200/80 shadow-sm inline-flex">
    @php
        $tabs = [
            '' => 'All',
            'weekly_assessment' => 'Weekly Assessment',
            'mock_test' => 'Mock Test'
        ];
    @endphp

    @foreach($tabs as $key => $label)
        <a href="?exam_type={{ $key }}" 
           class="px-5 py-2 text-sm font-bold rounded-xl transition {{ $exam_type == $key ? 'bg-[#2c3e80] text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-50 border border-slate-100' }}">
            {{ $label }}
        </a>
    @endforeach
</div>

<!-- Marks Table -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden mb-8">
    @if($marks->isEmpty())
        <div class="p-20 text-center">
            <svg class="w-16 h-16 text-slate-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
            <p class="text-slate-500 font-medium italic text-sm">No marks found for this filter.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-[#2c3e80] text-white">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Subject</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Topic</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Exam Type</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Marks</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-center">Percentage</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-center">Grade</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($marks as $mark)
                        @php
                            $percentage = ($mark->marks_obtained / $mark->total_marks) * 100;
                            
                            if ($percentage >= 90) {
                                $grade = 'A+';
                                $gradeClass = 'bg-emerald-200 text-emerald-900';
                            } elseif ($percentage >= 75) {
                                $grade = 'A';
                                $gradeClass = 'bg-emerald-100 text-emerald-800';
                            } elseif ($percentage >= 60) {
                                $grade = 'B';
                                $gradeClass = 'bg-[#eef2fb] text-[#2c3e80]';
                            } elseif ($percentage >= 45) {
                                $grade = 'C';
                                $gradeClass = 'bg-amber-100 text-amber-800';
                            } else {
                                $grade = 'F';
                                $gradeClass = 'bg-red-100 text-red-800';
                            }
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-6 py-4">
                                <span class="text-sm font-bold text-slate-900">{{ $mark->subject }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm font-semibold text-slate-700">{{ $mark->topic }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-slate-500 capitalize">{{ str_replace('_', ' ', $mark->exam_type) }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm font-bold text-slate-800">
                                {{ $mark->marks_obtained }} / {{ $mark->total_marks }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="text-sm font-bold text-slate-900">{{ number_format($percentage, 1) }}%</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $gradeClass }}">
                                    {{ $grade }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-500 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($mark->date)->format('M d, Y') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<!-- Subject-wise Averages -->
<div class="mb-6">
    <h3 class="text-lg font-extrabold text-slate-900 mb-4">Subject-wise Performance</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @php
            $groupedMarks = $marks->groupBy('subject');
        @endphp

        @foreach($groupedMarks as $subject => $subjectMarks)
            @php
                $avgPercentage = $subjectMarks->avg(fn($m) => ($m->marks_obtained / $m->total_marks) * 100);
                $barColor = $avgPercentage >= 75 ? 'bg-emerald-500' : ($avgPercentage >= 50 ? 'bg-amber-500' : 'bg-red-500');
            @endphp
            <div class="card-modern p-6">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="text-sm font-bold text-slate-600 uppercase tracking-wider">{{ $subject }}</h4>
                    <span class="text-lg font-extrabold text-slate-900">{{ number_format($avgPercentage, 1) }}%</span>
                </div>
                
                <!-- Progress Bar -->
                <div class="w-full bg-slate-100 rounded-full h-2">
                    <div class="{{ $barColor }} h-2 rounded-full" style="width: {{ min($avgPercentage, 100) }}%"></div>
                </div>
                <p class="text-xs text-slate-500 mt-2.5 font-medium">Average based on {{ $subjectMarks->count() }} exams</p>
            </div>
        @endforeach
    </div>
</div>
@endsection
