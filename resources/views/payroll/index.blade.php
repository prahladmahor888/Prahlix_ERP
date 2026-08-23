@extends('layouts.app', ['title' => 'Payroll Cycles — PRAHLIX ERP', 'pageHeader' => 'Payroll & Salary Engine'])

@section('content')
<div class="space-y-6">

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 glass-panel p-6 rounded-2xl">
        <div>
            <h1 class="text-2xl font-extrabold text-white">Payroll Cycle Ledger</h1>
            <p class="text-xs text-slate-400">Statutory TDS & PF compliance, Attendance Lock state machine, and payslip generation.</p>
        </div>

        @if(in_array(session('active_role'), ['hr_manager', 'ceo', 'chairman']))
        <form method="POST" action="{{ route('payroll.generate-draft') }}" class="flex items-center gap-2">
            @csrf
            <input type="hidden" name="month" value="{{ date('n') }}">
            <input type="hidden" name="year" value="2026">
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs shadow-lg shadow-indigo-600/30">
                + Lock & Run Current Month Payroll
            </button>
        </form>
        @endif
    </div>

    <!-- Payroll Cycles Table -->
    <div class="glass-panel p-6 rounded-2xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-800/80 text-slate-400 font-semibold uppercase">
                    <tr>
                        <th class="p-3">Payroll Cycle</th>
                        <th class="p-3">Attendance Lock Date</th>
                        <th class="p-3">Total Gross</th>
                        <th class="p-3">Statutory Deductions</th>
                        <th class="p-3">Net Disbursed</th>
                        <th class="p-3">Status</th>
                        <th class="p-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse($batches as $batch)
                    <tr class="hover:bg-slate-800/40">
                        <td class="p-3 font-bold text-white text-sm">
                            {{ DateTime::createFromFormat('!m', $batch->month)->format('F') }} {{ $batch->year }}
                        </td>
                        <td class="p-3 text-slate-400">{{ $batch->attendance_locked_at ? $batch->attendance_locked_at->format('d M Y, H:i') : 'Pending Lock' }}</td>
                        <td class="p-3 font-semibold text-white">₹{{ number_format($batch->total_gross) }}</td>
                        <td class="p-3 text-rose-400 font-semibold">-₹{{ number_format($batch->total_deductions) }}</td>
                        <td class="p-3 font-extrabold text-emerald-400">₹{{ number_format($batch->total_net) }}</td>
                        <td class="p-3">
                            @if($batch->status === 'paid')
                                <span class="px-2.5 py-1 rounded-full bg-emerald-500/20 text-emerald-300 font-bold uppercase text-[10px] border border-emerald-500/30">Disbursed</span>
                            @elseif($batch->status === 'finance_approved')
                                <span class="px-2.5 py-1 rounded-full bg-indigo-500/20 text-indigo-300 font-bold uppercase text-[10px] border border-indigo-500/30">Finance Approved</span>
                            @elseif($batch->status === 'hr_submitted')
                                <span class="px-2.5 py-1 rounded-full bg-amber-500/20 text-amber-300 font-bold uppercase text-[10px] border border-amber-500/30">HR Submitted</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full bg-slate-800 text-slate-300 font-bold uppercase text-[10px]">Draft Batch</span>
                            @endif
                        </td>
                        <td class="p-3 text-right">
                            <a href="{{ route('payroll.show', $batch->id) }}" class="px-3 py-1.5 rounded-lg bg-indigo-600/30 hover:bg-indigo-600 text-indigo-300 hover:text-white font-bold text-xs">
                                View Payslips →
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="p-4 text-center text-slate-500">No payroll cycles created yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
