@extends('layouts.app', ['title' => 'Salary Management Module — PRAHLIX ERP', 'pageHeader' => 'Salary Management & CTC Structure Suite'])

@section('content')
<div class="space-y-6" x-data="{ 
    revisionModal: false, 
    bonusModal: false, 
    selectedUser: null,
    calcAnnualCtc: 1200000,
    calcBasicPercent: 45,
    calcHraPercent: 50,
    get calcMonthlyGross() { return (this.calcAnnualCtc / 12).toFixed(2); },
    get calcBasic() { return (this.calcMonthlyGross * (this.calcBasicPercent / 100)).toFixed(2); },
    get calcHra() { return (this.calcBasic * (this.calcHraPercent / 100)).toFixed(2); },
    get calcSpecial() { return Math.max(0, (this.calcMonthlyGross - parseFloat(this.calcBasic) - parseFloat(this.calcHra))).toFixed(2); },
    get calcPf() { return (this.calcBasic * 0.12).toFixed(2); },
    get calcTdsRate() { 
        if (this.calcAnnualCtc > 1200000) return 0.15;
        if (this.calcAnnualCtc > 700000) return 0.10;
        if (this.calcAnnualCtc > 500000) return 0.05;
        return 0;
    },
    get calcTds() { return (this.calcMonthlyGross * this.calcTdsRate).toFixed(2); },
    get calcNetPay() { return Math.max(0, (this.calcMonthlyGross - parseFloat(this.calcPf) - parseFloat(this.calcTds))).toFixed(2); }
}">

    <!-- Module Header -->
    <div class="glass-panel p-6 rounded-2xl border-l-4 border-emerald-500 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded bg-emerald-500/20 text-emerald-300 font-mono text-xs font-bold uppercase">Statutory Compensation Suite</span>
                <span class="text-xs text-slate-400 font-mono">PRD Section 6.2 Compliant</span>
            </div>
            <h1 class="text-2xl font-extrabold text-white mt-1">Salary Management & Compensation Engine</h1>
            <p class="text-xs text-slate-400 mt-1">Configure employee CTC structures, process appraisal increments, award bonuses/incentives, and simulate salary breakdowns.</p>
        </div>
        <div class="flex items-center gap-3">
            <button @click="bonusModal = true" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-500 hover:to-indigo-500 text-white font-bold text-xs shadow-lg shadow-purple-600/30">
                + Award Bonus / Incentive
            </button>
        </div>
    </div>

    <!-- KPI Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="glass-card p-5 rounded-2xl border-l-4 border-emerald-500 min-w-0">
            <div class="text-slate-400 text-xs font-semibold uppercase truncate">Total Monthly Outflow</div>
            <div class="text-2xl sm:text-3xl font-extrabold text-emerald-400 mt-2 font-display truncate">@compactCurrency($totalMonthlyPayrollCost)</div>
            <div class="text-xs text-slate-400 mt-1 truncate">Active Employee Payroll</div>
        </div>

        <div class="glass-card p-5 rounded-2xl border-l-4 border-indigo-500 min-w-0">
            <div class="text-slate-400 text-xs font-semibold uppercase truncate">Total Annual CTC Budget</div>
            <div class="text-2xl sm:text-3xl font-extrabold text-white mt-2 font-display truncate">@compactCurrency($totalAnnualCTC)</div>
            <div class="text-xs text-indigo-300 mt-1 truncate">Annual Compensation Commitment</div>
        </div>

        <div class="glass-card p-5 rounded-2xl border-l-4 border-purple-500 min-w-0">
            <div class="text-slate-400 text-xs font-semibold uppercase truncate">Statutory EPF Rate</div>
            <div class="text-2xl sm:text-3xl font-extrabold text-purple-400 mt-2 font-display truncate">12%</div>
            <div class="text-xs text-slate-400 mt-1 truncate">Applied on Basic Salary</div>
        </div>

        <div class="glass-card p-5 rounded-2xl border-l-4 border-amber-500 min-w-0">
            <div class="text-slate-400 text-xs font-semibold uppercase truncate">Income Tax (TDS) Slabs</div>
            <div class="text-2xl sm:text-3xl font-extrabold text-amber-400 mt-2 font-display truncate">5% - 15%</div>
            <div class="text-xs text-amber-300 mt-1 truncate">New Regime Standard Slabs</div>
        </div>
    </div>

    <!-- Live Interactive CTC Calculator -->
    <div class="glass-panel p-6 rounded-2xl space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-bold text-white">Live Salary Structure & CTC Simulator</h3>
                <p class="text-xs text-slate-400">Simulate CTC breakdown, statutory EPF, TDS deductions, and net monthly take-home pay in real-time.</p>
            </div>
            <span class="px-3 py-1 rounded-xl bg-indigo-500/20 text-indigo-300 font-mono text-xs font-bold">Interactive Calculator</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-2">
            <!-- Simulator Inputs -->
            <div class="space-y-3 text-xs bg-slate-900/80 p-4 rounded-xl border border-slate-800">
                <div>
                    <label class="block font-semibold text-slate-300 mb-1">Target Annual CTC (₹)</label>
                    <input type="number" x-model.number="calcAnnualCtc" step="50000" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-700 text-emerald-400 font-bold text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Basic Pay %</label>
                        <input type="number" x-model.number="calcBasicPercent" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-700 text-white font-bold">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">HRA % of Basic</label>
                        <input type="number" x-model.number="calcHraPercent" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-700 text-white font-bold">
                    </div>
                </div>
            </div>

            <!-- Components Breakdown -->
            <div class="grid grid-cols-2 gap-3 text-xs">
                <div class="p-3 rounded-xl bg-slate-900/80 border border-slate-800">
                    <div class="text-slate-400">Monthly Gross</div>
                    <div class="text-lg font-bold text-white mt-1">₹<span x-text="Number(calcMonthlyGross).toLocaleString('en-IN')"></span></div>
                </div>
                <div class="p-3 rounded-xl bg-slate-900/80 border border-slate-800">
                    <div class="text-slate-400">Basic Pay (<span x-text="calcBasicPercent"></span>%)</div>
                    <div class="text-lg font-bold text-indigo-400 mt-1">₹<span x-text="Number(calcBasic).toLocaleString('en-IN')"></span></div>
                </div>
                <div class="p-3 rounded-xl bg-slate-900/80 border border-slate-800">
                    <div class="text-slate-400">HRA Allowance</div>
                    <div class="text-lg font-bold text-purple-400 mt-1">₹<span x-text="Number(calcHra).toLocaleString('en-IN')"></span></div>
                </div>
                <div class="p-3 rounded-xl bg-slate-900/80 border border-slate-800">
                    <div class="text-slate-400">Special Allowance</div>
                    <div class="text-lg font-bold text-slate-200 mt-1">₹<span x-text="Number(calcSpecial).toLocaleString('en-IN')"></span></div>
                </div>
            </div>

            <!-- Deductions & Take-Home Net -->
            <div class="space-y-3 text-xs bg-slate-900/80 p-4 rounded-xl border border-slate-800 flex flex-col justify-between">
                <div class="space-y-2">
                    <div class="flex justify-between text-slate-300">
                        <span>Statutory EPF (12% of Basic):</span>
                        <span class="font-bold text-rose-400">-₹<span x-text="Number(calcPf).toLocaleString('en-IN')"></span></span>
                    </div>
                    <div class="flex justify-between text-slate-300">
                        <span>Est. Income Tax / TDS (<span x-text="calcTdsRate * 100"></span>%):</span>
                        <span class="font-bold text-amber-400">-₹<span x-text="Number(calcTds).toLocaleString('en-IN')"></span></span>
                    </div>
                </div>
                <div class="pt-3 border-t border-slate-800 flex items-center justify-between">
                    <span class="font-bold text-white text-sm">Net Monthly Take-Home:</span>
                    <span class="text-xl font-extrabold text-emerald-400 font-display">₹<span x-text="Number(calcNetPay).toLocaleString('en-IN')"></span></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Employee Salary Directory Table -->
    <div class="glass-panel p-6 rounded-2xl space-y-4">
        <h3 class="text-lg font-bold text-white">Employee Salary Directory & Structure Breakdown</h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-800/80 text-slate-400 font-semibold uppercase">
                    <tr>
                        <th class="p-3">Employee</th>
                        <th class="p-3">Designation</th>
                        <th class="p-3">Annual CTC</th>
                        <th class="p-3">Monthly Gross</th>
                        <th class="p-3">Basic Pay</th>
                        <th class="p-3">HRA</th>
                        <th class="p-3">Special Allowance</th>
                        <th class="p-3">Est. EPF (12%)</th>
                        <th class="p-3">Est. Take-Home</th>
                        <th class="p-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @foreach($users as $u)
                    @php
                        $basic = round($u->monthly_gross * ($u->basic_percent / 100), 2);
                        $hra = round($basic * ($u->hra_percent / 100), 2);
                        $special = max(0, $u->monthly_gross - ($basic + $hra));
                        $epf = round($basic * 0.12, 2);
                        $annual = $u->monthly_gross * 12;
                        $tdsRate = $annual > 1200000 ? 0.15 : ($annual > 700000 ? 0.10 : ($annual > 500000 ? 0.05 : 0));
                        $tds = round($u->monthly_gross * $tdsRate, 2);
                        $takeHome = max(0, $u->monthly_gross - ($epf + $tds));
                    @endphp
                    <tr class="hover:bg-slate-800/40">
                        <td class="p-3 font-bold text-white">
                            {{ $u->name }}
                            <div class="text-[10px] font-mono text-indigo-400">{{ $u->employee_id ?? 'PRX-00' . $u->id }}</div>
                        </td>
                        <td class="p-3 text-slate-300">{{ $u->designation }}</td>
                        <td class="p-3 font-bold text-white">₹{{ number_format($annual) }}</td>
                        <td class="p-3 font-extrabold text-emerald-400 text-sm">₹{{ number_format($u->monthly_gross) }}</td>
                        <td class="p-3 font-semibold text-indigo-300">₹{{ number_format($basic) }}</td>
                        <td class="p-3 font-semibold text-purple-300">₹{{ number_format($hra) }}</td>
                        <td class="p-3 text-slate-300">₹{{ number_format($special) }}</td>
                        <td class="p-3 font-mono text-rose-400">-₹{{ number_format($epf) }}</td>
                        <td class="p-3 font-bold text-emerald-400">₹{{ number_format($takeHome) }}</td>
                        <td class="p-3 text-right space-x-1">
                            <button @click="selectedUser = {{ $u }}; revisionModal = true" class="px-2.5 py-1 rounded bg-indigo-600/20 hover:bg-indigo-600 text-indigo-300 hover:text-white border border-indigo-500/30 text-[10px] font-bold">
                                Revise CTC
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Revisions & Bonuses Split View -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Salary Revisions History Log -->
        <div class="glass-panel p-6 rounded-2xl space-y-4">
            <h3 class="text-lg font-bold text-white">Salary Increments & Revisions Audit</h3>

            <div class="space-y-3 text-xs">
                @forelse($revisions as $rev)
                <div class="p-3.5 rounded-xl bg-slate-900/80 border border-slate-800 space-y-1">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-white">{{ $rev->user?->name }}</span>
                        <span class="text-[10px] text-slate-500 font-mono">Effective: {{ $rev->effective_date->format('d M Y') }}</span>
                    </div>
                    <div class="flex items-center gap-3 font-mono">
                        <span class="text-slate-400">Previous: ₹{{ number_format($rev->previous_gross) }}</span>
                        <span class="text-slate-500">→</span>
                        <span class="text-emerald-400 font-bold">New: ₹{{ number_format($rev->new_gross) }}</span>
                    </div>
                    <div class="text-[10px] text-slate-400">Reason: {{ $rev->reason }} | Revised By: {{ $rev->reviser?->name ?? 'Admin' }}</div>
                </div>
                @empty
                <div class="text-slate-500 text-xs p-4 text-center">No salary revisions recorded.</div>
                @endforelse
            </div>
        </div>

        <!-- Awarded Bonuses & Incentives Log -->
        <div class="glass-panel p-6 rounded-2xl space-y-4">
            <h3 class="text-lg font-bold text-white">Awarded Bonuses & Incentives Log</h3>

            <div class="space-y-3 text-xs">
                @forelse($bonuses as $bn)
                <div class="p-3.5 rounded-xl bg-slate-900/80 border border-slate-800 flex items-center justify-between">
                    <div>
                        <div class="font-bold text-white">{{ $bn->user?->name }}</div>
                        <div class="text-slate-300">{{ $bn->title }} (For Month {{ $bn->month }}/{{ $bn->year }})</div>
                    </div>
                    <div class="text-right">
                        <div class="font-extrabold text-sm {{ $bn->type === 'penalty' ? 'text-rose-400' : 'text-purple-400' }}">
                            {{ $bn->type === 'penalty' ? '-' : '+' }}₹{{ number_format($bn->amount) }}
                        </div>
                        <span class="px-2 py-0.5 rounded font-mono font-bold text-[9px] uppercase {{ $bn->type === 'penalty' ? 'bg-rose-500/20 text-rose-300' : 'bg-purple-500/20 text-purple-300' }}">
                            {{ $bn->type }}
                        </span>
                    </div>
                </div>
                @empty
                <div class="text-slate-500 text-xs p-4 text-center">No active bonus or incentive entries.</div>
                @endforelse
            </div>
        </div>

    </div>

    <!-- Revise Salary Modal -->
    <div x-show="revisionModal" x-transition class="fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-md flex items-center justify-center p-4">
        <div @click.away="revisionModal = false" class="bg-slate-900 border border-slate-800 rounded-3xl p-6 w-full max-w-lg space-y-4 shadow-2xl">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold text-white">Revise Salary Structure (Increment)</h3>
                <button @click="revisionModal = false" class="text-slate-400 hover:text-white">✕</button>
            </div>

            <template x-if="selectedUser">
                <form method="POST" :action="'/salary/update-structure/' + selectedUser.id" class="space-y-4 text-xs">
                    @csrf
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Employee Name</label>
                        <input type="text" readonly :value="selectedUser.name" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-slate-400 font-bold">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold text-slate-300 mb-1">New Monthly Gross (₹)</label>
                            <input type="number" name="monthly_gross" required :value="selectedUser.monthly_gross" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-700 text-emerald-400 font-bold">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-300 mb-1">Effective Date</label>
                            <input type="date" name="effective_date" required value="{{ date('Y-m-d') }}" onclick="this.showPicker && this.showPicker()" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-700 text-white cursor-pointer">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold text-slate-300 mb-1">Basic Pay %</label>
                            <input type="number" name="basic_percent" required :value="selectedUser.basic_percent || 45" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-700 text-white font-bold">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-300 mb-1">HRA % of Basic</label>
                            <input type="number" name="hra_percent" required :value="selectedUser.hra_percent || 50" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-700 text-white font-bold">
                        </div>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Revision Reason / Appraisal Note</label>
                        <input type="text" name="reason" placeholder="Annual Appraisal Increment 2026" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-700 text-white">
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2">
                        <button type="button" @click="revisionModal = false" class="px-4 py-2 rounded-xl bg-slate-800 text-slate-300 font-bold">Cancel</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 text-white font-bold">Save Salary Revision</button>
                    </div>
                </form>
            </template>
        </div>
    </div>

    <!-- Award Bonus Modal -->
    <div x-show="bonusModal" x-transition class="fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-md flex items-center justify-center p-4">
        <div @click.away="bonusModal = false" class="bg-slate-900 border border-slate-800 rounded-3xl p-6 w-full max-w-lg space-y-4 shadow-2xl">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold text-white">Award Bonus, Incentive or Penalty</h3>
                <button @click="bonusModal = false" class="text-slate-400 hover:text-white">✕</button>
            </div>

            <form method="POST" action="{{ route('salary.bonus.store') }}" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-semibold text-slate-300 mb-1">Select Employee</label>
                    <select name="user_id" required class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-700 text-white">
                        @foreach($users as $u)
                            <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->designation }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Target Payroll Month</label>
                        <select name="month" required class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-700 text-white">
                            @for($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ date('n') == $m ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Year</label>
                        <input type="number" name="year" required value="{{ date('Y') }}" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-700 text-white font-bold">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Entry Type</label>
                        <select name="type" required class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-700 text-white">
                            <option value="bonus">Performance Bonus</option>
                            <option value="incentive">Project Incentive</option>
                            <option value="penalty">Statutory Penalty</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Amount (₹)</label>
                        <input type="number" name="amount" required value="15000" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-700 text-purple-400 font-bold">
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-slate-300 mb-1">Title / Description</label>
                    <input type="text" name="title" required placeholder="Q1 Performance Excellence Award" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-700 text-white">
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="bonusModal = false" class="px-4 py-2 rounded-xl bg-slate-800 text-slate-300 font-bold">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-purple-600 text-white font-bold">Award Entry</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
