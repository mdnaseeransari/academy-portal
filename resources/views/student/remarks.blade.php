@extends('layouts.app')

@push('sidebar-links')
    @include('partials.student-sidebar-links')
@endpush

@section('content')
<div class="mb-8">
    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">My Remarks from Teachers</h1>
    <p class="text-sm text-slate-600 font-medium mt-1">Constructive feedback and observations from your subject teachers.</p>
</div>

<div class="space-y-6">
    @forelse($remarks as $index => $remark)
        @php
            // Alternate border colors by index
            $colors = ['border-l-[#2c3e80]', 'border-l-emerald-500', 'border-l-[#d97706]'];
            $borderColor = $colors[$index % 3];
        @endphp
        <div class="card-modern p-6 border-l-4 {{ $borderColor }} relative overflow-hidden">
            <div class="flex justify-between items-start mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#eef2fb] text-[#2c3e80] flex items-center justify-center font-bold text-sm border border-[#2c3e80]/15 shrink-0">
                        {{ substr($remark->teacher->name ?? 'T', 0, 1) }}
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-slate-900">{{ $remark->teacher->name ?? 'Teacher' }}</h4>
                        <p class="text-[11px] text-slate-500 uppercase tracking-wider font-semibold">Subject Teacher</p>
                    </div>
                </div>
                <div class="text-right">
                    <span class="text-xs font-bold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-lg">
                        {{ \Carbon\Carbon::parse($remark->date)->format('d M Y') }}
                    </span>
                </div>
            </div>
            
            <div class="pl-2">
                <p class="text-sm text-slate-600 leading-relaxed italic">
                    "{{ $remark->remark_text }}"
                </p>
            </div>
        </div>
    @empty
        <div class="py-20 text-center bg-white rounded-2xl border border-slate-200/80 shadow-sm px-6">
            <svg class="w-16 h-16 text-slate-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path></svg>
            <p class="text-slate-500 font-medium italic text-sm">No remarks added yet by your teachers.</p>
        </div>
    @endforelse
</div>

<!-- Pagination -->
<div class="mt-8">
    {{ $remarks->links() }}
</div>
@endsection
