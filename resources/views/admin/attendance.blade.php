@extends('layouts.app')

@push('sidebar-links')
    @include('partials.admin-sidebar-links')
@endpush

@section('content')
<style>
@media (max-width: 768px) {
    .new-session-row {
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 10px !important;
    }
    .new-session-row input[type="text"],
    .new-session-row input[type="time"],
    .new-session-row button[type="submit"] {
        width: 100% !important;
        max-width: 100% !important;
    }
    .new-session-row .time-separator {
        display: none !important;
    }

    .session-slot-row {
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 10px !important;
        padding: 12px !important;
    }
    .session-slot-row .slot-actions {
        flex-direction: row !important;
        width: 100% !important;
        gap: 8px !important;
    }
    .session-slot-row .slot-actions a,
    .session-slot-row .slot-actions button {
        flex: 1 !important;
        text-align: center !important;
    }

    .roster-header {
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 8px !important;
        padding: 12px !important;
    }

    .attendance-submit-bar {
        text-align: left !important;
    }
    .attendance-submit-bar button {
        width: 100% !important;
    }

    .scheduled-slots-wrap a {
        min-width: 0 !important;
        flex: 1 1 calc(50% - 6px) !important;
    }
}
</style>
<div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Manage Attendance</h1>
        <p class="text-sm text-slate-500 mt-1">View and directly record attendance records for any class, date, and period.</p>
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

<!-- Shared Class Filter & Options -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-5 sm:p-6 mb-8">
    <form action="{{ route('admin.attendance') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 items-end">
        <div>
            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Select Class</label>
            <select name="class_id" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80]">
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

        <div>
            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Date</label>
            <input type="date" name="date" value="{{ $selected_date }}" required max="{{ date('Y-m-d') }}" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80]">
        </div>

        <button type="submit" class="btn-brand px-6 py-2.5 text-sm h-[42px]">
            Load Records
        </button>
    </form>
</div>

