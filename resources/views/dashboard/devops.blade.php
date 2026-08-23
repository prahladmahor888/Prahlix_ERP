@extends('layouts.app', ['title' => 'DevOps Asset Hub — PRAHLIX ERP', 'pageHeader' => 'IT Infrastructure & Asset Management'])

@section('content')
<div class="space-y-6">

    <div class="glass-panel p-6 rounded-2xl border-l-4 border-amber-500 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-1 rounded-md bg-amber-500/20 text-amber-300 font-bold text-xs uppercase border border-amber-500/30">Tier 4 — SysAdmin & Infrastructure</span>
                <span class="text-xs text-slate-400 font-mono">Scope: Hardware Serial/MAC Registry & Cloud Expenses</span>
            </div>
            <h1 class="text-2xl font-extrabold text-white mt-2">IT Asset Registry & Cloud Infrastructure</h1>
            <p class="text-sm text-slate-400">Track company laptops, serial numbers, MAC addresses, asset reassignments, and recurring cloud renewals.</p>
        </div>
        <a href="{{ route('assets.index') }}" class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-500 text-white text-xs font-semibold shadow-lg shadow-amber-600/30">
            Full Asset Inventory →
        </a>
    </div>

    <!-- Asset Summary Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="glass-card p-5 rounded-2xl">
            <div class="text-slate-400 text-xs font-semibold uppercase">Total Registered Assets</div>
            <div class="text-3xl font-extrabold text-white mt-2 font-display">{{ count($assets) }} Hardware Units</div>
            <div class="text-xs text-amber-400 mt-1">Laptops, Monitors, Peripherals</div>
        </div>

        <div class="glass-card p-5 rounded-2xl">
            <div class="text-slate-400 text-xs font-semibold uppercase">Available in Pool</div>
            <div class="text-3xl font-extrabold text-emerald-400 mt-2 font-display">{{ $unassignedAssetsCount }} Units</div>
            <div class="text-xs text-emerald-300 mt-1">Unassigned Hardware</div>
        </div>

        <div class="glass-card p-5 rounded-2xl">
            <div class="text-slate-400 text-xs font-semibold uppercase">Active Cloud Renewals</div>
            <div class="text-3xl font-extrabold text-indigo-400 mt-2 font-display">{{ count($recurringExpenses) }} Subscriptions</div>
            <div class="text-xs text-indigo-300 mt-1">Server & Domain Billing</div>
        </div>
    </div>

    <!-- Hardware Asset Registry Table -->
    <div class="glass-panel p-6 rounded-2xl space-y-4">
        <h3 class="text-lg font-bold text-white">Hardware Registry & Assigned Employees</h3>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-800/80 text-slate-400 font-semibold uppercase">
                    <tr>
                        <th class="p-3">Asset Tag</th>
                        <th class="p-3">Item Name</th>
                        <th class="p-3">Serial Number</th>
                        <th class="p-3">MAC Address</th>
                        <th class="p-3">Current Holder</th>
                        <th class="p-3">Condition</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse($assets as $ast)
                    <tr class="hover:bg-slate-800/40">
                        <td class="p-3 font-mono font-bold text-indigo-400">{{ $ast->asset_tag }}</td>
                        <td class="p-3 font-bold text-white">{{ $ast->name }}</td>
                        <td class="p-3 font-mono text-slate-400">{{ $ast->serial_number ?? 'N/A' }}</td>
                        <td class="p-3 font-mono text-slate-400">{{ $ast->mac_address ?? 'N/A' }}</td>
                        <td class="p-3">
                            @if($ast->currentAssignee)
                                <span class="text-emerald-400 font-semibold">{{ $ast->currentAssignee->name }}</span>
                            @else
                                <span class="text-slate-500 font-mono italic">Unassigned (Pool)</span>
                            @endif
                        </td>
                        <td class="p-3">
                            <span class="px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300 text-[10px] uppercase font-bold">{{ $ast->condition }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="p-4 text-center text-slate-500">No assets registered yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
