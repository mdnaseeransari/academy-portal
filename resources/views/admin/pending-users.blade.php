@extends('layouts.app')

@push('sidebar-links')
    @include('partials.admin-sidebar-links')
@endpush

@section('content')
<div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Pending Approvals</h2>
    </div>
</div>

@if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 border-l-4 border-l-emerald-600 text-emerald-800 px-4 py-3 rounded-xl relative mb-6 font-semibold text-sm">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="bg-red-50 border border-red-200 border-l-4 border-l-red-600 text-red-800 px-4 py-3 rounded-xl relative mb-6 font-semibold text-sm">
        {{ session('error') }}
    </div>
@endif

<!-- Search Bar -->
<div class="bg-white p-5 sm:p-6 rounded-2xl shadow-sm border border-slate-200/80 mb-8">
    <form method="GET" action="{{ route('admin.pending-users') }}" class="flex flex-col sm:flex-row gap-4">
        <div class="flex-grow">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search pending users by name or email" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] transition">
        </div>
        <div class="flex items-end gap-3">
            <button type="submit" class="btn-brand px-6 py-2.5 text-sm w-full sm:w-auto">
                Search
            </button>
            @if(isset($search) && $search)
                <a href="{{ route('admin.pending-users') }}" class="px-4 py-2.5 text-sm font-bold text-slate-600 hover:text-red-600 transition">
                    Clear
                </a>
            @endif
        </div>
    </form>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-[#2c3e80] text-white">
                <tr>
                    <th class="px-6 py-3.5 font-bold text-xs uppercase tracking-wider">Name</th>
                    <th class="px-6 py-3.5 font-bold text-xs uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3.5 font-bold text-xs uppercase tracking-wider">Registered Date</th>
                    <th class="px-6 py-3.5 font-bold text-xs uppercase tracking-wider text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($pendingUsers as $user)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-900 text-sm">{{ $user->name }}</div>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-700">{{ $user->email }}</td>
                        <td class="px-6 py-4 text-sm text-slate-600">{{ $user->created_at->format('M d, Y') }}</td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                <form action="{{ route('admin.approve-user', $user->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-3.5 py-1.5 rounded-lg text-xs font-bold transition shadow-sm">
                                        Approve
                                    </button>
                                </form>
                                <form action="{{ route('admin.reject-user', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to reject this registration?');">
                                    @csrf
                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3.5 py-1.5 rounded-lg text-xs font-bold transition shadow-sm">
                                        Reject
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-10 text-center text-slate-400 italic text-sm">
                            No pending registrations found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
