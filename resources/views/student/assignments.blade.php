@extends('layouts.app')

@push('sidebar-links')
    @include('partials.student-sidebar-links')
@endpush

@section('content')
<div class="mb-8">
    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">My Assignments</h1>
    <p class="text-sm text-slate-600 font-medium mt-1">Track and submit your class assignments.</p>
</div>

<!-- Tabs -->
<div class="flex gap-2 mb-8 bg-white p-2 rounded-2xl border border-slate-200/80 shadow-sm inline-flex">
    @php
        $currentTab = request('tab', 'pending');
    @endphp
    <a href="?tab=pending" 
       class="px-6 py-2 text-sm font-bold rounded-xl transition {{ $currentTab == 'pending' ? 'bg-[#2c3e80] text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-50' }}">
        Pending
    </a>
    <a href="?tab=submitted" 
       class="px-6 py-2 text-sm font-bold rounded-xl transition {{ $currentTab == 'submitted' ? 'bg-[#2c3e80] text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-50' }}">
        Submitted
    </a>
</div>

<!-- Content Area -->
<div class="mt-4">
    @if($currentTab == 'pending')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($pending as $assignment)
                @php
                    $isOverdue = $assignment->due_date !== null && now('Asia/Kolkata')->gt(\Carbon\Carbon::parse($assignment->due_date, 'Asia/Kolkata')->endOfDay());
                    $isSubmitted = $assignment->submissions_count > 0;
                @endphp
                <div class="card-modern p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex flex-col gap-2 sm:flex-row sm:gap-4 sm:items-start mb-2 w-full">
                            <h3 class="flex-1 min-w-0 text-lg font-extrabold text-slate-900 break-words overflow-hidden">{{ $assignment->title }}</h3>
                            @if($isOverdue && !$isSubmitted)
                                <span class="flex-shrink-0 bg-red-100 text-red-700 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider whitespace-nowrap">Overdue</span>
                            @elseif($isSubmitted)
                                <span class="flex-shrink-0 bg-emerald-100 text-emerald-800 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider whitespace-nowrap">Submitted</span>
                            @endif
                        </div>
                        <p class="text-xs text-slate-500 mb-4">Assigned by: <span class="font-bold text-[#2c3e80]">{{ $assignment->teacher->name }}</span></p>
                        
                        <p class="text-sm text-slate-600 mb-6 leading-relaxed">
                            {{ Str::limit($assignment->description, 100) }}
                        </p>

                        <div class="flex items-center gap-2 mb-6">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002-2z"></path></svg>
                            <span class="text-xs font-semibold {{ $isOverdue && !$isSubmitted ? 'text-red-600' : 'text-slate-600' }}">
                                Due: {{ \Carbon\Carbon::parse($assignment->due_date)->format('M d, Y') }}
                            </span>
                        </div>
                    </div>

                    <div class="space-y-4">
                        @if($assignment->file_path)
                            <a href="{{ $assignment->file_url }}" download class="btn-brand-outline inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                Download Resources
                            </a>
                        @endif

                        @if(!$isSubmitted)
                            @if(!$isOverdue)
                                <form action="{{ route('student.assignments.upload') }}" method="POST" enctype="multipart/form-data" class="pt-4 border-t border-slate-100">
                                    @csrf
                                    <input type="hidden" name="assignment_id" value="{{ $assignment->id }}">
                                    <div class="mb-3">
                                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1.5">Upload Submission (.pdf, .doc)</label>
                                        <input type="file" name="file" accept=".pdf,.doc,.docx" required 
                                            class="block w-full text-xs text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#eef2fb] file:text-[#2c3e80] hover:file:bg-[#dfe6f7] border border-slate-200 bg-slate-50 rounded-xl">
                                    </div>
                                    <button type="submit" class="btn-accent w-full px-4 py-2.5 rounded-xl text-sm">
                                        Submit Assignment
                                    </button>
                                </form>
                            @else
                                <div class="pt-4 border-t border-slate-100 text-center">
                                    <p class="text-sm text-red-600 font-bold italic">Deadline Passed - Submission Closed</p>
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full py-20 text-center bg-white rounded-2xl border border-slate-200/80 shadow-sm">
                    <p class="text-slate-500 font-medium italic text-sm">No pending assignments.</p>
                </div>
            @endforelse
        </div>
    @else
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
            @if($submitted->isEmpty())
                <div class="p-20 text-center">
                    <p class="text-slate-500 font-medium italic text-sm">No submitted assignments yet.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-[#2c3e80] text-white">
                            <tr>
                                <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Assignment Title</th>
                                <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Submitted On</th>
                                <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-center">Grade</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($submitted as $submission)
                            @php
                                $statusBadge = match($submission->status) {
                                    'submitted' => 'bg-[#eef2fb] text-[#2c3e80]',
                                    'late' => 'bg-amber-100 text-amber-800',
                                    'graded' => 'bg-purple-100 text-purple-800',
                                    default => 'bg-slate-100 text-slate-700'
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-6 py-4">
                                    <span class="text-sm font-bold text-slate-900 break-words overflow-hidden">{{ $submission->assignment->title }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm text-slate-600">{{ \Carbon\Carbon::parse($submission->submitted_at)->format('M d, Y') }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $statusBadge }}">
                                        {{ $submission->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center text-sm font-bold text-[#2c3e80]">
                                    {{ $submission->grade ?? '-' }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    @endif
</div>
@endsection
