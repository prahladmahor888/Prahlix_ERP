@extends('layouts.app', ['title' => 'Payroll Batch Details — PRAHLIX ERP', 'pageHeader' => 'Payroll Batch Breakdown'])

@section('content')
<div class="space-y-6">

    <!-- Batch Header & Workflow Action Bar -->
    <div class="glass-panel p-6 rounded-2xl flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-1 rounded-md bg-indigo-500/20 text-indigo-300 font-bold text-xs uppercase font-mono border border-indigo-500/30">
                    Status: {{ strtoupper($batch->status) }}
                </span>
                <span class="text-xs text-slate-400">Locked: {{ $batch->attendance_locked_at?->format('d M Y, H:i') }}</span>
            </div>
            <h1 class="text-2xl font-extrabold text-white mt-1">
                Payroll Cycle: {{ DateTime::createFromFormat('!m', $batch->month)->format('F') }} {{ $batch->year }}
            </h1>
            <p class="text-xs text-slate-400 mt-1">
                Gross: ₹{{ number_format($batch->total_gross) }} | Statutory Deductions: -₹{{ number_format($batch->total_deductions) }} | <span class="font-extrabold text-emerald-400">Total Net: ₹{{ number_format($batch->total_net) }}</span>
            </p>
        </div>

        <!-- Workflow Sign-off Buttons -->
        <div class="flex items-center gap-3">
            @if($batch->status === 'draft')
                <form method="POST" action="{{ route('payroll.submit-finance', $batch->id) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-500 text-white text-xs font-bold shadow-lg">
                        Submit Batch to Finance →
                    </button>
                </form>
            @elseif($batch->status === 'hr_submitted')
                <form method="POST" action="{{ route('payroll.approve-finance', $batch->id) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold shadow-lg">
                        Approve Batch (Finance Sign-off) →
                    </button>
                </form>
            @elseif($batch->status === 'finance_approved')
                <form method="POST" action="{{ route('payroll.disburse', $batch->id) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow-lg shadow-emerald-600/30">
                        Confirm Disbursed & Publish Payslips →
                    </button>
                </form>
            @elseif($batch->status === 'paid')
                <span class="px-4 py-2 rounded-xl bg-emerald-500/20 text-emerald-300 font-extrabold text-xs border border-emerald-500/30 flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Batch Disbursed on {{ $batch->paid_at?->format('d M Y') }}
                </span>
            @endif
        </div>
    </div>

    <!-- Per Employee Payslips Table -->
    <div class="glass-panel p-6 rounded-2xl space-y-4">
        <h3 class="text-lg font-bold text-white">Employee Breakdown & Payslip Line Items</h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-800/80 text-slate-400 font-semibold uppercase">
                    <tr>
                        <th class="p-3">Employee</th>
                        <th class="p-3">Worked / LWP Days</th>
                        <th class="p-3">Basic Pay</th>
                        <th class="p-3">HRA + Allow.</th>
                        <th class="p-3">Gross Salary</th>
                        <th class="p-3">PF (12%)</th>
                        <th class="p-3">TDS Tax</th>
                        <th class="p-3">LWP Ded.</th>
                        <th class="p-3">Net Salary</th>
                        <th class="p-3 text-right">Payslip</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @foreach($batch->payslips as $ps)
                    <tr class="hover:bg-slate-800/40">
                        <td class="p-3">
                            <div class="font-bold text-white">{{ $ps->user->name }}</div>
                            <div class="text-[10px] text-slate-400">{{ $ps->user->designation ?? 'Team Member' }} | {{ $ps->user->employee_id }}</div>
                        </td>
                        <td class="p-3 font-mono">
                            <span class="text-emerald-400 font-bold">{{ $ps->worked_days }}d</span> / 
                            <span class="{{ $ps->lwp_days > 0 ? 'text-rose-400 font-bold' : 'text-slate-500' }}">{{ $ps->lwp_days }}d LWP</span>
                        </td>
                        <td class="p-3">₹{{ number_format($ps->basic_pay) }}</td>
                        <td class="p-3">₹{{ number_format($ps->hra + $ps->special_allowance) }}</td>
                        <td class="p-3 font-semibold text-white">₹{{ number_format($ps->gross_salary) }}</td>
                        <td class="p-3 text-rose-400">-₹{{ number_format($ps->pf_deduction) }}</td>
                        <td class="p-3 text-rose-400">-₹{{ number_format($ps->tds_deduction) }}</td>
                        <td class="p-3 text-rose-400">-₹{{ number_format($ps->lwp_deduction) }}</td>
                        <td class="p-3 font-extrabold text-emerald-400 text-sm">₹{{ number_format($ps->net_salary) }}</td>
                        <td class="p-3 text-right">
                            <a href="{{ route('payroll.payslip', $ps->id) }}" class="px-3 py-1 rounded bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-[11px]">
                                View PDF →
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
