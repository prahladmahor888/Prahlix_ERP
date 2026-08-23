@extends('layouts.app', ['title' => 'Developer Workstation — PRAHLIX ERP', 'pageHeader' => 'My Workstation & Sprint Tasks'])

@section('content')
<div class="space-y-6">

    <div class="glass-panel p-6 rounded-2xl border-l-4 border-indigo-500 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-1 rounded-md bg-indigo-500/20 text-indigo-300 font-bold text-xs uppercase border border-indigo-500/30">Tier 5 — Engineering Contributor</span>
                <span class="text-xs text-slate-400 font-mono">Scope: My Tasks, My Hardware, My Payslips</span>
            </div>
            <h1 class="text-2xl font-extrabold text-white mt-2">Welcome back, {{ $user->name }}</h1>
            <p class="text-sm text-slate-400">View your active sprint tasks, check assigned IT hardware, apply for leaves, and download payslips.</p>
        </div>
        <a href="{{ route('projects.index') }}" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-semibold shadow-lg shadow-indigo-600/30">
            Open Agile Sprint Board →
        </a>
    </div>

    <!-- Quick Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="glass-card p-5 rounded-2xl">
            <div class="text-slate-400 text-xs font-semibold uppercase">Assigned Sprint Tasks</div>
            <div class="text-3xl font-extrabold text-white mt-2 font-display">{{ count($myTasks) }} Tasks</div>
            <div class="text-xs text-indigo-400 mt-1">Git commit auto-update active</div>
        </div>

        <div class="glass-card p-5 rounded-2xl">
            <div class="text-slate-400 text-xs font-semibold uppercase">My Assigned Hardware</div>
            <div class="text-3xl font-extrabold text-amber-400 mt-2 font-display">{{ count($myAssets) }} Assets</div>
            <div class="text-xs text-slate-400 mt-1">Serial & MAC registered</div>
        </div>

        <div class="glass-card p-5 rounded-2xl">
            <div class="text-slate-400 text-xs font-semibold uppercase">My Published Payslips</div>
            <div class="text-3xl font-extrabold text-emerald-400 mt-2 font-display">{{ count($myPayslips) }} Payslips</div>
            <div class="text-xs text-emerald-300 mt-1">Downloadable PDFs</div>
        </div>

        <div class="glass-card p-5 rounded-2xl">
            <div class="text-slate-400 text-xs font-semibold uppercase">Leave Balance</div>
            <div class="text-3xl font-extrabold text-purple-400 mt-2 font-display">12 Days</div>
            <div class="text-xs text-slate-400 mt-1">Annual Allowance</div>
        </div>
    </div>

    <!-- My Active Tasks & My Payslips -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-2 glass-panel p-6 rounded-2xl space-y-4">
            <h3 class="text-lg font-bold text-white">My Active Tasks & Bugs</h3>
            <div class="space-y-3">
                @forelse($myTasks as $t)
                <div class="p-4 rounded-xl bg-slate-900/80 border border-slate-800 flex items-center justify-between">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-sm text-white">{{ $t->title }}</span>
                            <span class="text-[10px] px-2 py-0.5 rounded font-mono font-bold uppercase {{ $t->type === 'bug' ? 'bg-rose-500/20 text-rose-300 border border-rose-500/30' : 'bg-indigo-500/20 text-indigo-300' }}">{{ $t->type }}</span>
                        </div>
                        <div class="text-xs text-slate-400 mt-1">Project: {{ $t->project?->name }} | Priority: {{ strtoupper($t->priority) }}</div>
                    </div>
                    <div>
                        <span class="px-2.5 py-1 rounded-full bg-slate-800 text-slate-300 text-xs font-bold uppercase">{{ str_replace('_', ' ', $t->status) }}</span>
                    </div>
                </div>
                @empty
                <div class="text-xs text-slate-500 p-4 bg-slate-900/50 rounded-xl">No active tasks assigned in current sprint.</div>
                @endforelse
            </div>
        </div>

        <div class="glass-panel p-6 rounded-2xl space-y-4">
            <h3 class="text-lg font-bold text-white">My Monthly Payslips</h3>
            <div class="space-y-3">
                @forelse($myPayslips as $ps)
                <div class="p-3 rounded-xl bg-slate-900/80 border border-slate-800 flex items-center justify-between text-xs">
                    <div>
                        <div class="font-bold text-white">{{ DateTime::createFromFormat('!m', $ps->month)->format('F') }} {{ $ps->year }}</div>
                        <div class="text-emerald-400 font-bold">Net: ₹{{ number_format($ps->net_salary) }}</div>
                    </div>
                    <a href="{{ route('payroll.payslip', $ps->id) }}" class="px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs">View / Download</a>
                </div>
                @empty
                <div class="text-xs text-slate-500">No payslips generated yet.</div>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection
