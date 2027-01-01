@extends('layouts.app')

@push('sidebar-links')
    @include('partials.admin-sidebar-links')
@endpush

@section('content')
<div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Class Management</h2>
    </div>
    <button type="button" onclick="openAddClassModal()" class="btn-accent text-sm w-full sm:w-auto">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Add Class
    </button>
</div>

@if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 border-l-4 border-l-emerald-600 text-emerald-800 px-4 py-3 rounded-xl relative mb-6 font-semibold text-sm">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="bg-red-50 border border-red-200 border-l-4 border-l-red-600 text-red-800 px-4 py-3 rounded-xl relative mb-6 font-semibold text-sm">{{ session('error') }}</div>
@endif

<!-- Search Bar -->
<div class="bg-white p-5 sm:p-6 rounded-2xl shadow-sm border border-slate-200/80 mb-8">
    <form method="GET" action="{{ route('admin.classes') }}" class="flex flex-col sm:flex-row gap-4">
        <div class="flex-grow">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search classes by name" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition">
        </div>
        <div class="flex items-end gap-3">
            <button type="submit" class="btn-brand px-6 py-2.5 text-sm w-full sm:w-auto">
                Search
            </button>
            @if(isset($search) && $search)
                <a href="{{ route('admin.classes') }}" class="px-4 py-2.5 text-sm font-bold text-slate-600 hover:text-red-600 transition">
                    Clear
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Classes Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($classes as $class)
        <div class="card-modern p-6 border-t-4 border-t-[#2c3e80]">
            <div class="flex justify-between items-start mb-4 gap-3">
                <h3 class="text-xl font-extrabold text-slate-900">{{ $class->name }}</h3>
                <div class="flex items-center space-x-2 shrink-0">
                    <button type="button"
                        onclick="openEditModal(this)"
                        data-id="{{ $class->id }}"
                        data-name="{{ $class->name }}"
                        data-teacher-id="{{ $class->teacher_id }}"
                        class="p-1.5 rounded-lg text-[#2c3e80] hover:bg-[#eef2fb] transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                    </button>
                    <form action="{{ route('admin.classes.delete', $class->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this class?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="p-1.5 rounded-lg text-red-600 hover:bg-red-50 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </form>
                </div>
            </div>

            <div class="space-y-2 pt-3 border-t border-slate-100">
                <div class="flex items-center text-slate-700">
                    <span class="text-sm font-medium">Teacher: <strong class="text-slate-900">{{ $class->teacher->name ?? 'Unassigned' }}</strong></span>
                </div>
                <div class="flex items-center text-slate-600">
                    <svg class="w-4 h-4 mr-2 text-[#b45309]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    <span class="text-sm font-semibold">Students: {{ $class->students->count() }}</span>
                </div>
            </div>
        </div>
    @endforeach
</div>

<!-- Add Class Modal -->
<div id="addClassModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm hidden items-center justify-center z-50 px-4">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 border-t-4 border-t-[#d97706] w-full max-w-md mx-auto overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
            <h3 class="text-xl font-extrabold text-slate-900">Add New Class</h3>
            <button type="button" onclick="closeAddClassModal()" class="text-slate-400 hover:text-slate-700 p-1 rounded-lg transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <form action="{{ route('admin.classes.add') }}" method="POST" class="p-6">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-bold text-slate-800 mb-1.5">Class Name</label>
                    <input type="text" name="class_name" required class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80]" placeholder="e.g. Class 10th">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-800 mb-1.5">Assign Teacher (Optional)</label>
                    <select name="teacher_id" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80]">
                        <option value="">Select Teacher</option>
                        @php $teachers = \App\Models\User::where('role', 'teacher')->get(); @endphp
                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-3">
                <button type="button" onclick="closeAddClassModal()" class="px-4 py-2.5 border border-slate-300 rounded-xl text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">Cancel</button>
                <button type="submit" class="btn-accent px-5 py-2.5 text-sm">Save Class</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Class Modal -->
<div id="editClassModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm hidden items-center justify-center z-50 px-4">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 border-t-4 border-t-[#2c3e80] w-full max-w-md mx-auto overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
            <h3 class="text-xl font-extrabold text-slate-900">Edit Class</h3>
            <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-700 p-1 rounded-lg transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <form id="editClassForm" method="POST" class="p-6">
            @csrf @method('PUT')
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-bold text-slate-800 mb-1.5">Class Name</label>
                    <input type="text" id="edit_class_name" name="class_name" required class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80]">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-800 mb-1.5">Assign Teacher</label>
                    <select id="edit_teacher_id" name="teacher_id" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80]">
                        <option value="">Select Teacher</option>
                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mt-6 flex justify-end gap-3">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2.5 border border-slate-300 rounded-xl text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">Cancel</button>
                <button type="submit" class="btn-accent px-5 py-2.5 text-sm">Update Class</button>
            </div>
        </form>
    </div>
</div>

<script>
function openAddClassModal() {
    const modal = document.getElementById('addClassModal');
    modal.classList.remove('hidden');
    modal.style.display = 'flex';
}

function closeAddClassModal() {
    const modal = document.getElementById('addClassModal');
    modal.classList.add('hidden');
    modal.style.display = '';
}

function openEditModal(button) {
    const id = button.dataset.id;
    const name = button.dataset.name ?? '';
    const teacherId = button.dataset.teacherId ?? '';

    document.getElementById('edit_class_name').value = name;
    document.getElementById('edit_teacher_id').value = teacherId;
    document.getElementById('editClassForm').action = `/admin/classes/${id}`;
    document.getElementById('editClassModal').classList.remove('hidden');
    document.getElementById('editClassModal').style.display = 'flex';
}

function closeEditModal() {
    document.getElementById('editClassModal').classList.add('hidden');
    document.getElementById('editClassModal').style.display = '';
}
</script>
@endsection
