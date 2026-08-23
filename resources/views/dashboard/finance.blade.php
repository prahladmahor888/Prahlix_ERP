@extends('layouts.app', ['title' => 'Finance & Accounts — PRAHLIX ERP', 'pageHeader' => 'Finance & Accounts Ledger Command'])

@section('content')
<div class="space-y-6">

    <div class="glass-panel p-6 rounded-2xl border-l-4 border-green-500 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-1 rounded-md bg-green-500/20 text-green-300 font-bold text-xs uppercase border border-green-500/30">Tier 4 — Finance Leadership</span>
                <span class="text-xs text-slate-400 font-mono">Scope: Payroll Disbursal, Invoicing & AR Aging</span>
            </div>
            <h1 class="text-2xl font-extrabold text-white mt-2">Finance & Accounts Command</h1>
            <p class="text-sm text-slate-400">Review monthly payroll batches, manage client payment ledgers, and track cloud infrastructure costs.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('payroll.index') }}" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold shadow-lg shadow-emerald-600/30">
                Payroll Approval Hub
            </a>
            <a href="{{ route('crm.index') }}" class="px-4 py-2 rounded-xl bg-purple-600 hover:bg-purple-500 text-white text-xs font-semibold shadow-lg shadow-purple-600/30">
                Invoices & Ledger
            </a>
        </div>
    </div>

    <!-- AR Aging Summary Widgets -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="glass-card p-4 rounded-2xl border-l-4 border-emerald-500">
            <div class="text-slate-400 text-xs font-semibold uppercase">0 - 30 Days</div>
            <div class="text-2xl font-extrabold text-emerald-400 mt-2">₹{{ number_format($arAging['0_30']) }}</div>
            <div class="text-[10px] text-slate-400 mt-1">Current Due</div>
        </div>

        <div class="glass-card p-4 rounded-2xl border-l-4 border-indigo-500">
            <div class="text-slate-400 text-xs font-semibold uppercase">31 - 60 Days</div>
            <div class="text-2xl font-extrabold text-indigo-400 mt-2">₹{{ number_format($arAging['31_60']) }}</div>
            <div class="text-[10px] text-slate-400 mt-1">Mild Aging</div>
        </div>

        <div class="glass-card p-4 rounded-2xl border-l-4 border-amber-500">
            <div class="text-slate-400 text-xs font-semibold uppercase">61 - 90 Days</div>
            <div class="text-2xl font-extrabold text-amber-400 mt-2">₹{{ number_format($arAging['61_90']) }}</div>
            <div class="text-[10px] text-slate-400 mt-1">Follow-up Required</div>
        </div>

        <div class="glass-card p-4 rounded-2xl border-l-4 border-rose-500">
            <div class="text-slate-400 text-xs font-semibold uppercase">90+ Days</div>
            <div class="text-2xl font-extrabold text-rose-400 mt-2">₹{{ number_format($arAging['90_plus']) }}</div>
            <div class="text-[10px] text-slate-400 mt-1">Critical Overdue</div>
        </div>

        <div class="glass-card p-4 rounded-2xl border-l-4 border-purple-500">
            <div class="text-slate-400 text-xs font-semibold uppercase">Total Pending AR</div>
            <div class="text-2xl font-extrabold text-white mt-2">₹{{ number_format($arAging['total_pending']) }}</div>
            <div class="text-[10px] text-purple-300 mt-1">Outstanding Balance</div>
        </div>
    </div>

    <!-- Payroll Approval Queue & Recurring Server Expenses -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-2 glass-panel p-6 rounded-2xl space-y-4">
            <h3 class="text-lg font-bold text-white">Payroll Batches Awaiting Finance Approval</h3>
            <div class="space-y-3">
                @forelse($pendingPayrollBatches as $batch)
                <div class="p-4 rounded-xl bg-slate-900/80 border border-slate-800 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <div class="font-bold text-base text-white">{{ DateTime::createFromFormat('!m', $batch->month)->format('F') }} {{ $batch->year }} Payroll</div>
                        <div class="text-xs text-slate-400 mt-1">
                            Gross: ₹{{ number_format($batch->total_gross) }} | Deductions: -₹{{ number_format($batch->total_deductions) }} | <span class="font-bold text-emerald-400">Net Payable: ₹{{ number_format($batch->total_net) }}</span>
                        </div>
                        <div class="text-[11px] text-indigo-300 mt-1 font-mono">Status: {{ strtoupper($batch->status) }}</div>
                    </div>
                    <div class="flex items-center gap-2">
                        @if($batch->status === 'hr_submitted')
                            <form method="POST" action="{{ route('payroll.approve-finance', $batch->id) }}">
                                @csrf
                                <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs shadow-md">Approve Batch</button>
                            </form>
                        @elseif($batch->status === 'finance_approved')
                            <form method="POST" action="{{ route('payroll.disburse', $batch->id) }}">
                                @csrf
                                <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-md">Mark Disbursed & Publish</button>
                            </form>
                        @else
                            <a href="{{ route('payroll.show', $batch->id) }}" class="px-3 py-1.5 rounded-lg bg-slate-800 text-slate-300 text-xs font-semibold">Inspect Batch →</a>
                        @endif
                    </div>
                </div>
                @empty
                <div class="text-xs text-slate-500 p-4 bg-slate-900/50 rounded-xl border border-slate-800">No payroll batches currently pending Finance approval.</div>
                @endforelse
            </div>
        </div>

        <div class="glass-panel p-6 rounded-2xl space-y-4">
            <h3 class="text-lg font-bold text-white">Recurring Infrastructure Expenses</h3>
            <div class="space-y-3">
                @forelse($recurringExpenses as $exp)
                <div class="p-3 rounded-xl bg-slate-900/80 border border-slate-800 flex items-center justify-between text-xs">
                    <div>
                        <div class="font-bold text-white">{{ $exp->title }}</div>
                        <div class="text-slate-400">Due: {{ $exp->next_due_date->format('d M Y') }} ({{ $exp->billing_cycle }})</div>
                    </div>
                    <div class="font-bold text-amber-400">₹{{ number_format($exp->amount) }}</div>
                </div>
                @empty
                <div class="text-xs text-slate-500">No active recurring expenses recorded.</div>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection
