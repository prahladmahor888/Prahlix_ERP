<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payslip — {{ $payslip->user->name }} — {{ DateTime::createFromFormat('!m', $payslip->month)->format('F') }} {{ $payslip->year }}</title>
    <!-- Local Compiled Tailwind CSS Output & Standalone JS -->
    <link rel="stylesheet" href="{{ asset('css/output.css') }}">
    <script src="{{ asset('js/tailwind.min.js') }}"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Outfit:wght@600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; color: black !important; }
            .payslip-box { border: 1px solid #ccc !important; box-shadow: none !important; }
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen p-8 flex flex-col items-center justify-center">

    <!-- Action Bar -->
    <div class="w-full max-w-3xl flex items-center justify-between mb-4 no-print">
        <a href="{{ url()->previous() }}" class="text-xs font-bold text-slate-400 hover:text-white flex items-center gap-1">
            ← Back to Dashboard
        </a>
        <button onclick="window.print()" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold shadow-lg flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            Print / Save as PDF
        </button>
    </div>

    <!-- Branded Payslip Box -->
    <div class="payslip-box w-full max-w-3xl bg-slate-900 border border-slate-800 rounded-3xl p-8 shadow-2xl space-y-6 text-slate-200">
        
        <!-- Header -->
        <div class="flex items-start justify-between border-b border-slate-800 pb-6">
            <div>
                <h1 class="text-2xl font-extrabold text-white tracking-tight font-display">PRAHLIX TECHNOLOGIES PVT. LTD.</h1>
                <p class="text-xs text-slate-400 mt-1">Regd Office: Tech Park, Tower B, Bangalore, India</p>
                <p class="text-xs text-slate-400">PAN: AAACP1234F | PF Reg: BLR/1298374</p>
            </div>
            <div class="text-right">
                <div class="text-xs font-bold uppercase tracking-wider text-indigo-400">Salary Payslip</div>
                <div class="text-lg font-extrabold text-white mt-1">{{ DateTime::createFromFormat('!m', $payslip->month)->format('F') }} {{ $payslip->year }}</div>
                <span class="px-2.5 py-0.5 rounded bg-emerald-500/20 text-emerald-300 text-[10px] uppercase font-bold">CONFIDENTIAL</span>
            </div>
        </div>

        <!-- Employee & Attendance Info Grid -->
        <div class="grid grid-cols-2 gap-4 text-xs bg-slate-950/60 p-4 rounded-2xl border border-slate-800/80">
            <div>
                <div class="text-slate-400">Employee Name: <strong class="text-white">{{ $payslip->user->name }}</strong></div>
                <div class="text-slate-400 mt-1">Employee ID: <strong class="text-white">{{ $payslip->user->employee_id ?? 'PRX-001' }}</strong></div>
                <div class="text-slate-400 mt-1">Designation: <strong class="text-white">{{ $payslip->user->designation ?? 'Software Engineer' }}</strong></div>
                <div class="text-slate-400 mt-1">Department: <strong class="text-white">{{ $payslip->user->department ?? 'Engineering' }}</strong></div>
            </div>
            <div>
                <div class="text-slate-400">Bank Account: <strong class="text-white">{{ $payslip->user->bank_account_no ?? 'XXXX-XXXX-9876' }}</strong></div>
                <div class="text-slate-400 mt-1">PF Account No: <strong class="text-white">{{ $payslip->user->pf_account_no ?? 'PF-PRX-9921' }}</strong></div>
                <div class="text-slate-400 mt-1">Total Days in Month: <strong class="text-white">{{ $payslip->total_days_in_month }}</strong></div>
                <div class="text-slate-400 mt-1">Worked Days / LWP: <strong class="text-emerald-400">{{ $payslip->worked_days }} Days</strong> / <strong class="text-rose-400">{{ $payslip->lwp_days }} LWP</strong></div>
            </div>
        </div>

        <!-- Earnings & Deductions Tables -->
        <div class="grid grid-cols-2 gap-6 text-xs">
            <!-- Earnings -->
            <div class="space-y-2">
                <div class="font-bold text-slate-300 uppercase tracking-wider border-b border-slate-800 pb-2">Earnings</div>
                <div class="flex justify-between py-1 border-b border-slate-800/40">
                    <span>Basic Pay (45%)</span>
                    <span class="font-mono text-white">₹{{ number_format($payslip->basic_pay, 2) }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-800/40">
                    <span>House Rent Allowance (HRA)</span>
                    <span class="font-mono text-white">₹{{ number_format($payslip->hra, 2) }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-800/40">
                    <span>Special Allowance</span>
                    <span class="font-mono text-white">₹{{ number_format($payslip->special_allowance, 2) }}</span>
                </div>
                @if($payslip->bonus > 0)
                <div class="flex justify-between py-1 border-b border-slate-800/40">
                    <span>Bonus / Incentive Payout</span>
                    <span class="font-mono text-emerald-400 font-bold">₹{{ number_format($payslip->bonus, 2) }}</span>
                </div>
                @endif
                <div class="flex justify-between font-bold text-white pt-2 border-t border-slate-700">
                    <span>Total Gross Earnings</span>
                    <span class="font-mono text-emerald-400">₹{{ number_format($payslip->gross_salary + $payslip->bonus, 2) }}</span>
                </div>
            </div>

            <!-- Deductions -->
            <div class="space-y-2">
                <div class="font-bold text-slate-300 uppercase tracking-wider border-b border-slate-800 pb-2">Deductions</div>
                <div class="flex justify-between py-1 border-b border-slate-800/40">
                    <span>Provident Fund (PF @ 12%)</span>
                    <span class="font-mono text-rose-400">₹{{ number_format($payslip->pf_deduction, 2) }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-800/40">
                    <span>Income Tax (TDS Withheld)</span>
                    <span class="font-mono text-rose-400">₹{{ number_format($payslip->tds_deduction, 2) }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-800/40">
                    <span>Leave Without Pay (LWP)</span>
                    <span class="font-mono text-rose-400">₹{{ number_format($payslip->lwp_deduction, 2) }}</span>
                </div>
                <div class="flex justify-between font-bold text-white pt-2 border-t border-slate-700">
                    <span>Total Deductions</span>
                    <span class="font-mono text-rose-400">₹{{ number_format($payslip->total_deductions, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Net Payable Summary Footer -->
        <div class="bg-gradient-to-r from-indigo-900/60 to-purple-900/60 border border-indigo-500/30 p-6 rounded-2xl flex items-center justify-between">
            <div>
                <div class="text-xs uppercase font-bold tracking-wider text-indigo-300">Net Payable Amount</div>
                <div class="text-xs text-slate-300 mt-0.5">Disbursed directly via bank transfer</div>
            </div>
            <div class="text-right">
                <div class="text-3xl font-extrabold text-emerald-400 font-display">₹{{ number_format($payslip->net_salary, 2) }}</div>
            </div>
        </div>

        <!-- System Footnote -->
        <div class="text-[10px] text-slate-500 text-center pt-4 border-t border-slate-800">
            This is a system-generated payslip produced by PRAHLIX ERP. Statutory TDS and EPF calculated automatically per Attendance Lock snapshot {{ $payslip->snapshot_json['locked_at'] ?? '' }}.
        </div>

    </div>

</body>
</html>