@if($selected_class_id)
    <!-- Daily History Section -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden mb-8">
        <div class="p-6 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
            <h3 class="text-lg font-extrabold text-slate-900">Attendance History for {{ \Carbon\Carbon::parse($selected_date)->format('M d, Y') }}</h3>
        </div>

        <div class="p-6">
            @if(isset($available_slots) && $available_slots->isEmpty() && (!isset($scheduled_slots) || $scheduled_slots->isEmpty()))
                <p class="text-slate-500 italic mb-4">No attendance records or scheduled classes found for this date.</p>
            @endif

            @if(isset($scheduled_slots) && $scheduled_slots->isNotEmpty())
                <div class="mb-8">
                    <h4 class="text-xs font-bold text-[#2c3e80] uppercase tracking-wider mb-3 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002-2z"></path></svg>
                        Scheduled Timetable Sessions
                    </h4>
                    <div class="flex flex-wrap gap-3 scheduled-slots-wrap">
                        @foreach($scheduled_slots as $schedule)
                            @php
                                $slotName = $schedule->subject . ' ' . \Carbon\Carbon::parse($schedule->time_start)->format('H:i') . '-' . \Carbon\Carbon::parse($schedule->time_end)->format('H:i');
                                $isMarked = isset($available_slots) && $available_slots->contains('period_slot', $slotName);
                            @endphp
                            <a href="{{ route('admin.attendance', ['class_id' => $selected_class_id, 'date' => $selected_date, 'period_slot' => $slotName]) }}"
                               class="inline-flex flex-col gap-1 px-4 py-3 rounded-xl border {{ $period_slot === $slotName ? 'bg-[#2c3e80] text-white border-[#2c3e80] shadow-md' : ($isMarked ? 'bg-emerald-50 text-emerald-800 border-emerald-200 hover:bg-emerald-100' : 'bg-white text-slate-700 border-slate-200 hover:border-[#2c3e80] hover:shadow-sm') }} transition-all min-w-[140px]">
                                <span class="text-sm font-bold">{{ $schedule->subject }}</span>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs opacity-80">{{ \Carbon\Carbon::parse($schedule->time_start)->format('h:i A') }} - {{ \Carbon\Carbon::parse($schedule->time_end)->format('h:i A') }}</span>
                                    @if($isMarked)
                                        <svg class="w-4 h-4 {{ $period_slot === $slotName ? 'text-white' : 'text-emerald-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    @endif
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if(isset($available_slots) && $available_slots->isNotEmpty())
                <div>
                    <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">All Recorded Sessions</h4>
                    <div class="flex flex-col gap-3 mb-6">
                        @foreach($available_slots as $slot)
                            <div class="flex items-center justify-between p-4 bg-slate-50 rounded-xl border border-slate-200 hover:border-[#2c3e80] transition session-slot-row {{ $period_slot == $slot->period_slot ? 'ring-2 ring-[#2c3e80]' : '' }}">
                                <div>
                                    <p class="text-sm font-bold text-slate-900">Slot / Subject: <span class="text-[#2c3e80]">{{ $slot->period_slot }}</span></p>
                                    <div class="flex flex-wrap items-center gap-3 mt-1">
                                        <p class="text-xs text-slate-500">Marked at: {{ \Carbon\Carbon::parse($slot->created_at)->format('h:i A') }}</p>
                                        <p class="text-xs font-bold text-slate-600 bg-slate-200/80 px-2 py-0.5 rounded-md">Marked by: {{ $slot->markedBy->name ?? 'Unknown' }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 slot-actions">
                                    <a href="{{ route('admin.attendance', ['class_id' => $selected_class_id, 'date' => $selected_date, 'period_slot' => $slot->period_slot]) }}"
                                       class="px-4 py-2 bg-white border border-slate-300 rounded-xl text-sm font-bold text-slate-700 hover:bg-slate-100 transition shadow-sm">
                                        View / Edit
                                    </a>
                                    <form action="{{ route('admin.attendance.delete') }}" method="POST" onsubmit="return confirm('Are you sure you want to delete all attendance records for this session?')">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="class_id" value="{{ $selected_class_id }}">
                                        <input type="hidden" name="date" value="{{ $selected_date }}">
                                        <input type="hidden" name="period_slot" value="{{ $slot->period_slot }}">
                                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-xl text-sm font-bold hover:bg-red-700 transition shadow-sm">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <hr class="my-6 border-slate-200">

            <form action="{{ route('admin.attendance') }}" method="GET" class="flex gap-4 items-end" onsubmit="document.getElementById('period_slot_hidden').value = document.getElementById('subject_name').value + ' ' + document.getElementById('start_time').value + '-' + document.getElementById('end_time').value;">
                <input type="hidden" name="class_id" value="{{ $selected_class_id }}">
                <input type="hidden" name="date" value="{{ $selected_date }}">
                <input type="hidden" name="period_slot" id="period_slot_hidden">
                <div class="w-full max-w-3xl">
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Create New Session</label>
                    <div class="flex items-center gap-3 new-session-row">
                        <input type="text" id="subject_name" required placeholder="Subject Name (e.g. Physics)" class="flex-grow bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2 text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] h-[42px]">
                        <input type="time" id="start_time" required title="Start Time" class="w-32 bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] h-[42px]">
                        <span class="text-slate-400 font-bold time-separator">-</span>
                        <input type="time" id="end_time" required title="End Time" class="w-32 bg-slate-50 border border-slate-300 rounded-xl px-3 py-2 text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] h-[42px]">
                        <button type="submit" class="btn-accent px-6 py-2.5 text-sm h-[42px] whitespace-nowrap">
                            Create
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if($period_slot)
        @if($students->isEmpty())
            <div class="py-20 text-center bg-white rounded-2xl border border-slate-200/80 shadow-sm">
                <p class="text-slate-400 font-medium italic">No students found in this class.</p>
            </div>
        @else
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden" id="roster">
                <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50 roster-header">
                    <div>
                        <h3 class="text-lg font-extrabold text-slate-900">Student Attendance Roster</h3>
                        <p class="text-xs text-slate-500 mt-1 uppercase tracking-wider">
                            Date: <span class="font-bold text-slate-800">{{ \Carbon\Carbon::parse($selected_date)->format('M d, Y') }}</span> |
                            Slot: <span class="font-bold text-slate-800">{{ $period_slot }}</span>
                        </p>
                    </div>
                    @if($already_marked)
                        <span class="bg-[#eef2fb] text-[#2c3e80] px-3 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">
                            Editing Existing Records
                        </span>
                    @else
                        <span class="bg-emerald-100 text-emerald-800 px-3 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider">
                            New Attendance Entry
                        </span>
                    @endif
                </div>

                <form action="{{ route('admin.attendance.mark') }}" method="POST">
                    @csrf
                    <input type="hidden" name="class_id" value="{{ $selected_class_id }}">
                    <input type="hidden" name="date" value="{{ $selected_date }}">
                    <input type="hidden" name="period_slot" value="{{ $period_slot }}">

                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-[#2c3e80] text-white">
                                <tr>
                                    <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider">Roll No</th>
                                    <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider">Name</th>
                                    <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider">Attendance Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($students as $student)
                                    @php
                                        $currentStatus = null;
                                        if ($already_marked && isset($existing_attendance[$student->id])) {
                                            $currentStatus = $existing_attendance[$student->id]->status;
                                        }
                                    @endphp
                                    <tr class="hover:bg-slate-50 transition">
                                        <td class="px-6 py-4 font-bold text-[#2c3e80] text-sm">{{ $student->roll_number }}</td>
                                        <td class="px-6 py-4 text-sm font-semibold text-slate-900">{{ $student->user->name }}</td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-6">
                                                <label class="flex items-center gap-2 cursor-pointer group">
                                                    <input type="radio" name="attendance[{{ $student->id }}][status]" value="present"
                                                        {{ $currentStatus == 'present' ? 'checked' : '' }}
                                                        class="w-4 h-4 text-emerald-600 focus:ring-emerald-500 border-slate-300" required>
                                                    <span class="text-sm font-bold text-slate-700 group-hover:text-emerald-700 transition">Present</span>
                                                </label>

                                                <label class="flex items-center gap-2 cursor-pointer group">
                                                    <input type="radio" name="attendance[{{ $student->id }}][status]" value="absent"
                                                        {{ $currentStatus == 'absent' ? 'checked' : '' }}
                                                        class="w-4 h-4 text-red-600 focus:ring-red-500 border-slate-300" required>
                                                    <span class="text-sm font-bold text-slate-700 group-hover:text-red-700 transition">Absent</span>
                                                </label>

                                                <label class="flex items-center gap-2 cursor-pointer group">
                                                    <input type="radio" name="attendance[{{ $student->id }}][status]" value="late"
                                                        {{ $currentStatus == 'late' ? 'checked' : '' }}
                                                        class="w-4 h-4 text-amber-600 focus:ring-amber-500 border-slate-300" required>
                                                    <span class="text-sm font-bold text-slate-700 group-hover:text-amber-700 transition">Late</span>
                                                </label>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="p-6 bg-slate-50 border-t border-slate-100 text-right attendance-submit-bar">
                        <button type="submit" class="btn-accent px-8 py-3 text-sm">
                            {{ $already_marked ? 'Update Attendance Records' : 'Save Attendance Records' }}
                        </button>
                    </div>
                </form>
            </div>

            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    const roster = document.getElementById("roster");
                    if (roster) {
                        roster.scrollIntoView({ behavior: "smooth", block: "start" });
                    }
                });
            </script>
        @endif
    @endif
@else
    <div class="py-20 text-center bg-white rounded-2xl border border-slate-200/80 shadow-sm">
        <p class="text-slate-400 font-medium italic">Please select a class to record or view attendance.</p>
    </div>
@endif

@endsection
