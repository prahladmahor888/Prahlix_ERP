@extends('layouts.app', ['title' => 'CRM & Invoices — PRAHLIX ERP', 'pageHeader' => 'CRM Pipeline & Client Invoicing Ledger'])

@section('content')
<div class="space-y-6" x-data="{ createLeadModal: false, recordPaymentModal: false, selectedInvoice: null }">

    <!-- Header Actions -->
    <div class="glass-panel p-6 rounded-2xl flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-white">CRM & Client Lifecycle Ledger</h1>
            <p class="text-xs text-slate-400">Track client deals from initial lead stage to milestone-based automated invoicing and payment logging.</p>
        </div>
        <button @click="createLeadModal = true" class="px-4 py-2 rounded-xl bg-purple-600 hover:bg-purple-500 text-white font-bold text-xs shadow-lg shadow-purple-600/30">
            + New CRM Lead
        </button>
    </div>

    <!-- AR Aging Summary Widget -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="glass-card p-4 rounded-2xl border-l-4 border-emerald-500">
            <div class="text-slate-400 text-xs font-semibold uppercase">0 - 30 Days</div>
            <div class="text-xl font-extrabold text-emerald-400 mt-1">₹{{ number_format($arAging['0_30']) }}</div>
        </div>
        <div class="glass-card p-4 rounded-2xl border-l-4 border-indigo-500">
            <div class="text-slate-400 text-xs font-semibold uppercase">31 - 60 Days</div>
            <div class="text-xl font-extrabold text-indigo-400 mt-1">₹{{ number_format($arAging['31_60']) }}</div>
        </div>
        <div class="glass-card p-4 rounded-2xl border-l-4 border-amber-500">
            <div class="text-slate-400 text-xs font-semibold uppercase">61 - 90 Days</div>
            <div class="text-xl font-extrabold text-amber-400 mt-1">₹{{ number_format($arAging['61_90']) }}</div>
        </div>
        <div class="glass-card p-4 rounded-2xl border-l-4 border-rose-500">
            <div class="text-slate-400 text-xs font-semibold uppercase">90+ Days</div>
            <div class="text-xl font-extrabold text-rose-400 mt-1">₹{{ number_format($arAging['90_plus']) }}</div>
        </div>
        <div class="glass-card p-4 rounded-2xl border-l-4 border-purple-500">
            <div class="text-slate-400 text-xs font-semibold uppercase">Total AR Pending</div>
            <div class="text-xl font-extrabold text-white mt-1">₹{{ number_format($arAging['total_pending']) }}</div>
        </div>
    </div>

    <!-- Lead Pipeline Grid -->
    <div class="glass-panel p-6 rounded-2xl space-y-4">
        <h3 class="text-lg font-bold text-white">Lead Pipeline Stages</h3>
        <div class="grid grid-cols-1 md:grid-cols-6 gap-3">
            @foreach(['new' => 'New', 'contacted' => 'Contacted', 'proposal' => 'Proposal', 'negotiation' => 'Negotiation', 'won' => 'Won Deal', 'lost' => 'Lost'] as $stageKey => $stageLabel)
            <div class="glass-card p-3 rounded-xl space-y-2 border border-slate-800">
                <div class="flex items-center justify-between pb-2 border-b border-slate-800">
                    <span class="text-[10px] font-bold uppercase text-slate-300">{{ $stageLabel }}</span>
                    <span class="text-[10px] font-mono px-1.5 py-0.5 rounded bg-slate-800 text-slate-400">
                        {{ $leads->where('pipeline_stage', $stageKey)->count() }}
                    </span>
                </div>

                <div class="space-y-2">
                    @foreach($leads->where('pipeline_stage', $stageKey) as $ld)
                    <div class="p-2.5 rounded-lg bg-slate-900 border border-slate-800 text-xs space-y-1">
                        <div class="font-bold text-white">{{ $ld->title }}</div>
                        <div class="text-[10px] text-slate-400">{{ $ld->client?->company_name ?? 'Client' }}</div>
                        <div class="font-extrabold text-emerald-400 text-[11px]">₹{{ number_format($ld->deal_value) }}</div>

                        <!-- Shift stage form -->
                        <form method="POST" action="{{ route('crm.lead.stage', $ld->id) }}" class="pt-1">
                            @csrf
                            <select name="pipeline_stage" onchange="this.form.submit()" class="w-full text-[10px] bg-slate-950 border border-slate-800 rounded px-1 py-0.5 text-slate-300">
                                @foreach(['new', 'contacted', 'proposal', 'negotiation', 'won', 'lost'] as $st)
                                    <option value="{{ $st }}" {{ $ld->pipeline_stage === $st ? 'selected' : '' }}>Move to: {{ strtoupper($st) }}</option>
                                @endforeach
                            </select>
                        </form>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Client Invoices Table -->
    <div class="glass-panel p-6 rounded-2xl space-y-4">
        <h3 class="text-lg font-bold text-white">Client Invoices & Payment Ledger</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-800/80 text-slate-400 font-semibold uppercase">
                    <tr>
                        <th class="p-3">Invoice #</th>
                        <th class="p-3">Client</th>
                        <th class="p-3">Issue / Due Date</th>
                        <th class="p-3">Total Amount</th>
                        <th class="p-3">Paid Amount</th>
                        <th class="p-3">Pending</th>
                        <th class="p-3">Status</th>
                        <th class="p-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @foreach($invoices as $inv)
                    <tr class="hover:bg-slate-800/40">
                        <td class="p-3 font-mono font-bold text-indigo-400">{{ $inv->invoice_number }}</td>
                        <td class="p-3 font-bold text-white">{{ $inv->client->company_name }}</td>
                        <td class="p-3 text-slate-400">{{ $inv->issue_date->format('d M') }} / <span class="text-amber-400 font-mono">{{ $inv->due_date->format('d M Y') }}</span></td>
                        <td class="p-3 font-bold text-white">₹{{ number_format($inv->total_amount) }}</td>
                        <td class="p-3 text-emerald-400 font-bold">₹{{ number_format($inv->paid_amount) }}</td>
                        <td class="p-3 font-extrabold text-rose-400">₹{{ number_format($inv->pending_amount) }}</td>
                        <td class="p-3">
                            @if($inv->status === 'paid')
                                <span class="px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300 font-bold uppercase text-[10px]">Paid</span>
                            @elseif($inv->status === 'partially_paid')
                                <span class="px-2 py-0.5 rounded bg-indigo-500/20 text-indigo-300 font-bold uppercase text-[10px]">Partial</span>
                            @else
                                <span class="px-2 py-0.5 rounded bg-amber-500/20 text-amber-300 font-bold uppercase text-[10px]">Sent</span>
                            @endif
                        </td>
                        <td class="p-3 text-right space-x-1">
                            <a href="{{ route('crm.invoice.show', $inv->id) }}" class="px-2.5 py-1 rounded bg-indigo-600 text-white font-bold text-[10px]">
                                View PDF
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Create Lead Modal -->
    <div x-show="createLeadModal" x-transition class="fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-md flex items-center justify-center p-4">
        <div @click.away="createLeadModal = false" class="bg-slate-900 border border-slate-800 rounded-3xl p-6 w-full max-w-lg space-y-4 shadow-2xl">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold text-white">New Client Lead Entry</h3>
                <button @click="createLeadModal = false" class="text-slate-400 hover:text-white">✕</button>
            </div>
            <form method="POST" action="{{ route('crm.lead.store') }}" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-semibold text-slate-300 mb-1">Deal Title</label>
                    <input type="text" name="title" required placeholder="e.g. Enterprise ERP License Contract" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-white">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Select Client</label>
                        <select name="client_id" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-white">
                            @foreach($clients as $c)
                                <option value="{{ $c->id }}">{{ $c->company_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Estimated Deal Value (₹)</label>
                        <input type="number" name="deal_value" required placeholder="500000" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-white">
                    </div>
                </div>
                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="createLeadModal = false" class="px-4 py-2 rounded-xl bg-slate-800 text-slate-300 font-bold">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-purple-600 text-white font-bold">Create Lead</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
