@extends('layouts.app')

@push('sidebar-links')
    @include('partials.teacher-sidebar-links')
@endpush

@section('content')
<div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">My Students — {{ $class ? $class->name : 'All Assigned Classes' }}</h1>
        <p class="text-sm text-slate-600 font-medium mt-1">{{ $students->total() }} students enrolled</p>
    </div>
</div>

<!-- Search Bar & Filters -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 mb-8">
    <form action="{{ route('teacher.students') }}" method="GET" class="flex flex-wrap items-end gap-4">
        <!-- Search Input -->
        <div class="flex-grow min-w-[220px]">
            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Search Students</label>
            <input type="text" name="search" value="{{ $search }}" placeholder="Search by name or roll number"
                class="w-full bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80]/20 focus:border-[#2c3e80] text-sm px-3.5 py-2.5 text-slate-800">
        </div>

        <!-- Class Filter Dropdown -->
        <div class="w-full sm:w-64">
            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Filter by Class</label>
            <select name="class_id" onchange="this.form.submit()" class="w-full bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80]/20 focus:border-[#2c3e80] text-sm px-3.5 py-2.5 text-slate-800">
                <option value="">All Assigned Classes</option>
                @foreach($classes as $c)
                    <option value="{{ $c->id }}" {{ $selected_class_id == $c->id ? 'selected' : '' }}>
                        {{ $c->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-brand px-6 py-2.5 rounded-xl text-sm h-[42px]">
                Search
            </button>
            @if($search || $selected_class_id)
                <a href="{{ route('teacher.students') }}" class="text-sm text-red-600 font-bold hover:underline self-center whitespace-nowrap">Clear Filters</a>
            @endif
        </div>
    </form>
</div>

<!-- Students Table -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-[#2c3e80] text-white">
                <tr>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Roll No</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Name</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Parent Name</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Parent Phone</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider">Attendance %</th>
                    <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($students as $student)
                @php
                    $attendance = $student->attendance_percentage ?? 0;
                    $badgeClass = $attendance >= 75 ? 'bg-emerald-100 text-emerald-800' : ($attendance >= 50 ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800');
                    
                    $studentData = [
                        'name' => $student->user->name,
                        'roll_number' => $student->roll_number,
                        'parent_name' => $student->parent_name ?? 'N/A',
                        'phone' => $student->phone ?? 'N/A',
                        'address' => $student->address ?? 'N/A',
                        'attendance_records' => $student->attendances->take(5)->map(fn($a) => [
                            'date' => \Carbon\Carbon::parse($a->date)->format('d M'),
                            'status' => ucfirst($a->status)
                        ]),
                        'marks' => $student->marks->take(5)->map(fn($m) => [
                            'subject' => $m->subject,
                            'score' => ($m->marks_obtained ?? 0) . '/' . $m->total_marks
                        ]),
                        'remarks' => $student->remarks->take(3)->map(fn($r) => [
                            'date' => \Carbon\Carbon::parse($r->date)->format('d M Y'),
                            'text' => $r->remark_text
                        ])
                    ];
                @endphp
                <tr class="hover:bg-slate-50/80 transition">
                    <td class="px-6 py-4">
                        <span class="text-sm font-bold text-slate-900">{{ $student->roll_number }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-sm font-semibold text-slate-800">{{ $student->user->name }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-sm text-slate-600">{{ $student->parent_name ?? 'N/A' }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-sm text-slate-600">{{ $student->phone ?? 'N/A' }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase {{ $badgeClass }}">
                            {{ $attendance }}%
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <button type="button" 
                                onclick="openModal(this)" 
                                data-student='@json($studentData)'
                                class="btn-brand-outline px-3.5 py-1.5 rounded-xl text-xs">
                            View Details
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-slate-500 italic text-sm">
                        No students found matching your criteria.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">
    {{ $students->links() }}
</div>

<!-- Tailwind Modal -->
<div id="studentModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <!-- Dark Overlay -->
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="closeModal()"></div>
    
    <!-- Modal Card -->
    <div class="relative min-h-screen flex items-start justify-center p-4">
        <div class="relative bg-white rounded-2xl shadow-2xl border border-slate-200 border-t-4 border-t-[#2c3e80] max-w-2xl w-full mx-auto mt-16 p-6 sm:p-8 transform transition-all">
            <!-- Close Button -->
            <button onclick="closeModal()" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 transition rounded-lg p-1" aria-label="Close">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            <!-- Modal Content -->
            <div id="modalContent">
                <div class="mb-6 pb-4 border-b border-slate-100">
                    <h2 id="modalName" class="text-2xl font-extrabold text-slate-900"></h2>
                    <p id="modalRoll" class="text-xs text-[#2c3e80] font-bold uppercase tracking-wider mt-1"></p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 bg-slate-50 p-4 rounded-xl border border-slate-200/70">
                    <div>
                        <h4 class="text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-2">Parent Information</h4>
                        <p class="text-sm font-bold text-slate-700">Name: <span id="modalParent" class="font-medium text-slate-600"></span></p>
                        <p class="text-sm font-bold text-slate-700 mt-1.5">Phone: <span id="modalPhone" class="font-medium text-slate-600"></span></p>
                    </div>
                    <div>
                        <h4 class="text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-2">Address</h4>
                        <p id="modalAddress" class="text-sm text-slate-600 leading-relaxed"></p>
                    </div>
                </div>

                <div class="space-y-6">
                    <!-- Attendance -->
                    <div>
                        <h4 class="text-sm font-extrabold text-slate-900 mb-3 flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#2c3e80]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002-2z"></path></svg>
                            Recent Attendance
                        </h4>
                        <div class="bg-slate-50 rounded-xl overflow-x-auto border border-slate-200/80">
                            <table class="w-full text-left text-xs">
                                <thead>
                                    <tr class="bg-slate-100 text-slate-600">
                                        <th class="px-4 py-2.5 font-bold uppercase">Date</th>
                                        <th class="px-4 py-2.5 font-bold uppercase">Status</th>
                                    </tr>
                                </thead>
                                <tbody id="modalAttendance" class="divide-y divide-slate-200/70"></tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Marks -->
                    <div>
                        <h4 class="text-sm font-extrabold text-slate-900 mb-3 flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                            Recent Academic Marks
                        </h4>
                        <div class="bg-slate-50 rounded-xl overflow-x-auto border border-slate-200/80">
                            <table class="w-full text-left text-xs">
                                <thead>
                                    <tr class="bg-slate-100 text-slate-600">
                                        <th class="px-4 py-2.5 font-bold uppercase">Subject</th>
                                        <th class="px-4 py-2.5 font-bold uppercase">Score</th>
                                    </tr>
                                </thead>
                                <tbody id="modalMarks" class="divide-y divide-slate-200/70"></tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Remarks -->
                    <div>
                        <h4 class="text-sm font-extrabold text-slate-900 mb-3 flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#b45309]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path></svg>
                            Latest Remarks
                        </h4>
                        <div id="modalRemarks" class="space-y-3"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function openModal(btn) {
    const data = JSON.parse(btn.dataset.student);
    
    // Basic Info
    document.getElementById('modalName').textContent = data.name;
    document.getElementById('modalRoll').textContent = 'Roll No: ' + data.roll_number;
    document.getElementById('modalParent').textContent = data.parent_name;
    document.getElementById('modalPhone').textContent = data.phone;
    document.getElementById('modalAddress').textContent = data.address;

    // Attendance
    const attBody = document.getElementById('modalAttendance');
    attBody.replaceChildren();
    if (data.attendance_records.length > 0) {
        data.attendance_records.forEach(rec => {
            const tr = document.createElement('tr');

            const dateTd = document.createElement('td');
            dateTd.className = 'px-4 py-2 text-slate-700';
            dateTd.textContent = rec.date;

            const statusBadge = rec.status === 'Present' ? 'text-emerald-700 font-bold' : 'text-red-600 font-bold';
            const statusTd = document.createElement('td');
            statusTd.className = 'px-4 py-2 ' + statusBadge;
            statusTd.textContent = rec.status;

            tr.appendChild(dateTd);
            tr.appendChild(statusTd);
            attBody.appendChild(tr);
        });
    } else {
        const tr = document.createElement('tr');
        const td = document.createElement('td');
        td.colSpan = 2;
        td.className = 'px-4 py-4 text-center text-slate-500 italic';
        td.textContent = 'No attendance records found.';
        tr.appendChild(td);
        attBody.appendChild(tr);
    }

    // Marks
    const marksBody = document.getElementById('modalMarks');
    marksBody.replaceChildren();
    if (data.marks.length > 0) {
        data.marks.forEach(m => {
            const tr = document.createElement('tr');

            const subjectTd = document.createElement('td');
            subjectTd.className = 'px-4 py-2 text-slate-700';
            subjectTd.textContent = m.subject;

            const scoreTd = document.createElement('td');
            scoreTd.className = 'px-4 py-2 font-bold text-[#2c3e80]';
            scoreTd.textContent = m.score;

            tr.appendChild(subjectTd);
            tr.appendChild(scoreTd);
            marksBody.appendChild(tr);
        });
    } else {
        const tr = document.createElement('tr');
        const td = document.createElement('td');
        td.colSpan = 2;
        td.className = 'px-4 py-4 text-center text-slate-500 italic';
        td.textContent = 'No marks recorded.';
        tr.appendChild(td);
        marksBody.appendChild(tr);
    }

    // Remarks
    const remarksDiv = document.getElementById('modalRemarks');
    remarksDiv.replaceChildren();
    if (data.remarks.length > 0) {
        data.remarks.forEach(r => {
            const card = document.createElement('div');
            card.className = 'bg-slate-50 p-3 rounded-xl border border-slate-200/80';

            const dateP = document.createElement('p');
            dateP.className = 'text-[10px] font-bold text-slate-500 uppercase tracking-tighter mb-1';
            dateP.textContent = r.date;

            const textP = document.createElement('p');
            textP.className = 'text-xs text-slate-700 italic leading-relaxed';
            textP.textContent = '"' + r.text + '"';

            card.appendChild(dateP);
            card.appendChild(textP);
            remarksDiv.appendChild(card);
        });
    } else {
        const emptyP = document.createElement('p');
        emptyP.className = 'text-xs text-slate-500 italic';
        emptyP.textContent = 'No remarks provided yet.';
        remarksDiv.appendChild(emptyP);
    }

    document.getElementById('studentModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('studentModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

// Close on escape
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeModal();
});
</script>
@endpush
@endsection
