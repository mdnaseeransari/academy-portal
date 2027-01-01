@extends('layouts.app')

@push('sidebar-links')
    @include('partials.admin-sidebar-links')
@endpush

@section('content')
<div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Manage Assignments</h1>
        <p class="text-sm text-slate-500 mt-1">Upload and manage assignments for the selected class.</p>
    </div>
</div>

@if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 border-l-4 border-l-emerald-600 text-emerald-800 px-4 py-3 rounded-xl relative mb-6 font-semibold text-sm">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="bg-red-50 border border-red-200 border-l-4 border-l-red-600 text-red-800 px-4 py-3 rounded-xl relative mb-6">
        <ul class="list-disc pl-5 text-sm">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- Shared Class Filter -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-5 sm:p-6 mb-8">
    <form action="{{ route('admin.assignments') }}" method="GET" class="flex flex-col sm:flex-row items-end gap-4">
        <div class="flex-grow w-full sm:w-auto">
            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Select Class</label>
            <select name="class_id" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition" onchange="this.form.submit()">
                @if($classes->isEmpty())
                    <option value="">No classes available</option>
                @endif
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ $selected_class_id == $class->id ? 'selected' : '' }}>
                        {{ $class->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn-brand px-6 py-2.5 text-sm w-full sm:w-auto">
            Load
        </button>
    </form>
</div>

@if($selected_class_id)
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8">
        <!-- Upload Form -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 border-t-4 border-t-[#d97706] overflow-hidden">
                <div class="p-6 border-b border-slate-100 bg-slate-50">
                    <h3 class="text-lg font-extrabold text-slate-900">Upload New Assignment</h3>
                </div>
                <form action="{{ route('admin.assignments.create') }}" method="POST" enctype="multipart/form-data" class="p-6">
                    @csrf
                    <input type="hidden" name="class_id" value="{{ $selected_class_id }}">

                    <div class="mb-4">
                        <label class="block text-sm font-bold text-slate-800 mb-1.5">Title</label>
                        <input type="text" name="title" required class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80]" placeholder="Assignment Title">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-bold text-slate-800 mb-1.5">Description (Optional)</label>
                        <textarea name="description" rows="3" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80]" placeholder="Instructions..."></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-bold text-slate-800 mb-1.5">Due Date</label>
                        <input type="date" name="due_date" required min="{{ date('Y-m-d') }}" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80]">
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-bold text-slate-800 mb-1.5">Attachment (Optional)</label>
                        <input type="file" name="file" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-700 focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] file:mr-4 file:py-1.5 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#eef2fb] file:text-[#2c3e80] hover:file:bg-blue-100">
                        <p class="text-xs text-slate-500 mt-1.5">PDF, DOC, DOCX, JPG, PNG up to 5MB</p>
                    </div>

                    <button type="submit" class="btn-accent w-full py-2.5 text-sm">
                        Upload Assignment
                    </button>
                </form>
            </div>
        </div>

        <!-- Assignments List -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 h-full overflow-hidden">
                <div class="p-6 border-b border-slate-100 bg-slate-50 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-extrabold text-slate-900">Current Assignments</h3>
                        <p class="text-xs text-slate-500 mt-1 uppercase tracking-wider font-semibold">Total: {{ $assignments->count() }}</p>
                    </div>
                </div>

                <div class="p-6 space-y-5">
                    @forelse($assignments as $assignment)
                        <div class="card-modern p-6 flex flex-col w-full overflow-hidden">
                            <div class="flex flex-col gap-2 md:flex-row md:justify-between md:items-start mb-2 w-full">
                                <h4 class="text-xl font-extrabold text-slate-900 tracking-tight leading-tight break-words w-full">{{ $assignment->title }}</h4>
                                <span class="flex-shrink-0 bg-[#eef2fb] border border-[#2c3e80]/15 text-[#2c3e80] text-xs font-bold px-3 py-1.5 rounded-full whitespace-nowrap self-start">
                                    {{ $assignment->submissions_count }} submissions
                                </span>
                            </div>

                            <div class="flex items-center flex-wrap gap-2 text-xs text-slate-500 font-semibold mb-4">
                                <span class="bg-slate-100 text-slate-700 px-2.5 py-0.5 rounded-md text-xs uppercase font-bold tracking-wider">
                                    {{ $assignment->academicClass->name ?? 'Class' }}
                                </span>
                                <span>Due: {{ \Carbon\Carbon::parse($assignment->due_date)->format('d M, Y') }}</span>
                                <span class="mx-1">|</span>
                                <span>Assigned by: <strong class="text-[#2c3e80] font-bold">{{ $assignment->creator->name ?? 'Admin User' }}</strong></span>
                            </div>

                            @if($assignment->description)
                                <p class="text-sm text-slate-600 mt-1 mb-5 leading-relaxed">{{ $assignment->description }}</p>
                            @else
                                <div class="mt-1 mb-5"></div>
                            @endif

                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between border-t border-slate-100 pt-4 mt-auto">
                                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-3 w-full sm:w-auto">
                                    <a href="{{ route('admin.assignments.submissions', $assignment->id) }}" class="btn-brand px-5 py-2.5 text-xs w-full sm:w-auto">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        View Submissions
                                    </a>

                                    @if($assignment->file_path)
                                        <a href="{{ $assignment->file_path }}" target="_blank" class="text-xs font-bold text-[#2c3e80] hover:bg-[#eef2fb] border border-[#2c3e80]/20 flex items-center justify-center gap-1 px-5 py-2.5 bg-slate-50 rounded-xl transition w-full sm:w-auto">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                            Attachment
                                        </a>
                                    @endif
                                </div>

                                <form action="{{ route('admin.assignments.delete', $assignment->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this assignment and all its submissions?');" class="w-full sm:w-auto">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 text-white px-5 py-2.5 rounded-xl hover:bg-red-700 transition text-xs font-bold shadow-sm w-full">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-10">
                            <p class="text-slate-400 italic font-medium">No assignments found for this class.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@else
    <div class="py-20 text-center bg-white rounded-2xl border border-slate-200/80 shadow-sm">
        <p class="text-slate-400 font-medium italic">Please select a class to view or upload assignments.</p>
    </div>
@endif

@endsection
