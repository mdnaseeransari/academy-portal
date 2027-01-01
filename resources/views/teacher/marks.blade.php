@extends('layouts.app')

@push('sidebar-links')
    @include('partials.teacher-sidebar-links')
@endpush

@section('content')
<div class="mb-8">
    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Upload Examination Marks</h1>
    <p class="text-sm text-slate-600 font-medium mt-1">Select class and exam type to enter student results.</p>
</div>

@if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3.5 rounded-xl text-sm font-medium mb-4">
        <ul class="list-disc pl-5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- Schedule a Test Section -->
<div class="bg-gradient-to-br from-[#eef2fb] to-white rounded-2xl shadow-sm border border-[#2c3e80]/20 p-6 mb-8 relative overflow-hidden">
    <!-- Decorative background element -->
    <div class="absolute -right-10 -top-10 text-[#2c3e80]/5 pointer-events-none">
        <svg class="w-40 h-40" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19a2 2 0 002 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7v-5z"/></svg>
    </div>
    
    <div class="relative z-10">
        <div class="mb-5">
            <h3 class="text-xl font-extrabold text-[#2c3e80] flex items-center gap-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                Schedule an Upcoming Exam
            </h3>
            <p class="text-sm text-slate-600 mt-1">Fill this out to immediately notify students on their dashboard about an upcoming test.</p>
        </div>

        <form action="{{ route('teacher.exams.schedule') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4 items-end">
            @csrf
            
            <div class="lg:col-span-1">
                <label class="block text-xs font-bold text-[#2c3e80] uppercase tracking-wider mb-1.5">Class</label>
                <select name="class_id" required class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm text-slate-800 bg-white shadow-sm focus:outline-none focus:ring-2 focus:ring-[#2c3e80]/20 focus:border-[#2c3e80]">
                    <option value="">-- Choose Class --</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ $selected_class == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="lg:col-span-1">
                <label class="block text-xs font-bold text-[#2c3e80] uppercase tracking-wider mb-1.5">Exam Type</label>
                <select name="exam_type" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm text-slate-800 bg-white shadow-sm focus:outline-none focus:ring-2 focus:ring-[#2c3e80]/20 focus:border-[#2c3e80]">
                    <option value="Weekly Assessment">Weekly Assessment</option>
                    <option value="Mock Test">Mock Test</option>
                </select>
            </div>

            <div class="lg:col-span-1">
                <label class="block text-xs font-bold text-[#2c3e80] uppercase tracking-wider mb-1.5">Subject</label>
                <input type="text" name="subject" value="{{ $selected_subject }}" required placeholder="Enter Subject Name" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm text-slate-800 bg-white shadow-sm focus:outline-none focus:ring-2 focus:ring-[#2c3e80]/20 focus:border-[#2c3e80]">
            </div>
            
            <div class="lg:col-span-1">
                <label class="block text-xs font-bold text-[#2c3e80] uppercase tracking-wider mb-1.5">Topic</label>
                <input type="text" name="topic" required placeholder="Exam Topic" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm text-slate-800 bg-white shadow-sm focus:outline-none focus:ring-2 focus:ring-[#2c3e80]/20 focus:border-[#2c3e80]">
            </div>
            
            <div class="lg:col-span-1">
                <label class="block text-xs font-bold text-[#2c3e80] uppercase tracking-wider mb-1.5">Date</label>
                <input type="date" name="scheduled_date" required min="{{ \Carbon\Carbon::today()->format('Y-m-d') }}" class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm text-slate-800 bg-white shadow-sm focus:outline-none focus:ring-2 focus:ring-[#2c3e80]/20 focus:border-[#2c3e80]">
            </div>

            <div class="lg:col-span-1">
                <label class="block text-xs font-bold text-[#2c3e80] uppercase tracking-wider mb-1.5">Total Marks</label>
                <input type="number" name="total_marks" min="1" value="100" required class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm text-slate-800 bg-white shadow-sm focus:outline-none focus:ring-2 focus:ring-[#2c3e80]/20 focus:border-[#2c3e80]">
            </div>

            <div class="lg:col-span-6 mt-2">
                <button type="submit" class="btn-accent px-6 py-2.5 rounded-xl text-sm flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Schedule & Notify Students
                </button>
            </div>
        </form>
    </div>
</div>

@if(isset($scheduled_exams) && $scheduled_exams->isNotEmpty())
<div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden mb-8">
    <div class="p-6 border-b border-slate-100">
        <h3 class="text-lg font-extrabold text-slate-900 flex items-center gap-2">
            <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            Scheduled Upcoming Tests
        </h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-[#2c3e80] text-white">
                <tr>
                    <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider">Class</th>
                    <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider">Subject & Topic</th>
                    <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider">Exam Type</th>
                    <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider">Date</th>
                    <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider">Total Marks</th>
                    <th class="px-4 py-3 text-xs font-bold uppercase tracking-wider text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($scheduled_exams as $exam)
                <tr class="hover:bg-slate-50/80 transition">
                    <td class="px-4 py-3">
                        <span class="bg-slate-100 text-slate-700 px-2.5 py-1 rounded-md text-xs font-bold">{{ $exam->academicClass->name ?? 'N/A' }}</span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="font-bold text-slate-900 text-sm">{{ $exam->subject }}</div>
                        <div class="text-xs text-slate-500">{{ $exam->topic }}</div>
                    </td>
                    <td class="px-4 py-3">
                        <span class="bg-[#eef2fb] text-[#2c3e80] px-2.5 py-1 rounded-md text-xs font-bold uppercase">{{ $exam->exam_type }}</span>
                    </td>
                    <td class="px-4 py-3 font-medium text-slate-800 text-sm whitespace-nowrap">
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002-2z"></path></svg>
                            {{ $exam->scheduled_date->format('M d, Y') }}
                        </span>
                    </td>
                    <td class="px-4 py-3 font-semibold text-slate-800 text-sm">{{ $exam->total_marks }}</td>
                    <td class="px-4 py-3 text-right">
                        <form action="{{ route('teacher.exams.schedule.delete', $exam->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete this scheduled exam? This will remove the notification for students.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-700 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg text-xs font-bold transition inline-flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<!-- Filter Section -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 mb-8">
    <h3 class="text-lg font-extrabold text-slate-900 mb-4">Enter Marks for an Exam</h3>
    <form action="{{ route('teacher.marks') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 items-end">
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Select Class</label>
            <select name="class_id" onchange="window.location.href = '{{ route('teacher.marks') }}?class_id=' + this.value" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80]/20 focus:border-[#2c3e80]">
                <option value="">-- Choose Class --</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ $selected_class == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Exam Type</label>
            <select name="exam_type" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80]/20 focus:border-[#2c3e80]">
                <option value="Weekly Assessment" {{ $exam_type == 'Weekly Assessment' || $exam_type == 'WEEKLY_ASSESSMENT' ? 'selected' : '' }}>Weekly Assessment</option>
                <option value="Mock Test" {{ $exam_type == 'Mock Test' || $exam_type == 'MOCK_TEST' ? 'selected' : '' }}>Mock Test</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Subject</label>
            <input type="text" name="subject" value="{{ $selected_subject }}" readonly class="w-full bg-slate-100 border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-500 cursor-not-allowed text-sm">
        </div>
        
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Topic</label>
            <input type="text" name="topic" value="{{ $topic }}" required placeholder="Exam Topic" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80]/20 focus:border-[#2c3e80]">
        </div>
        
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Date</label>
            <input type="date" name="date" value="{{ $exam_date }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80]/20 focus:border-[#2c3e80]">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Total Marks</label>
            <input type="number" name="total_marks" value="{{ $total_marks ?? 100 }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80]/20 focus:border-[#2c3e80]">
        </div>

        <div class="sm:col-span-2 lg:col-span-2">
            <button type="submit" class="btn-brand rounded-xl px-6 py-2.5 text-sm w-full h-[42px]">
                Load Students
            </button>
        </div>
    </form>
</div>

@if($students->isNotEmpty())
    <!-- Marks Entry Form -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden mb-8">
        <div class="p-6 border-b border-slate-100">
            <h3 class="text-lg font-extrabold text-slate-900">Student List</h3>
            <p class="text-xs text-slate-500 mt-1 uppercase tracking-wider">
                Entering marks for {{ count($students) }} students | 
                Subject: <span class="font-bold text-[#2c3e80]">{{ $selected_subject }}</span> | 
                Topic: <span class="font-bold text-[#2c3e80]">{{ $topic }}</span> | 
                Date: <span class="font-bold text-[#2c3e80]">{{ \Carbon\Carbon::parse($exam_date)->format('M d, Y') }}</span>
            </p>
        </div>

        @if(session('success'))
            <div class="mx-6 mt-6 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl p-4 flex items-center gap-3 text-sm font-medium">
                <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('teacher.saveMarks') }}" method="POST">
            @csrf
            <input type="hidden" name="class_id" value="{{ $selected_class }}">
            <input type="hidden" name="exam_type" value="{{ $exam_type }}">
            <input type="hidden" name="subject" value="{{ $selected_subject }}">
            <input type="hidden" name="topic" value="{{ $topic }}">
            <input type="hidden" name="date" value="{{ $exam_date }}">
            <input type="hidden" name="total_marks" value="{{ $total_marks }}">

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-[#2c3e80] text-white">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Roll No</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Student Name</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Marks Obtained</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-center">Absent</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Remarks</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($students as $student)
                        @php
                            $prevMark = $previous_marks[$student->id] ?? null;
                            $hasOldMarks = old('marks') !== null;
                            $oldStudentMark = old("marks.{$student->id}");
                            $isAbsent = $hasOldMarks
                                ? isset($oldStudentMark['absent'])
                                : ($prevMark && $prevMark->marks_obtained == 0);
                            $marksValue = $hasOldMarks
                                ? ($oldStudentMark['marks_obtained'] ?? '')
                                : ($prevMark->marks_obtained ?? '');
                            $remarksValue = $hasOldMarks
                                ? ($oldStudentMark['remarks'] ?? '')
                                : ($prevMark->remarks ?? '');
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-6 py-4">
                                <span class="text-sm font-bold text-slate-900">{{ $student->roll_number }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm font-semibold text-slate-800">{{ $student->user->name }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <input type="number" 
                                           name="marks[{{ $student->id }}][marks_obtained]" 
                                           min="0" max="{{ $total_marks }}"
                                           value="{{ $marksValue }}"
                                           class="w-20 border border-slate-200 rounded-xl px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#2c3e80]/20 focus:border-[#2c3e80] transition {{ $isAbsent ? 'bg-slate-100 cursor-not-allowed' : 'bg-white' }}"
                                           {{ $isAbsent ? 'disabled' : '' }}
                                           placeholder="0">
                                    <span class="text-xs text-slate-500 font-bold">/ {{ $total_marks }}</span>
                                </div>
                                @error("marks.{$student->id}.marks_obtained")
                                    <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                                @enderror
                            </td>
                            <td class="px-6 py-4 text-center">
                                <input type="checkbox" 
                                       name="marks[{{ $student->id }}][absent]" 
                                       id="absent_{{ $student->id }}"
                                       {{ $isAbsent ? 'checked' : '' }}
                                       class="w-5 h-5 rounded border-slate-300 text-[#2c3e80] focus:ring-[#2c3e80] transition accent-[#2c3e80]"
                                       onchange="toggleMarks({{ $student->id }})">
                            </td>
                            <td class="px-6 py-4">
                                <input type="text" 
                                       name="marks[{{ $student->id }}][remarks]" 
                                       value="{{ $remarksValue }}"
                                       placeholder="Feedback..."
                                       class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-1.5 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80]/20 focus:border-[#2c3e80] transition">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-6 bg-slate-50/70 border-t border-slate-100 text-right">
                <button type="submit" class="btn-accent px-10 py-3 rounded-xl text-sm">
                    Save Marks
                </button>
            </div>
        </form>
    </div>
@else
    <!-- Empty State for Loading -->
    <div class="py-20 text-center bg-white rounded-2xl border border-slate-200/80 shadow-sm mb-8">
        <div class="w-20 h-20 bg-[#eef2fb] rounded-2xl flex items-center justify-center mx-auto mb-4 text-[#2c3e80]">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
        </div>
        <p class="text-slate-500 font-medium italic text-sm">Select a class and exam type above to load students.</p>
    </div>
@endif

<!-- Uploaded Exams History -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden mt-8 mb-8">
    <div class="p-6 border-b border-slate-100 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <h3 class="text-lg font-extrabold text-slate-900">Uploaded Exams History</h3>
        <div class="flex items-center gap-2">
            <span class="text-xs font-bold text-slate-600 uppercase tracking-wider whitespace-nowrap">Filter History by Class:</span>
            <select onchange="window.location.href = '{{ route('teacher.marks') }}?class_id=' + this.value" class="border border-slate-200 rounded-xl focus:ring-[#2c3e80] focus:border-[#2c3e80] text-xs font-bold text-slate-700 bg-white py-1.5 pr-8 pl-3 shadow-sm cursor-pointer">
                <option value="">-- All Classes --</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ $selected_class == $class->id ? 'selected' : '' }}>
                        {{ $class->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
    
    @if(isset($uploaded_exams) && $uploaded_exams->isNotEmpty())
        <div class="divide-y divide-slate-100">
            @foreach($uploaded_exams as $exam)
                <div class="flex flex-col sm:flex-row sm:items-center justify-between p-4 hover:bg-slate-50/80 transition gap-4">
                    <div>
                        <p class="text-sm font-bold text-slate-900">{{ $exam->subject }} - {{ $exam->topic }}</p>
                        <div class="flex items-center flex-wrap gap-3 mt-1.5">
                            @if(isset($exam->class_name))
                                <span class="text-[10px] font-bold text-emerald-800 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-md uppercase tracking-wider">Class: {{ $exam->class_name }}</span>
                            @endif
                            <span class="text-[10px] font-bold text-[#2c3e80] bg-[#eef2fb] border border-[#2c3e80]/15 px-2 py-0.5 rounded-md uppercase tracking-wider">{{ $exam->exam_type }}</span>
                            <span class="text-xs text-slate-500 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002-2z"></path></svg>
                                {{ \Carbon\Carbon::parse($exam->date)->format('M d, Y') }}
                            </span>
                            <span class="text-[10px] text-slate-500 font-bold uppercase tracking-wider border-l border-slate-200 pl-3">Total Marks: {{ $exam->total_marks }}</span>
                        </div>
                    </div>
                    <a href="{{ route('teacher.marks', ['class_id' => $exam->class_id, 'exam_type' => $exam->exam_type, 'subject' => $exam->subject, 'topic' => $exam->topic, 'date' => $exam->date, 'total_marks' => $exam->total_marks]) }}" 
                       class="btn-brand-outline px-5 py-2 rounded-xl text-xs whitespace-nowrap text-center">
                        View / Edit
                    </a>
                </div>
            @endforeach
        </div>
    @else
        <div class="p-12 text-center bg-white">
            <p class="text-slate-500 font-medium italic text-sm">No exams recorded yet.</p>
        </div>
    @endif
</div>

@push('scripts')
<script>
function toggleMarks(studentId) {
    const checkbox = document.getElementById('absent_' + studentId);
    const marksInput = document.querySelector('input[name="marks[' + studentId + '][marks_obtained]"]');
    if (checkbox.checked) {
        marksInput.value = 0;
        marksInput.disabled = true;
        marksInput.classList.add('bg-slate-100', 'cursor-not-allowed');
        marksInput.classList.remove('bg-white');
    } else {
        marksInput.disabled = false;
        marksInput.classList.remove('bg-slate-100', 'cursor-not-allowed');
        marksInput.classList.add('bg-white');
    }
}
</script>
@endpush
@endsection
