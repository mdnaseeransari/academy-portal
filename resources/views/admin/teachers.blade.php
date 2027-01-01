@extends('layouts.app')

@push('sidebar-links')
    @include('partials.admin-sidebar-links')
@endpush

@section('content')
<div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">All Teachers</h1>
        <p class="text-sm text-slate-500 font-medium mt-1">Manage faculty members and class assignments.</p>
    </div>
    <button type="button" onclick="openAddModal()" class="btn-accent text-sm w-full md:w-auto">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Add New Teacher
    </button>
</div>

<!-- Success Alert -->
@if(session('success'))
<div class="mb-6 bg-emerald-50 border border-emerald-200 border-l-4 border-l-emerald-600 text-emerald-800 px-4 py-3 rounded-xl flex items-center gap-3 text-sm font-semibold animate-fade-in">
    <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
    {{ session('success') }}
</div>
@endif

<!-- Search Bar -->
<div class="bg-white p-5 sm:p-6 rounded-2xl shadow-sm border border-slate-200/80 mb-8">
    <form method="GET" action="{{ route('admin.teachers') }}" class="flex flex-col sm:flex-row gap-4">
        <div class="flex-grow">
            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Search Faculty</label>
            <input type="text" name="search" value="{{ $search }}" placeholder="Search by name, email or subject" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition">
        </div>
        <div class="flex items-end gap-3">
            <button type="submit" class="btn-brand px-8 py-2.5 text-sm w-full sm:w-auto">
                Search
            </button>
            @if($search)
                <a href="{{ route('admin.teachers') }}" class="px-4 py-2.5 text-sm font-bold text-slate-600 hover:text-red-600 transition">
                    Clear
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Teachers Table -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-[#2c3e80] text-white">
                <tr>
                    <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider">#</th>
                    <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider">Name</th>
                    <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider">Subject</th>
                    <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider">Phone</th>
                    <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider">Qualification</th>
                    <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider">Class Assigned</th>
                    <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-center">Status</th>
                    <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($teachers as $index => $teacher)
                <tr class="hover:bg-slate-50 transition"
                    data-id="{{ $teacher->id }}"
                    data-name="{{ $teacher->user->name }}"
                    data-email="{{ $teacher->user->email }}"
                    data-subject="{{ $teacher->subject }}"
                    data-phone="{{ $teacher->phone }}"
                    data-qualification="{{ $teacher->qualification }}"
                    data-classes="{{ $teacher->classes->pluck('id')->implode(',') }}">
                    <td class="px-6 py-4 text-sm font-bold text-slate-400">{{ $teachers->firstItem() + $index }}</td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-bold text-slate-900">{{ $teacher->user->name }}</div>
                        <div class="text-xs text-slate-500">{{ $teacher->user->email }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm font-bold text-[#2c3e80]">{{ $teacher->subject }}</td>
                    <td class="px-6 py-4 text-sm font-medium text-slate-700">{{ $teacher->phone }}</td>
                    <td class="px-6 py-4 text-sm font-medium text-slate-700">{{ $teacher->qualification ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-sm font-semibold text-slate-700">
                        {{ $teacher->classes->isNotEmpty() ? $teacher->classes->pluck('name')->implode(', ') : 'None' }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($teacher->user->is_active)
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">Active</span>
                        @else
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800">Inactive</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <button type="button" onclick="openViewModal(this.closest('tr'))" class="bg-slate-100 text-slate-700 px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-slate-200 transition">View</button>
                            <button type="button" onclick="openEditModal(this.closest('tr'))" class="bg-[#2c3e80] text-white px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-[#1e2d5e] transition shadow-sm">Edit</button>
                            <form method="POST" action="{{ route('admin.teachers.delete', $teacher->id) }}" onsubmit="return confirm('Delete this teacher?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-red-700 transition shadow-sm">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-12 text-center text-slate-400 italic text-sm">No teachers found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($teachers->hasPages())
    <div class="px-6 py-4 bg-slate-50 border-t border-slate-100">
        {{ $teachers->links() }}
    </div>
    @endif
</div>

<!-- Add Teacher Modal -->
<div id="addTeacherModal" class="fixed inset-0 z-[60] hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-slate-900/60 backdrop-blur-sm" onclick="closeModal('addTeacherModal')"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-2xl shadow-2xl border border-slate-200 border-t-4 border-t-[#d97706] sm:my-8 sm:align-middle max-w-2xl w-full mx-4 animate-scale-in">
            <div class="bg-white p-6 sm:p-8">
                <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
                    <h3 class="text-xl font-extrabold text-slate-900">Add New Teacher</h3>
                    <button type="button" onclick="closeModal('addTeacherModal')" class="text-slate-400 hover:text-slate-700 transition p-1 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form action="{{ route('admin.teachers.add') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="sm:col-span-1">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">First Name*</label>
                            <input type="text" name="first_name" required class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition" placeholder="First Name">
                        </div>
                        <div class="sm:col-span-1">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Last Name*</label>
                            <input type="text" name="last_name" required class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition" placeholder="Last Name">
                        </div>
                        <div class="sm:col-span-1">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Username*</label>
                            <div class="flex rounded-xl shadow-sm">
                                <input type="text" name="email_username" required class="flex-1 min-w-0 block w-full bg-slate-50 border border-slate-300 rounded-none rounded-l-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition" placeholder="e.g. jdoe">
                                <span class="inline-flex items-center px-3 rounded-r-xl border border-l-0 border-slate-300 bg-slate-100 text-slate-600 text-xs font-bold">
                                    @gmail.com
                                </span>
                            </div>
                        </div>
                        <div class="sm:col-span-1">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Phone Number*</label>
                            <input type="tel" name="phone" required minlength="10" maxlength="10" pattern="[0-9]{10}" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition" placeholder="Phone (10 digits)">
                        </div>
                        <div class="sm:col-span-1">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Password*</label>
                            <input type="password" name="password" required class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition" placeholder="••••••••">
                        </div>
                        <div class="sm:col-span-1">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Confirm Password*</label>
                            <input type="password" name="password_confirmation" required class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition" placeholder="••••••••">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Subject*</label>
                            <input type="text" name="subject" required class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition" placeholder="Primary Subject">
                        </div>
                    </div>
                    <div class="mt-7">
                        <button type="submit" class="btn-accent w-full py-3 text-sm">
                            Create Teacher Account
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Teacher Modal -->
<div id="editTeacherModal" class="fixed inset-0 z-[60] hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-slate-900/60 backdrop-blur-sm" onclick="closeModal('editTeacherModal')"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-2xl shadow-2xl border border-slate-200 border-t-4 border-t-[#2c3e80] sm:my-8 sm:align-middle max-w-2xl w-full mx-4 animate-scale-in">
            <div class="bg-white p-6 sm:p-8">
                <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
                    <h3 class="text-xl font-extrabold text-slate-900">Edit Teacher Details</h3>
                    <button type="button" onclick="closeModal('editTeacherModal')" class="text-slate-400 hover:text-slate-700 transition p-1 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form id="editForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="sm:col-span-1">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Full Name*</label>
                            <input type="text" name="name" id="edit_name" required class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition">
                        </div>
                        <div class="sm:col-span-1">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Email Address*</label>
                            <input type="email" name="email" id="edit_email" required class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition">
                        </div>
                        <div class="sm:col-span-1">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Subject*</label>
                            <input type="text" name="subject" id="edit_subject" required class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition">
                        </div>
                        <div class="sm:col-span-1">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Phone Number*</label>
                            <input type="tel" name="phone" id="edit_phone" required minlength="10" maxlength="10" pattern="[0-9]{10}" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition">
                            @error('phone') <p class="text-red-600 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>
                        <div class="sm:col-span-1">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Qualification</label>
                            <input type="text" name="qualification" id="edit_qualification" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Assign Classes</label>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                @foreach($classes as $class)
                                <label class="flex items-center gap-2 bg-slate-50 px-3 py-2 rounded-xl border border-slate-200 hover:border-[#2c3e80] cursor-pointer transition">
                                    <input type="checkbox" name="academic_class_ids[]" value="{{ $class->id }}" class="edit_classes_checkbox w-4 h-4 rounded border-slate-300 text-[#2c3e80] focus:ring-[#2c3e80]">
                                    <span class="text-sm font-bold text-slate-700">{{ $class->name }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="mt-7">
                        <button type="submit" class="btn-accent w-full py-3 text-sm">
                            Update Teacher Record
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- View Teacher Modal -->
<div id="viewTeacherModal" class="fixed inset-0 z-[60] hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-slate-900/60 backdrop-blur-sm" onclick="closeModal('viewTeacherModal')"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-2xl shadow-2xl border border-slate-200 border-t-4 border-t-[#2c3e80] sm:my-8 sm:align-middle max-w-lg w-full mx-4 animate-scale-in">
            <div class="bg-white p-6 sm:p-8">
                <div class="flex items-center justify-between mb-6 border-b border-slate-100 pb-4">
                    <h3 class="text-xl font-extrabold text-slate-900">Teacher Profile</h3>
                    <button type="button" onclick="closeModal('viewTeacherModal')" class="text-slate-400 hover:text-slate-700 transition p-1 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                <div class="space-y-5">
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Full Name</p>
                        <p id="view_name" class="text-sm font-bold text-slate-900"></p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Email Address</p>
                        <p id="view_email" class="text-sm font-bold text-slate-900"></p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Subject Expertise</p>
                        <p id="view_subject" class="text-sm font-bold text-[#2c3e80]"></p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Phone</p>
                            <p id="view_phone" class="text-sm font-bold text-slate-900"></p>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Assigned Classes</p>
                            <p id="view_class" class="text-sm font-bold text-slate-900"></p>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Qualification</p>
                        <p id="view_qualification" class="text-sm font-bold text-slate-900"></p>
                    </div>
                </div>
                <div class="mt-8">
                    <button type="button" onclick="closeModal('viewTeacherModal')" class="w-full bg-slate-100 text-slate-700 px-5 py-2.5 rounded-xl text-sm font-bold hover:bg-slate-200 transition">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openAddModal() {
    document.getElementById('addTeacherModal').classList.remove('hidden');
}

function openEditModal(row) {
    const modal = document.getElementById('editTeacherModal');
    const form = document.getElementById('editForm');

    document.getElementById('edit_name').value = row.dataset.name;
    document.getElementById('edit_email').value = row.dataset.email;
    document.getElementById('edit_subject').value = row.dataset.subject;
    document.getElementById('edit_phone').value = row.dataset.phone;
    document.getElementById('edit_qualification').value = row.dataset.qualification;

    const classIds = row.dataset.classes ? row.dataset.classes.split(',') : [];
    document.querySelectorAll('.edit_classes_checkbox').forEach(cb => {
        cb.checked = classIds.includes(cb.value);
    });

    form.action = '/admin/teachers/' + row.dataset.id;
    modal.classList.remove('hidden');
}

function openViewModal(row) {
    const modal = document.getElementById('viewTeacherModal');

    document.getElementById('view_name').textContent = row.dataset.name;
    document.getElementById('view_email').textContent = row.dataset.email;
    document.getElementById('view_subject').textContent = row.dataset.subject;
    document.getElementById('view_phone').textContent = row.dataset.phone;
    document.getElementById('view_qualification').textContent = row.dataset.qualification || 'N/A';

    const classText = row.querySelector('td:nth-child(6)').textContent;
    document.getElementById('view_class').textContent = classText;

    modal.classList.remove('hidden');
}

function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
}

window.addEventListener('click', function(e) {
    ['addTeacherModal','editTeacherModal','viewTeacherModal'].forEach(id => {
        const modal = document.getElementById(id);
        if (e.target === modal) modal.classList.add('hidden');
    });
});
</script>
<style>
@keyframes scale-in {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
}
.animate-scale-in {
    animation: scale-in 0.2s ease-out forwards;
}
</style>
@endpush
