<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice->invoice_number }} — PRAHLIX TECHNOLOGIES</title>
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
            .invoice-box { border: 1px solid #ccc !important; box-shadow: none !important; }
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen p-8 flex flex-col items-center justify-center">

    <div class="w-full max-w-3xl flex items-center justify-between mb-4 no-print">
        <a href="{{ route('crm.index') }}" class="text-xs font-bold text-slate-400 hover:text-white flex items-center gap-1">
            ← Back to CRM & Invoices
        </a>
        <button onclick="window.print()" class="px-4 py-2 rounded-xl bg-purple-600 hover:bg-purple-500 text-white text-xs font-bold shadow-lg flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            Print / Download PDF Invoice
        </button>
    </div>

    <div class="invoice-box w-full max-w-3xl bg-slate-900 border border-slate-800 rounded-3xl p-8 shadow-2xl space-y-6 text-slate-200">
        
        <!-- Header -->
        <div class="flex items-start justify-between border-b border-slate-800 pb-6">
            <div>
                <h1 class="text-2xl font-extrabold text-white tracking-tight font-display">PRAHLIX TECHNOLOGIES PVT. LTD.</h1>
                <p class="text-xs text-slate-400 mt-1">Enterprise Software & Cloud Engineering</p>
                <p class="text-xs text-slate-400">GSTIN: 29AAACP1234F1Z5 | PAN: AAACP1234F</p>
            </div>
            <div class="text-right">
                <div class="text-xs font-bold uppercase tracking-wider text-purple-400">Tax Invoice</div>
                <div class="text-xl font-extrabold text-white font-mono mt-1">{{ $invoice->invoice_number }}</div>
                <span class="px-2.5 py-0.5 rounded bg-emerald-500/20 text-emerald-300 text-[10px] uppercase font-bold">{{ $invoice->status }}</span>
            </div>
        </div>

        <!-- Billed To Grid -->
        <div class="grid grid-cols-2 gap-4 text-xs bg-slate-950/60 p-4 rounded-2xl border border-slate-800/80">
            <div>
                <div class="text-slate-400 font-bold uppercase tracking-wider mb-1 text-[10px]">Billed To</div>
                <div class="text-white font-bold text-sm">{{ $invoice->client->company_name }}</div>
                <div class="text-slate-400 mt-1">Contact: {{ $invoice->client->contact_person ?? 'Finance Team' }}</div>
                <div class="text-slate-400">{{ $invoice->client->email ?? 'finance@client.com' }}</div>
            </div>
            <div>
                <div class="text-slate-400 font-bold uppercase tracking-wider mb-1 text-[10px]">Invoice Metadata</div>
                <div class="text-slate-400">Issue Date: <strong class="text-white font-mono">{{ $invoice->issue_date->format('d M Y') }}</strong></div>
                <div class="text-slate-400 mt-1">Payment Due Date: <strong class="text-amber-400 font-mono">{{ $invoice->due_date->format('d M Y') }}</strong></div>
                <div class="text-slate-400 mt-1">Project Milestone: <strong class="text-indigo-400">{{ $invoice->milestone?->title ?? 'Milestone Billing' }}</strong></div>
            </div>
        </div>

        <!-- Line Items Table -->
        <div class="space-y-2 text-xs">
            <div class="font-bold text-slate-300 uppercase tracking-wider border-b border-slate-800 pb-2">Description & Milestone Breakdown</div>
            <table class="w-full text-left">
                <thead class="bg-slate-950 text-slate-400 font-semibold uppercase text-[10px]">
                    <tr>
                        <th class="p-2">Item Description</th>
                        <th class="p-2 text-right">Amount (₹)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    <tr>
                        <td class="p-3">
                            <div class="font-bold text-white">{{ $invoice->milestone?->title ?? 'Software Engineering Deliverable Milestone' }}</div>
                            <div class="text-[11px] text-slate-400">Project: {{ $invoice->milestone?->project?->name ?? 'Enterprise Application' }}</div>
                        </td>
                        <td class="p-3 text-right font-mono font-bold text-white">₹{{ number_format($invoice->total_amount, 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Total Box -->
        <div class="bg-gradient-to-r from-purple-900/60 to-indigo-900/60 border border-purple-500/30 p-6 rounded-2xl flex items-center justify-between">
            <div>
                <div class="text-xs uppercase font-bold tracking-wider text-purple-300">Total Contract Invoice Amount</div>
                <div class="text-xs text-slate-300 mt-0.5">Paid: ₹{{ number_format($invoice->paid_amount, 2) }} | Pending: ₹{{ number_format($invoice->pending_amount, 2) }}</div>
            </div>
            <div class="text-right">
                <div class="text-3xl font-extrabold text-emerald-400 font-display">₹{{ number_format($invoice->total_amount, 2) }}</div>
            </div>
        </div>

        <!-- Bank Details -->
        <div class="text-xs bg-slate-950 p-4 rounded-xl border border-slate-800 space-y-1">
            <div class="font-bold text-slate-300 uppercase tracking-wider text-[10px]">Bank Remittance Instructions</div>
            <div class="text-slate-400">Account Name: <strong>PRAHLIX TECHNOLOGIES PVT LTD</strong></div>
            <div class="text-slate-400">Bank & Branch: <strong>HDFC Bank, Koramangala Branch, Bangalore</strong></div>
            <div class="text-slate-400">Account No: <strong>502000987654321</strong> | IFSC: <strong>HDFC0001234</strong></div>
        </div>

    </div>

</body>
</html>
