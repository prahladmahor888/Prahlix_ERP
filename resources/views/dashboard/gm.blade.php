@extends('layouts.app', ['title' => 'GM Operations — PRAHLIX ERP', 'pageHeader' => 'General Manager Operations'])

@section('content')
<div class="space-y-6">

    <div class="glass-panel p-6 rounded-2xl border-l-4 border-blue-500 flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-1 rounded-md bg-blue-500/20 text-blue-300 font-bold text-xs uppercase border border-blue-500/30">Tier 3 — Operational Leadership</span>
                <span class="text-xs text-slate-400 font-mono">Scope: Cross-Department Execution</span>
            </div>
            <h1 class="text-2xl font-extrabold text-white mt-2">Operations Command & Escalations</h1>
            <p class="text-sm text-slate-400">Cross-department coordination across Tech Projects, CRM Leads, and HR Leave Escalations.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="glass-card p-5 rounded-2xl">
            <div class="text-slate-400 text-xs font-semibold uppercase">Active Projects</div>
            <div class="text-3xl font-extrabold text-white mt-2 font-display">{{ count($activeProjects) }} Projects</div>
            <div class="text-xs text-blue-400 mt-2">Cross-dept delivery</div>
        </div>

        <div class="glass-card p-5 rounded-2xl">
            <div class="text-slate-400 text-xs font-semibold uppercase">Pending Leave Escalations</div>
            <div class="text-3xl font-extrabold text-amber-400 mt-2 font-display">{{ count($pendingLeaves) }} Requests</div>
            <div class="text-xs text-amber-300 mt-2">Needs GM Sign-off</div>
        </div>

        <div class="glass-card p-5 rounded-2xl">
            <div class="text-slate-400 text-xs font-semibold uppercase">CRM Pipeline Deals</div>
            <div class="text-3xl font-extrabold text-purple-400 mt-2 font-display">{{ count($pipelineDeals) }} Proposals</div>
            <div class="text-xs text-purple-300 mt-2">Negotiation Stage</div>
        </div>
    </div>

    <!-- GM Pending Leave Escalations & Pipeline -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <div class="glass-panel p-6 rounded-2xl space-y-4">
            <h3 class="text-lg font-bold text-white">Pending Leave Escalations</h3>
            <div class="space-y-3">
                @forelse($pendingLeaves as $leave)
                <div class="p-4 rounded-xl bg-slate-900/80 border border-slate-800 flex items-center justify-between">
                    <div>
                        <div class="font-bold text-sm text-white">{{ $leave->user->name }}</div>
                        <div class="text-xs text-slate-400">{{ $leave->leaveType->name }} ({{ $leave->total_days }} days) — {{ $leave->reason }}</div>
                    </div>
                    <form method="POST" action="{{ route('hr.leave.status', $leave->id) }}" class="flex items-center gap-2">
                        @csrf
                        <button type="submit" name="status" value="approved" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold">Approve</button>
                        <button type="submit" name="status" value="rejected" class="px-3 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold">Reject</button>
                    </form>
                </div>
                @empty
                <div class="text-xs text-slate-500">No pending leave escalations.</div>
                @endforelse
            </div>
        </div>

        <div class="glass-panel p-6 rounded-2xl space-y-4">
            <h3 class="text-lg font-bold text-white">CRM Deals in Negotiation</h3>
            <div class="space-y-3">
                @forelse($pipelineDeals as $deal)
                <div class="p-4 rounded-xl bg-slate-900/80 border border-slate-800 flex items-center justify-between">
                    <div>
                        <div class="font-bold text-sm text-white">{{ $deal->title }}</div>
                        <div class="text-xs text-slate-400">Client: {{ $deal->client?->company_name ?? 'N/A' }}</div>
                    </div>
                    <div class="text-right">
                        <div class="font-bold text-sm text-emerald-400">₹{{ number_format($deal->deal_value) }}</div>
                        <span class="px-2 py-0.5 rounded bg-purple-500/20 text-purple-300 text-[10px] uppercase font-bold">{{ $deal->pipeline_stage }}</span>
                    </div>
                </div>
                @empty
                <div class="text-xs text-slate-500">No deals currently in negotiation.</div>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection
