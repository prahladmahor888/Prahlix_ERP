@extends('layouts.app', ['title' => 'CEO Executive Suite — PRAHLIX ERP', 'pageHeader' => 'CEO Executive Operations'])

@section('content')
<div class="space-y-6">

    <!-- CEO Executive Header -->
    <div class="glass-panel p-6 rounded-2xl border-l-4 border-purple-500 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-1 rounded-md bg-purple-500/20 text-purple-300 font-bold text-xs uppercase border border-purple-500/30">Tier 2 — Executive Command</span>
                <span class="text-xs text-slate-400 font-mono">Full Company P&L & Cross-Module Visibility</span>
            </div>
            <h1 class="text-2xl font-extrabold text-white mt-2">Executive Business Operations</h1>
            <p class="text-sm text-slate-400">Complete control of revenue, departmental expenditures, payroll approval oversight, and lead pipelines.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('payroll.index') }}" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-xs transition-all shadow-lg shadow-indigo-600/30">
                Review Payroll Batches
            </a>
            <a href="{{ route('crm.index') }}" class="px-4 py-2 rounded-xl bg-purple-600 hover:bg-purple-500 text-white font-semibold text-xs transition-all shadow-lg shadow-purple-600/30">
                CRM Pipeline
            </a>
        </div>
    </div>

    <!-- CEO KPI Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="glass-card p-5 rounded-2xl min-w-0">
            <div class="text-slate-400 text-xs font-semibold uppercase truncate">Total Headcount</div>
            <div class="text-2xl sm:text-3xl font-extrabold text-white mt-2 font-display truncate">{{ $totalHeadcount }} Employees</div>
            <div class="text-xs text-indigo-400 mt-2 font-medium truncate">Fully Scoped in RBAC</div>
        </div>

        <div class="glass-card p-5 rounded-2xl min-w-0">
            <div class="text-slate-400 text-xs font-semibold uppercase truncate">Latest Monthly Payroll</div>
            <div class="text-2xl sm:text-3xl font-extrabold text-white mt-2 font-display truncate">@compactCurrency($monthlyPayrollCost)</div>
            <div class="text-xs text-emerald-400 mt-2 font-medium truncate">Statutory TDS & PF Deducted</div>
        </div>

        <div class="glass-card p-5 rounded-2xl min-w-0">
            <div class="text-slate-400 text-xs font-semibold uppercase truncate">Total Revenue Invoiced</div>
            <div class="text-2xl sm:text-3xl font-extrabold text-emerald-400 mt-2 font-display truncate">@compactCurrency($totalRevenue)</div>
            <div class="text-xs text-purple-400 mt-2 font-medium truncate">Milestone Billing Engine</div>
        </div>

        <div class="glass-card p-5 rounded-2xl min-w-0">
            <div class="text-slate-400 text-xs font-semibold uppercase truncate">Pending AR Ledger</div>
            <div class="text-2xl sm:text-3xl font-extrabold text-amber-400 mt-2 font-display truncate">@compactCurrency($pendingInvoicesTotal)</div>
            <div class="text-xs text-amber-300/80 mt-2 truncate">Active Client Invoices</div>
        </div>
    </div>

    <!-- CEO Departmental P&L & Recent Payroll Sign-off Table -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Payroll Batches Oversight -->
        <div class="lg:col-span-2 glass-panel p-6 rounded-2xl space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold text-white">Monthly Payroll Approval Tracking</h3>
                <a href="{{ route('payroll.index') }}" class="text-xs text-indigo-400 hover:text-indigo-300 font-semibold">View All Batches →</a>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="bg-slate-800/80 text-slate-400 font-semibold uppercase">
                        <tr>
                            <th class="p-3">Cycle</th>
                            <th class="p-3">Gross Salary</th>
                            <th class="p-3">Deductions (TDS/PF/LWP)</th>
                            <th class="p-3">Net Disbursed</th>
                            <th class="p-3">Workflow Status</th>
                            <th class="p-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @forelse($recentBatches as $batch)
                        <tr class="hover:bg-slate-800/40">
                            <td class="p-3 font-bold text-white">{{ DateTime::createFromFormat('!m', $batch->month)->format('F') }} {{ $batch->year }}</td>
                            <td class="p-3">₹{{ number_format($batch->total_gross) }}</td>
                            <td class="p-3 text-rose-400">-₹{{ number_format($batch->total_deductions) }}</td>
                            <td class="p-3 font-bold text-emerald-400">₹{{ number_format($batch->total_net) }}</td>
                            <td class="p-3">
                                @if($batch->status === 'paid')
                                    <span class="px-2.5 py-1 rounded-full bg-emerald-500/20 text-emerald-300 font-bold uppercase text-[10px]">Disbursed</span>
                                @elseif($batch->status === 'finance_approved')
                                    <span class="px-2.5 py-1 rounded-full bg-indigo-500/20 text-indigo-300 font-bold uppercase text-[10px]">Finance Approved</span>
                                @elseif($batch->status === 'hr_submitted')
                                    <span class="px-2.5 py-1 rounded-full bg-amber-500/20 text-amber-300 font-bold uppercase text-[10px]">HR Submitted</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full bg-slate-700 text-slate-300 font-bold uppercase text-[10px]">Draft</span>
                                @endif
                            </td>
                            <td class="p-3 text-right">
                                <a href="{{ route('payroll.show', $batch->id) }}" class="text-indigo-400 hover:text-indigo-300 font-semibold">Inspect →</a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="p-4 text-center text-slate-500">No payroll cycles created yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Active Projects Summary -->
        <div class="glass-panel p-6 rounded-2xl space-y-4">
            <h3 class="text-lg font-bold text-white">Active Enterprise Projects</h3>
            <div class="space-y-3">
                @forelse($projects as $prj)
                <div class="p-3 rounded-xl bg-slate-900/80 border border-slate-800 space-y-1">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-sm text-white">{{ $prj->name }}</span>
                        <span class="text-[10px] px-2 py-0.5 rounded bg-indigo-900/60 text-indigo-300 font-mono">{{ $prj->code }}</span>
                    </div>
                    <div class="text-xs text-slate-400">Client: {{ $prj->client?->company_name ?? 'Internal' }}</div>
                    <div class="flex items-center justify-between text-xs text-emerald-400 font-semibold pt-1">
                        <span>Budget: ₹{{ number_format($prj->budget) }}</span>
                        <a href="{{ route('projects.show', $prj->id) }}" class="text-indigo-400 hover:underline">View Board</a>
                    </div>
                </div>
                @empty
                <div class="text-xs text-slate-500">No active projects.</div>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection
