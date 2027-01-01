@extends('layouts.app')

@push('sidebar-links')
    @include('partials.admin-sidebar-links')
@endpush

@section('content')
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Messages &amp; Inquiries</h1>
        <p class="text-sm text-slate-500 font-medium mt-1">Monitor and respond to student and public queries.</p>
    </div>
    <div class="bg-[#eef2fb] text-[#2c3e80] px-4 py-2 rounded-xl text-xs font-bold border border-[#2c3e80]/15 flex items-center gap-2">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        Note: Messages will be automatically deleted after 10 days.
    </div>
</div>

<!-- Stats Bar -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-5 sm:gap-6 mb-8">
    <div class="card-modern p-5 border-t-4 border-t-[#2c3e80]">
        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Total Messages</p>
        <p class="text-2xl font-extrabold text-slate-900">{{ $total_count }}</p>
    </div>
    <div class="card-modern p-5 border-t-4 border-t-red-600">
        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Unread Queries</p>
        <p class="text-2xl font-extrabold text-slate-900">{{ $unread_count }}</p>
    </div>
    <div class="card-modern p-5 border-t-4 border-t-[#d97706]">
        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Today's New</p>
        <p class="text-2xl font-extrabold text-slate-900">{{ \App\Models\Contact::where('created_at', '>=', now()->startOfDay())->count() }}</p>
    </div>
</div>

<!-- Search and Tabs -->
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.contacts', ['tab' => 'unread']) }}"
           class="px-5 py-2.5 rounded-xl text-sm font-bold transition {{ $tab == 'unread' ? 'bg-[#b45309] text-white shadow-sm' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50' }}">
            Unread ({{ $unread_count }})
        </a>
        <a href="{{ route('admin.contacts', ['tab' => 'all']) }}"
           class="px-5 py-2.5 rounded-xl text-sm font-bold transition {{ $tab == 'all' ? 'bg-[#2c3e80] text-white shadow-sm' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50' }}">
            All Messages
        </a>
    </div>

    <form method="GET" action="{{ route('admin.contacts') }}" class="flex-grow max-w-md">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <div class="relative">
            <input type="text" name="search" value="{{ $search }}" placeholder="Search by name or email..." class="w-full bg-white border border-slate-300 rounded-xl px-5 py-2.5 pl-12 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#2c3e80] focus:border-[#2c3e80] shadow-sm transition">
            <svg class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        </div>
    </form>
</div>

<!-- Messages List -->
<div class="space-y-4">
    @forelse($contacts as $contact)
    <div class="card-modern p-6 {{ !$contact->is_read ? 'border-l-4 border-l-[#2c3e80]' : 'border-l-4 border-l-slate-200 opacity-90' }}">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
            <div>
                <h3 class="font-bold text-slate-900 flex items-center gap-2">
                    {{ $contact->name }}
                    @if(!$contact->is_read)
                        <span class="w-2 h-2 rounded-full bg-[#d97706] animate-pulse"></span>
                    @endif
                </h3>
                <p class="text-xs font-medium text-slate-500 uppercase tracking-tight">{{ $contact->email }} • {{ $contact->phone ?? 'No Phone' }}</p>
            </div>
            <div class="sm:text-right">
                <p class="text-xs font-bold text-slate-500 uppercase">{{ \Carbon\Carbon::parse($contact->created_at)->format('d M Y, h:i A') }}</p>
            </div>
        </div>

        <div class="bg-slate-50 border border-slate-200/60 rounded-xl p-4 mb-5">
            <p class="text-sm text-slate-700 leading-relaxed italic">"{{ $contact->message }}"</p>
        </div>

        <div class="flex justify-end gap-3">
            @if($contact->status === 'unread')
            <form method="POST" action="{{ route('admin.contacts.read', $contact->id) }}">
                @csrf
                <button type="submit" class="btn-brand px-4 py-2 text-xs">
                    Mark as Read
                </button>
            </form>
            @else
            <div class="flex items-center gap-3">
                <span class="text-xs font-bold text-emerald-700 flex items-center gap-1">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                    Read
                </span>
                <form method="POST" action="{{ route('admin.contacts.delete', $contact->id) }}" onsubmit="return confirm('Delete this message permanently?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-50 text-red-700 border border-red-200 px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-red-100 transition">
                        Delete
                    </button>
                </form>
            </div>
            @endif
        </div>
    </div>
    @empty
    <div class="bg-white py-20 rounded-2xl border border-dashed border-slate-300 flex flex-col items-center justify-center text-center">
        <svg class="w-16 h-16 text-slate-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
        <p class="text-slate-400 italic">No messages found matching your criteria.</p>
    </div>
    @endforelse
</div>

<!-- Pagination -->
<div class="mt-8">
    {{ $contacts->links() }}
</div>
@endsection
