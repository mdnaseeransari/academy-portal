@extends('layouts.app')

@push('sidebar-links')
    @include('partials.admin-sidebar-links')
@endpush

@section('content')
<div class="mb-8">
    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Notification Bar Settings</h1>
    <p class="text-sm text-slate-500 font-medium mt-1">Create and manage the announcement banner displayed at the top of the homepage hero section.</p>
</div>

@if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 border-l-4 border-l-emerald-600 text-emerald-800 px-4 py-3 rounded-xl relative mb-6 shadow-sm font-semibold text-sm">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="bg-red-50 border border-red-200 border-l-4 border-l-red-600 text-red-800 px-4 py-3 rounded-xl relative mb-6 shadow-sm">
        <ul class="list-disc pl-5 text-sm">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8">
    <!-- Add New Notification Form -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 border-t-4 border-t-[#d97706] p-6 h-fit">
        <h2 class="text-lg font-extrabold text-slate-900 mb-4">New Announcement</h2>
        <form method="POST" action="{{ route('admin.notifications.store') }}">
            @csrf
            <div class="mb-5">
                <label for="message" class="block text-sm font-bold text-slate-800 mb-2">Message</label>
                <textarea id="message" name="message" rows="4" required
                          class="w-full bg-slate-50 border border-slate-300 rounded-xl p-3 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] shadow-sm transition"
                          placeholder="Type the announcement message here... (e.g. Admissions open for batch 2026-27! Register today.)"></textarea>
            </div>
            <button type="submit" class="btn-accent w-full py-2.5 text-sm">
                Save &amp; Activate
            </button>
        </form>
    </div>

    <!-- Existing Notifications List -->
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden min-w-0">
        <div class="p-6 border-b border-slate-100">
            <h2 class="text-lg font-extrabold text-slate-900 mb-1">Notification History</h2>
            <p class="text-xs text-slate-500 font-medium">Note: Only the most recently added notification remains active. All other notifications are automatically deactivated.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-[#2c3e80] text-white">
                    <tr class="text-xs font-bold uppercase tracking-wider">
                        <th class="py-3.5 px-6">Date Added</th>
                        <th class="py-3.5 px-6">Message</th>
                        <th class="py-3.5 px-6 text-center">Status</th>
                        <th class="py-3.5 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($notifications as $notification)
                        <tr class="text-sm text-slate-700 hover:bg-slate-50 transition">
                            <td class="py-4 px-6 whitespace-nowrap font-medium text-slate-600">
                                {{ $notification->created_at->format('d M Y, h:i A') }}
                            </td>
                            <td class="py-4 px-6 max-w-xs md:max-w-sm truncate leading-relaxed font-medium text-slate-900">
                                {{ $notification->message }}
                            </td>
                            <td class="py-4 px-6 text-center whitespace-nowrap">
                                @if($notification->is_active)
                                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        Active
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-slate-100 text-slate-600 border border-slate-200">
                                        Inactive
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right whitespace-nowrap">
                                <form method="POST" action="{{ route('admin.notifications.destroy', $notification->id) }}"
                                      onsubmit="return confirm('Are you sure you want to permanently delete this notification?');"
                                      class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-50 text-red-700 border border-red-200 px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-red-100 transition">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-slate-400 italic">
                                No notifications created yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($notifications->hasPages())
        <div class="p-6 border-t border-slate-100 bg-slate-50">
            {{ $notifications->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
