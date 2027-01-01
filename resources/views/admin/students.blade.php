@extends('layouts.app')

@push('sidebar-links')
    @include('partials.admin-sidebar-links')
@endpush

@section('content')
<div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">All Students</h1>
        <p class="text-sm text-slate-500 font-medium mt-1">Manage student registrations and academic profiles.</p>
    </div>
    <button type="button" onclick="openAddModal()" class="btn-accent text-sm w-full md:w-auto">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Add New Student
    </button>
</div>

<!-- Success Alert -->
@if(session('success'))
<div class="mb-6 bg-emerald-50 border border-emerald-200 border-l-4 border-l-emerald-600 text-emerald-800 px-4 py-3 rounded-xl flex items-center gap-3 text-sm font-semibold animate-fade-in">
    <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
    {{ session('success') }}
</div>
@endif

<!-- Search and Filter Bar -->
<div class="bg-white p-5 sm:p-6 rounded-2xl shadow-sm border border-slate-200/80 mb-8">
    <form method="GET" action="{{ route('admin.students') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Search</label>
            <input type="text" name="search" value="{{ $search }}" placeholder="Search by name or roll number" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Class</label>
            <select name="class_filter" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition">
                <option value="">All Classes</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ $class_filter == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-end gap-3">
            <button type="submit" class="btn-brand flex-grow py-2.5 text-sm">
                Search
            </button>
            @if($search || $class_filter)
                <a href="{{ route('admin.students') }}" class="px-4 py-2.5 text-sm font-bold text-slate-600 hover:text-red-600 transition">
                    Clear
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Students Table -->
<div class="mb-3">
    <p class="text-sm text-slate-500 italic">
        Showing {{ $students->firstItem() ?? 0 }} to {{ $students->lastItem() ?? 0 }} of {{ $students->total() }} students
    </p>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-[#2c3e80] text-white">
                <tr>
                    <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider">#</th>
                    <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider">Roll No</th>
                    <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider">Name</th>
                    <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider">Class</th>
                    <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider">Parent Phone</th>
                    <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider">Admission Date</th>
                    <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-center">Status</th>
                    <th class="px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($students as $index => $student)
                <tr class="hover:bg-slate-50 transition group"
                    data-id="{{ $student->id }}"
                    data-name="{{ $student->user->name }}"
                    data-email="{{ $student->user->email }}"
                    data-class="{{ $student->class_id }}"
                    data-class-name="{{ $student->academicClass->name ?? 'Unassigned' }}"
                    data-roll="{{ $student->roll_number }}"
                    data-parent="{{ $student->parent_name }}"
                    data-phone="{{ $student->parent_phone }}"
                    data-address="{{ $student->address }}"
                    data-admission="{{ $student->admission_date }}"
                    data-active="{{ $student->user->is_active }}">
                    <td class="px-6 py-4 text-sm font-bold text-slate-400">{{ $students->firstItem() + $index }}</td>
                    <td class="px-6 py-4 text-sm font-bold text-[#2c3e80]">{{ $student->roll_number }}</td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-bold text-slate-900">{{ $student->user->name }}</div>
                        <div class="text-xs text-slate-500">{{ $student->user->email }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm font-medium text-slate-700">{{ $student->academicClass->name ?? 'Unassigned' }}</td>
                    <td class="px-6 py-4 text-sm font-medium text-slate-700">{{ $student->parent_phone }}</td>
                    <td class="px-6 py-4 text-sm font-medium text-slate-700">{{ \Carbon\Carbon::parse($student->admission_date)->format('d M Y') }}</td>
                    <td class="px-6 py-4 text-center">
                        @if($student->user->is_active)
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">Active</span>
                        @else
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800">Inactive</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-end gap-2">
                            <button type="button" onclick="openViewModal(this.closest('tr'))" class="bg-slate-100 text-slate-700 px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-slate-200 transition">View</button>
                            <button type="button" onclick="openEditModal(this.closest('tr'))" class="bg-[#2c3e80] text-white px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-[#1e2d5e] transition">Edit</button>
                            <form method="POST" action="{{ route('admin.students.delete', $student->id) }}" onsubmit="return confirm('Delete this student? All their data will be removed.')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-red-700 transition">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-12 text-center text-slate-400 italic text-sm">No students found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($students->hasPages())
    <div class="px-6 py-4 bg-slate-50 border-t border-slate-100">
        {{ $students->links() }}
    </div>
    @endif
</div>

<!-- Add Student Modal -->
<div id="addStudentModal" class="fixed inset-0 z-[60] hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-slate-900/60 backdrop-blur-sm" aria-hidden="true" onclick="closeModal('addStudentModal')"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-2xl shadow-2xl border border-slate-200 border-t-4 border-t-[#d97706] sm:my-8 sm:align-middle max-w-2xl w-full mx-4 animate-scale-in">
            <div class="bg-white p-6 sm:p-8">
                <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
                    <h3 class="text-xl font-extrabold text-slate-900" id="modal-title">Create New Student</h3>
                    <button type="button" onclick="closeModal('addStudentModal')" class="text-slate-400 hover:text-slate-700 transition p-1 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form action="{{ route('admin.students.add') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="sm:col-span-1">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">First Name*</label>
                            <input type="text" name="first_name" required class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition" placeholder="e.g. John">
                            @error('first_name') <p class="text-red-600 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-1">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Last Name*</label>
                            <input type="text" name="last_name" required class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition" placeholder="e.g. Doe">
                            @error('last_name') <p class="text-red-600 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-1">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Username*</label>
                            <div class="flex rounded-xl shadow-sm">
                                <input type="text" name="email_username" required class="flex-1 min-w-0 block w-full bg-slate-50 border border-slate-300 rounded-none rounded-l-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition" placeholder="e.g. jdoe">
                                <span class="inline-flex items-center px-3 rounded-r-xl border border-l-0 border-slate-300 bg-slate-100 text-slate-600 text-xs font-bold">
                                    @gmail.com
                                </span>
                            </div>
                            @error('email_username') <p class="text-red-600 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-1">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Phone Number*</label>
                            <input type="tel" name="phone" required minlength="10" maxlength="10" pattern="[0-9]{10}" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition" placeholder="e.g. 9876543210">
                            @error('phone') <p class="text-red-600 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-1">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Select Class*</label>
                            <select name="academic_class_id" required class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition">
                                <option value="">Select a class</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                                @endforeach
                            </select>
                            @error('academic_class_id') <p class="text-red-600 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-1">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Roll Number (Optional)</label>
                            <input type="text" name="roll_number" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition" placeholder="Leave blank to auto-generate">
                            @error('roll_number') <p class="text-red-600 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-1">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Parent Name*</label>
                            <input type="text" name="parent_name" required class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition" placeholder="e.g. John Doe Sr.">
                            @error('parent_name') <p class="text-red-600 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-1">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Parent Email</label>
                            <input type="email" name="parent_email" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition" placeholder="parent@example.com">
                            @error('parent_email') <p class="text-red-600 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-1">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Parent Phone*</label>
                            <input type="tel" name="parent_phone" required minlength="10" maxlength="10" pattern="[0-9]{10}" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition" placeholder="e.g. 9876543211">
                            @error('parent_phone') <p class="text-red-600 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-1">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Student Password*</label>
                            <input type="password" name="password" required class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition" placeholder="Minimum 6 characters">
                            @error('password') <p class="text-red-600 text-xs mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-1">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Confirm Password*</label>
                            <input type="password" name="password_confirmation" required class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition" placeholder="Re-enter password">
                        </div>
                    </div>

                    <div class="mt-7">
                        <button type="submit" class="btn-accent w-full py-3 text-sm">
                            Create Student Record
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Student Modal -->
<div id="editStudentModal" class="fixed inset-0 z-[60] hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-slate-900/60 backdrop-blur-sm" aria-hidden="true" onclick="closeModal('editStudentModal')"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-2xl shadow-2xl border border-slate-200 border-t-4 border-t-[#2c3e80] sm:my-8 sm:align-middle max-w-2xl w-full mx-4 animate-scale-in">
            <div class="bg-white p-6 sm:p-8">
                <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
                    <h3 class="text-xl font-extrabold text-slate-900">Edit Student Record</h3>
                    <button type="button" onclick="closeModal('editStudentModal')" class="text-slate-400 hover:text-slate-700 transition p-1 rounded-lg">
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
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Select Class*</label>
                            <select name="academic_class_id" id="edit_class" required class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition">
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="sm:col-span-1">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Roll Number*</label>
                            <input type="text" name="roll_number" id="edit_roll" required class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition">
                        </div>

                        <div class="sm:col-span-1">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Admission Date*</label>
                            <input type="date" name="admission_date" id="edit_admission" required class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition">
                        </div>

                        <div class="sm:col-span-1">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Parent/Guardian Name*</label>
                            <input type="text" name="parent_name" id="edit_parent" required class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition">
                        </div>

                        <div class="sm:col-span-1">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Parent Phone Number*</label>
                            <input type="tel" name="parent_phone" id="edit_phone" required minlength="10" maxlength="10" pattern="[0-9]{10}" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Home Address</label>
                            <textarea name="address" id="edit_address" rows="3" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition"></textarea>
                        </div>
                    </div>

                    <div class="mt-7">
                        <button type="submit" class="btn-accent w-full py-3 text-sm">
                            Update Student Record
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- View Student Modal -->
<div id="viewStudentModal" class="fixed inset-0 z-[60] hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-slate-900/60 backdrop-blur-sm" aria-hidden="true" onclick="closeModal('viewStudentModal')"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-2xl shadow-2xl border border-slate-200 border-t-4 border-t-[#2c3e80] sm:my-8 sm:align-middle max-w-2xl w-full mx-4 animate-scale-in">
            <div class="bg-white p-6 sm:p-8">
                <div class="flex items-center justify-between mb-6 border-b border-slate-100 pb-4">
                    <h3 class="text-xl font-extrabold text-slate-900">Student Profile Details</h3>
                    <button type="button" onclick="closeModal('viewStudentModal')" class="text-slate-400 hover:text-slate-700 transition p-1 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-5 gap-x-8">
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Full Name</p>
                        <p id="view_name" class="text-sm font-bold text-slate-900"></p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Email Address</p>
                        <p id="view_email" class="text-sm font-bold text-slate-900"></p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Roll Number</p>
                        <p id="view_roll" class="text-sm font-bold text-[#2c3e80]"></p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Class</p>
                        <p id="view_class" class="text-sm font-bold text-slate-900"></p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Admission Date</p>
                        <p id="view_admission" class="text-sm font-bold text-slate-900"></p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Parent/Guardian</p>
                        <p id="view_parent" class="text-sm font-bold text-slate-900"></p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Phone Number</p>
                        <p id="view_phone" class="text-sm font-bold text-slate-900"></p>
                    </div>
                    <div class="sm:col-span-2">
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Residential Address</p>
                        <p id="view_address" class="text-sm font-bold text-slate-900"></p>
                    </div>
                </div>

                <div class="mt-8 pt-5 border-t border-slate-100 flex justify-end">
                    <button type="button" onclick="closeModal('viewStudentModal')" class="bg-slate-100 text-slate-700 px-6 py-2.5 rounded-xl text-sm font-bold hover:bg-slate-200 transition">
                        Close Profile
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openAddModal() {
    document.getElementById('addStudentModal').classList.remove('hidden');
}

function openEditModal(row) {
    const modal = document.getElementById('editStudentModal');
    const form = document.getElementById('editForm');

    // Pre-fill fields from data attributes
    document.getElementById('edit_name').value = row.dataset.name;
    document.getElementById('edit_email').value = row.dataset.email;
    document.getElementById('edit_class').value = row.dataset.class;
    document.getElementById('edit_roll').value = row.dataset.roll;
    document.getElementById('edit_parent').value = row.dataset.parent;
    document.getElementById('edit_phone').value = row.dataset.phone;
    document.getElementById('edit_address').value = row.dataset.address;
    document.getElementById('edit_admission').value = row.dataset.admission;

    // Set dynamic action URL
    form.action = '/admin/students/' + row.dataset.id;

    modal.classList.remove('hidden');
}

function openViewModal(row) {
    const modal = document.getElementById('viewStudentModal');

    document.getElementById('view_name').textContent = row.dataset.name;
    document.getElementById('view_email').textContent = row.dataset.email;
    document.getElementById('view_roll').textContent = row.dataset.roll;
    document.getElementById('view_class').textContent = row.dataset.className;
    document.getElementById('view_parent').textContent = row.dataset.parent;
    document.getElementById('view_phone').textContent = row.dataset.phone;
    document.getElementById('view_address').textContent = row.dataset.address;

    // Format date for display
    if (row.dataset.admission) {
        const date = new Date(row.dataset.admission);
        const options = { year: 'numeric', month: 'short', day: 'numeric' };
        document.getElementById('view_admission').textContent = date.toLocaleDateString('en-GB', options);
    } else {
        document.getElementById('view_admission').textContent = 'N/A';
    }

    modal.classList.remove('hidden');
}

function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
}

window.addEventListener('click', function(e) {
    ['addStudentModal','editStudentModal','viewStudentModal'].forEach(id => {
        const modal = document.getElementById(id);
        if (e.target === modal) modal.classList.add('hidden');
    });
});
</script>

<style>
@keyframes scale-in {
    from { opacity: 0; transform: scale(0.95) translateY(10px); }
    to { opacity: 1; transform: scale(1) translateY(0); }
}
.animate-scale-in {
    animation: scale-in 0.2s ease-out forwards;
}
@keyframes fade-in {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in {
    animation: fade-in 0.3s ease-out forwards;
}
</style>
@endpush
