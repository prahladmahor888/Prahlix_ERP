@extends('layouts.app', ['title' => 'HR People Hub — PRAHLIX ERP', 'pageHeader' => 'Human Resources & Payroll Draft Command'])

@section('content')
<div class="space-y-6">

    <div class="glass-panel p-6 rounded-2xl border-l-4 border-pink-500 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-1 rounded-md bg-pink-500/20 text-pink-300 font-bold text-xs uppercase border border-pink-500/30">Tier 4 — Human Resources</span>
                <span class="text-xs text-slate-400 font-mono">Scope: Payroll Draft, Attendance Lock & Leaves</span>
            </div>
            <h1 class="text-2xl font-extrabold text-white mt-2">HR Operations & Payroll Lock</h1>
            <p class="text-sm text-slate-400">Lock attendance data, trigger monthly payroll draft generation, and manage employee leave applications.</p>
        </div>
    </div>

    <!-- Attendance Lock & Payroll Generator Card -->
    <div class="glass-panel p-6 rounded-2xl border border-pink-500/30 space-y-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h3 class="text-lg font-bold text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    Monthly Attendance Lock & Payroll Draft Engine
                </h3>
                <p class="text-xs text-slate-400 mt-1">Triggers statutory TDS, PF @ 12%, LWP deduction calculation, and creates frozen snapshot batch.</p>
            </div>
            
            <form method="POST" action="{{ route('payroll.generate-draft') }}" class="flex items-center gap-3">
                @csrf
                <select name="month" class="px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
                    @for($m=1; $m<=12; $m++)
                        <option value="{{ $m }}" {{ $m == date('n') ? 'selected' : '' }}>{{ DateTime::createFromFormat('!m', $m)->format('F') }}</option>
                    @endfor
                </select>
                <select name="year" class="px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
                    <option value="2025">2025</option>
                    <option value="2026" selected>2026</option>
                </select>
                <button type="submit" class="px-4 py-2 rounded-xl bg-gradient-to-r from-pink-600 to-rose-600 hover:from-pink-500 hover:to-rose-500 text-white font-bold text-xs shadow-lg shadow-pink-600/30">
                    Lock & Generate Draft
                </button>
            </form>
        </div>

        @if($latestPayrollBatch)
        <div class="p-4 rounded-xl bg-slate-900/80 border border-slate-800 flex items-center justify-between text-xs">
            <div>
                <span class="text-slate-400">Latest Cycle:</span>
                <span class="font-bold text-white ml-1">{{ DateTime::createFromFormat('!m', $latestPayrollBatch->month)->format('F') }} {{ $latestPayrollBatch->year }}</span>
                <span class="ml-3 px-2 py-0.5 rounded bg-indigo-900/60 text-indigo-300 uppercase font-mono text-[10px]">{{ $latestPayrollBatch->status }}</span>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-slate-400">Gross: ₹{{ number_format($latestPayrollBatch->total_gross) }}</span>
                <a href="{{ route('payroll.show', $latestPayrollBatch->id) }}" class="text-pink-400 font-bold hover:underline">Inspect Batch Details →</a>
            </div>
        </div>
        @endif
    </div>

    <!-- Pending Leave Requests Queue -->
    <div class="glass-panel p-6 rounded-2xl space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-bold text-white">Pending Employee Leave Requests</h3>
            <a href="{{ route('hr.leaves') }}" class="text-xs text-pink-400 hover:underline font-semibold">View All Requests →</a>
        </div>

        <div class="space-y-3">
            @forelse($pendingLeaves as $leave)
            <div class="p-4 rounded-xl bg-slate-900/80 border border-slate-800 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="font-bold text-sm text-white">{{ $leave->user->name }} ({{ $leave->user->designation ?? 'Employee' }})</div>
                    <div class="text-xs text-slate-400 mt-1">
                        {{ $leave->leaveType->name }} | {{ $leave->start_date->format('d M Y') }} to {{ $leave->end_date->format('d M Y') }} (<strong>{{ $leave->total_days }} days</strong>)
                    </div>
                    <div class="text-xs text-slate-300 mt-1">Reason: "{{ $leave->reason }}"</div>
                </div>

                <form method="POST" action="{{ route('hr.leave.status', $leave->id) }}" class="flex items-center gap-2">
                    @csrf
                    <button type="submit" name="status" value="approved" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow-md">Approve</button>
                    <button type="submit" name="status" value="rejected" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold shadow-md">Reject</button>
                </form>
            </div>
            @empty
            <div class="text-xs text-slate-500 p-4 bg-slate-900/50 rounded-xl border border-slate-800">No pending leave requests.</div>
            @endforelse
        </div>
    </div>

</div>
@endsection
