@extends('layouts.app')

@push('sidebar-links')
    @include('partials.teacher-sidebar-links')
@endpush

@section('content')
<div class="mb-8">
    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Student Remarks</h1>
    <p class="text-sm text-slate-600 font-medium mt-1">Add constructive feedback and track performance notes for your students.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
    <!-- LEFT COLUMN — Add Remark Form -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6">
            <h3 class="text-lg font-extrabold text-slate-900 mb-5 pb-4 border-b border-slate-100">Add Remark</h3>

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl p-4 mb-4 text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('teacher.remarks.add') }}" method="POST" class="space-y-4">
                @csrf
                
                <!-- Student Dropdown -->
                <div>
                    <label for="student_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Select Student</label>
                    <select name="student_id" id="student_id" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80]/20 focus:border-[#2c3e80] @error('student_id') border-red-500 @enderror">
                        <option value="">-- Select Student --</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                {{ $student->roll_number }} — {{ $student->user->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('student_id')
                        <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remark Textarea -->
                <div>
                    <label for="remark_text" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Remark</label>
                    <textarea name="remark_text" id="remark_text" rows="4" required minlength="10" 
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80]/20 focus:border-[#2c3e80] @error('remark_text') border-red-500 @enderror"
                        placeholder="Enter student performance remark...">{{ old('remark_text') }}</textarea>
                    @error('remark_text')
                        <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Date Picker -->
                <div>
                    <label for="date" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Date</label>
                    <input type="date" id="date" name="date" value="{{ old('date', date('Y-m-d')) }}"
                        class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80]/20 focus:border-[#2c3e80] @error('date') border-red-500 @enderror">
                    @error('date')
                        <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn-accent w-full py-3 rounded-xl text-sm">
                    Add Remark
                </button>
            </form>
        </div>
    </div>

    <!-- RIGHT COLUMN — Recent Remarks List -->
    <div class="lg:col-span-3">
        <h3 class="text-lg font-extrabold text-slate-900 mb-4">My Recent Remarks</h3>
        
        <div class="space-y-4">
            @forelse($recent_remarks as $remark)
                <div class="card-modern p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                        <div>
                            <p class="text-sm font-bold text-slate-900">{{ $remark->student->user->name }}</p>
                            <p class="text-xs text-slate-500 font-medium">Roll No: {{ $remark->student->roll_number }}</p>
                        </div>
                        <div class="sm:text-right">
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">
                                {{ \Carbon\Carbon::parse($remark->date)->format('d Jan Y') }}
                            </p>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <p class="text-sm text-slate-600 leading-relaxed italic">
                            "{{ $remark->remark_text }}"
                        </p>
                    </div>

                    <div class="flex justify-end">
                        <form method="POST"
                            action="{{ route('teacher.remarks.delete', $remark->id) }}"
                            onsubmit="return confirm('Are you sure you want to delete this remark?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="bg-red-600 text-white px-3.5 py-1.5 rounded-xl hover:bg-red-700 text-xs font-bold transition shadow-sm">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-slate-200/80 p-12 text-center shadow-sm">
                    <div class="w-16 h-16 bg-[#eef2fb] rounded-2xl flex items-center justify-center mx-auto mb-4 text-[#2c3e80]">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path></svg>
                    </div>
                    <p class="text-slate-500 font-medium italic text-sm">No remarks added yet.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
