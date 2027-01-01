@extends('layouts.app')

@push('sidebar-links')
    @include('partials.teacher-sidebar-links')
@endpush

@section('content')
<div class="mb-8">
    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Assignments Management</h1>
    <p class="text-sm text-slate-600 font-medium mt-1">Create new assignments for your students and track their submissions.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
    <!-- LEFT COLUMN — Create Assignment Form -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 sticky top-6">
            <h3 class="text-lg font-extrabold text-slate-900 mb-5 pb-4 border-b border-slate-100">Create New Assignment</h3>

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl p-4 mb-4 text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('teacher.assignments.create') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                
                <!-- Select Class -->
                <div>
                    <label for="class_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Select Class*</label>
                    <select name="class_id" id="class_id" required 
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80]/20 focus:border-[#2c3e80] @error('class_id') border-red-500 @enderror">
                        <option value="">-- Choose Class --</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ old('class_id') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                        @endforeach
                    </select>
                    @error('class_id')
                        <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Title -->
                <div>
                    <label for="title" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Title*</label>
                    <input type="text" name="title" id="title" required 
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80]/20 focus:border-[#2c3e80] @error('title') border-red-500 @enderror"
                        placeholder="e.g. Mathematics Chapter 5 Quiz" value="{{ old('title') }}">
                    @error('title')
                        <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Description</label>
                    <textarea name="description" id="description" rows="3" 
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80]/20 focus:border-[#2c3e80] @error('description') border-red-500 @enderror"
                        placeholder="Provide details about the assignment...">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Due Date -->
                <div>
                    <label for="due_date" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Due Date*</label>
                    <input type="date" id="due_date" name="due_date" required value="{{ old('due_date', date('Y-m-d', strtotime('+7 days'))) }}"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80]/20 focus:border-[#2c3e80] @error('due_date') border-red-500 @enderror">
                    @error('due_date')
                        <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Attach File -->
                <div>
                    <label for="file" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Attach File (optional)</label>
                    <div class="relative">
                        <input type="file" id="file" name="file" accept=".pdf,.doc,.docx"
                            class="w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#eef2fb] file:text-[#2c3e80] hover:file:bg-[#dfe6f7] cursor-pointer border border-slate-200 bg-slate-50 rounded-xl @error('file') border-red-500 @enderror">
                    </div>
                    <p class="text-[11px] text-slate-500 mt-1">Accepted formats: PDF, DOC, DOCX (Max 5MB)</p>
                    @error('file')
                        <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn-accent w-full py-3 rounded-xl text-sm">
                    Create Assignment
                </button>
            </form>
        </div>
    </div>

    <!-- RIGHT COLUMN — Existing Assignments List -->
    <div class="lg:col-span-3">
        <h3 class="text-lg font-extrabold text-slate-900 mb-4">My Assignments</h3>
        
        <div class="space-y-4">
            @forelse($assignments as $assignment)
                @php
                    $isOverdue = $assignment->due_date && \Carbon\Carbon::parse($assignment->due_date)->isPast();
                @endphp
                <div class="card-modern p-6">
                    <div class="flex justify-between items-start gap-4 mb-4">
                        <div class="flex-1 min-w-0">
                            <h4 class="text-lg font-bold text-slate-900 leading-tight mb-1.5 break-words overflow-hidden">{{ $assignment->title }}</h4>
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1.5">
                                <span class="bg-slate-100 text-slate-700 text-[10px] px-2.5 py-0.5 rounded-md font-bold uppercase tracking-wider">
                                    {{ $assignment->academicClass->name ?? 'N/A' }}
                                </span>
                                <span class="text-xs {{ $isOverdue ? 'text-red-600 font-bold' : 'text-slate-500 font-medium' }}">
                                    Due: {{ \Carbon\Carbon::parse($assignment->due_date)->format('d M, Y') }}
                                </span>
                                <span class="text-xs text-slate-300">|</span>
                                <span class="text-xs text-slate-500">
                                    Assigned by: <span class="font-bold text-[#2c3e80]">{{ $assignment->creator->name ?? 'Admin' }}</span>
                                </span>
                                @if($isOverdue)
                                    <span class="bg-red-100 text-red-700 text-[10px] px-2.5 py-0.5 rounded-full font-bold uppercase tracking-wider">Overdue</span>
                                @endif
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="bg-[#eef2fb] text-[#2c3e80] text-xs px-3 py-1.5 rounded-xl font-bold border border-[#2c3e80]/15">
                                {{ $assignment->submissions_count ?? 0 }} submissions
                            </span>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <p class="text-sm text-slate-600 leading-relaxed">
                            {{ Str::limit($assignment->description, 80) }}
                        </p>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between pt-4 border-t border-slate-100">
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-3 w-full sm:w-auto">
                            @if($assignment->file_path)
                                <a href="{{ $assignment->file_url }}" target="_blank" class="flex items-center justify-center gap-2 text-[#2c3e80] hover:text-[#1e2d5e] text-xs font-bold transition px-4 py-2 bg-[#eef2fb] rounded-xl hover:bg-[#dfe6f7] w-full sm:w-auto">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                    Download File
                                </a>
                            @endif
                            <a href="{{ route('teacher.submissions', $assignment->id) }}" class="btn-brand px-4 py-2 rounded-xl text-xs flex items-center justify-center gap-2 w-full sm:w-auto">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                View Submissions
                            </a>
                        </div>
                        
                        <form method="POST"
                              action="{{ route('teacher.assignments.delete', $assignment->id) }}"
                              onsubmit="return confirm('Delete this assignment?')"
                              class="w-full sm:w-auto">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="bg-red-600 text-white px-4 py-2 rounded-xl hover:bg-red-700 text-xs font-bold transition shadow-sm w-full">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-slate-200/80 p-12 text-center shadow-sm">
                    <div class="w-16 h-16 bg-[#eef2fb] rounded-2xl flex items-center justify-center mx-auto mb-4 text-[#2c3e80]">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    </div>
                    <p class="text-slate-500 font-medium italic text-sm">No assignments created yet.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
