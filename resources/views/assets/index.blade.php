@extends('layouts.app', ['title' => 'IT Assets & Cloud — PRAHLIX ERP', 'pageHeader' => 'IT Infrastructure & Asset Registry'])

@section('content')
<div class="space-y-6" x-data="{ createAssetModal: false, createExpenseModal: false }">

    <!-- Header Actions -->
    <div class="glass-panel p-6 rounded-2xl flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-white">Hardware Registry & Cloud Expenses</h1>
            <p class="text-xs text-slate-400">Track serial numbers, MAC addresses, asset holder histories, and recurring cloud subscriptions.</p>
        </div>
        <div class="flex items-center gap-3">
            <button @click="createExpenseModal = true" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs border border-slate-700">
                + Add Cloud Expense
            </button>
            <button @click="createAssetModal = true" class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-500 text-white font-bold text-xs shadow-lg shadow-amber-600/30">
                + Register Hardware Asset
            </button>
        </div>
    </div>

    <!-- Hardware Assets Grid / Table -->
    <div class="glass-panel p-6 rounded-2xl space-y-4">
        <h3 class="text-lg font-bold text-white">Hardware Asset Registry</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-800/80 text-slate-400 font-semibold uppercase">
                    <tr>
                        <th class="p-3">Asset Tag</th>
                        <th class="p-3">Item Name</th>
                        <th class="p-3">Category</th>
                        <th class="p-3">Serial Number</th>
                        <th class="p-3">MAC Address</th>
                        <th class="p-3">Assigned Employee</th>
                        <th class="p-3">Condition</th>
                        <th class="p-3 text-right">Reassign</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @foreach($assets as $ast)
                    <tr class="hover:bg-slate-800/40">
                        <td class="p-3 font-mono font-bold text-amber-400">{{ $ast->asset_tag }}</td>
                        <td class="p-3 font-bold text-white">{{ $ast->name }}</td>
                        <td class="p-3 capitalize">{{ $ast->category }}</td>
                        <td class="p-3 font-mono text-slate-400">{{ $ast->serial_number ?? 'N/A' }}</td>
                        <td class="p-3 font-mono text-slate-400">{{ $ast->mac_address ?? 'N/A' }}</td>
                        <td class="p-3">
                            @if($ast->currentAssignee)
                                <span class="font-bold text-emerald-400">{{ $ast->currentAssignee->name }}</span>
                            @else
                                <span class="text-slate-500 italic">Inventory Pool</span>
                            @endif
                        </td>
                        <td class="p-3">
                            <span class="px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300 font-bold uppercase text-[10px]">{{ $ast->condition }}</span>
                        </td>
                        <td class="p-3 text-right">
                            <form method="POST" action="{{ route('assets.assign', $ast->id) }}" class="inline-flex items-center gap-1">
                                @csrf
                                <select name="user_id" onchange="this.form.submit()" class="px-2 py-1 rounded bg-slate-900 border border-slate-700 text-[11px] text-white">
                                    <option value="">Unassign (Pool)</option>
                                    @foreach($employees as $emp)
                                        <option value="{{ $emp->id }}" {{ $ast->current_assignee_id == $emp->id ? 'selected' : '' }}>{{ $emp->name }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recurring Infrastructure Expenses Table -->
    <div class="glass-panel p-6 rounded-2xl space-y-4">
        <h3 class="text-lg font-bold text-white">Recurring Infrastructure Expenses (Servers, Domains, SaaS)</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-800/80 text-slate-400 font-semibold uppercase">
                    <tr>
                        <th class="p-3">Title / Vendor</th>
                        <th class="p-3">Category</th>
                        <th class="p-3">Cycle</th>
                        <th class="p-3">Amount</th>
                        <th class="p-3">Next Due Date</th>
                        <th class="p-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @foreach($recurringExpenses as $exp)
                    <tr class="hover:bg-slate-800/40">
                        <td class="p-3 font-bold text-white">{{ $exp->title }} <span class="text-slate-400 font-normal">({{ $exp->vendor ?? 'Cloud Vendor' }})</span></td>
                        <td class="p-3 uppercase font-mono text-indigo-400">{{ $exp->category }}</td>
                        <td class="p-3 capitalize">{{ $exp->billing_cycle }}</td>
                        <td class="p-3 font-extrabold text-amber-400">₹{{ number_format($exp->amount) }}</td>
                        <td class="p-3 text-slate-300 font-mono">{{ $exp->next_due_date->format('d M Y') }}</td>
                        <td class="p-3"><span class="px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300 font-bold uppercase text-[10px]">Active</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Create Asset Modal -->
    <div x-show="createAssetModal" x-transition class="fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-md flex items-center justify-center p-4">
        <div @click.away="createAssetModal = false" class="bg-slate-900 border border-slate-800 rounded-3xl p-6 w-full max-w-lg space-y-4 shadow-2xl">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold text-white">Register Hardware Asset</h3>
                <button @click="createAssetModal = false" class="text-slate-400 hover:text-white">✕</button>
            </div>
            <form method="POST" action="{{ route('assets.store') }}" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-semibold text-slate-300 mb-1">Asset Name</label>
                    <input type="text" name="name" required placeholder="MacBook Pro M3 Max" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-white">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Serial Number</label>
                        <input type="text" name="serial_number" placeholder="C02G1234MD6R" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-white">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">MAC Address</label>
                        <input type="text" name="mac_address" placeholder="00:1A:2B:3C:4D:5E" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-white">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Category</label>
                        <select name="category" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-white">
                            <option value="laptop">Laptop</option>
                            <option value="desktop">Desktop</option>
                            <option value="monitor">Monitor</option>
                            <option value="mobile">Mobile / Tablet</option>
                            <option value="peripheral">Peripheral</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Assign Employee</label>
                        <select name="current_assignee_id" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-white">
                            <option value="">Inventory Pool</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="createAssetModal = false" class="px-4 py-2 rounded-xl bg-slate-800 text-slate-300 font-bold">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-amber-600 text-white font-bold">Register Asset</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
