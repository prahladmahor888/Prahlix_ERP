@extends('layouts.app', ['title' => 'Super Admin Console — PRAHLIX ERP', 'pageHeader' => 'Super Admin Master Control'])

@section('content')
<div class="space-y-6">

    <!-- Super Admin Banner -->
    <div class="glass-panel p-6 rounded-2xl border-l-4 border-rose-500 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-1 rounded-md bg-rose-500/20 text-rose-300 font-bold text-xs uppercase border border-rose-500/30">Tier 0 — Super System Authority</span>
                <span class="text-xs text-slate-400 font-mono">Unrestricted System Command</span>
            </div>
            <h1 class="text-2xl font-extrabold text-white mt-2">Super Admin Master Control Suite</h1>
            <p class="text-sm text-slate-400">Complete governance over User RBAC, Payroll Engine, Enterprise Projects, IT Assets, and Audit Logging.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2 rounded-xl bg-gradient-to-r from-rose-600 to-indigo-600 hover:from-rose-500 hover:to-indigo-500 text-white font-bold text-xs shadow-lg shadow-rose-600/30">
                User & Role Console →
            </a>
            <a href="{{ route('audit.index') }}" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-bold border border-slate-700">
                View Audit Logs
            </a>
        </div>
    </div>

    <!-- Master KPI Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="glass-card p-5 rounded-2xl border-l-4 border-rose-500 min-w-0">
            <div class="text-slate-400 text-xs font-semibold uppercase truncate">Total Registered Accounts</div>
            <div class="text-2xl sm:text-3xl font-extrabold text-white mt-2 font-display truncate">{{ $totalUsers }} Users</div>
            <div class="text-xs text-emerald-400 mt-1 font-medium truncate">{{ $activeUsers }} Active Accounts</div>
        </div>

        <div class="glass-card p-5 rounded-2xl border-l-4 border-emerald-500 min-w-0">
            <div class="text-slate-400 text-xs font-semibold uppercase truncate">YTD Payroll Disbursed</div>
            <div class="text-2xl sm:text-3xl font-extrabold text-emerald-400 mt-2 font-display truncate">@compactCurrency($totalPayrollYTD)</div>
            <div class="text-xs text-slate-400 mt-1 truncate">Full Statutory Disbursal</div>
        </div>

        <div class="glass-card p-5 rounded-2xl border-l-4 border-purple-500 min-w-0">
            <div class="text-slate-400 text-xs font-semibold uppercase truncate">Total Invoiced Revenue</div>
            <div class="text-2xl sm:text-3xl font-extrabold text-purple-400 mt-2 font-display truncate">@compactCurrency($totalRevenueYTD)</div>
            <div class="text-xs text-purple-300 mt-1 truncate">Milestone Billing Engine</div>
        </div>

        <div class="glass-card p-5 rounded-2xl border-l-4 border-indigo-500 min-w-0">
            <div class="text-slate-400 text-xs font-semibold uppercase truncate">Active Operations</div>
            <div class="text-2xl sm:text-3xl font-extrabold text-white mt-2 font-display truncate">{{ $activeProjectsCount }} Projects</div>
            <div class="text-xs text-indigo-300 mt-1 truncate">{{ $totalAssetsCount }} IT Assets Registered</div>
        </div>
    </div>

    <!-- System Users Overview & Live Audit Log Stream -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- User Directory Quick Access -->
        <div class="lg:col-span-2 glass-panel p-6 rounded-2xl space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold text-white">System User Directory & Role Assignments</h3>
                <a href="{{ route('admin.users.index') }}" class="text-xs text-rose-400 font-bold hover:underline">Manage All Accounts →</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="bg-slate-800/80 text-slate-400 font-semibold uppercase">
                        <tr>
                            <th class="p-3">Employee</th>
                            <th class="p-3">Assigned Role</th>
                            <th class="p-3">Department</th>
                            <th class="p-3">Monthly Gross</th>
                            <th class="p-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @foreach($allUsers as $u)
                        <tr class="hover:bg-slate-800/40">
                            <td class="p-3 font-bold text-white">
                                {{ $u->name }}
                                <div class="text-[10px] text-slate-400 font-normal">{{ $u->email }}</div>
                            </td>
                            <td class="p-3">
                                <span class="px-2 py-0.5 rounded font-mono font-bold text-[10px] uppercase bg-indigo-900/60 text-indigo-300 border border-indigo-500/30">
                                    {{ $u->roles->first()?->name ?? 'Developer' }}
                                </span>
                            </td>
                            <td class="p-3 text-slate-300">{{ $u->department ?? 'General' }}</td>
                            <td class="p-3 font-bold text-emerald-400">₹{{ number_format($u->monthly_gross) }}</td>
                            <td class="p-3">
                                <span class="px-2 py-0.5 rounded font-bold uppercase text-[10px] {{ $u->status === 'active' ? 'bg-emerald-500/20 text-emerald-300' : 'bg-rose-500/20 text-rose-300' }}">
                                    {{ $u->status }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Live Audit Trail Stream -->
        <div class="glass-panel p-6 rounded-2xl space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold text-white">Live System Audit Logs</h3>
                <a href="{{ route('audit.index') }}" class="text-xs text-indigo-400 font-bold hover:underline">Full Log →</a>
            </div>

            <div class="space-y-3">
                @foreach($recentAuditLogs as $log)
                <div class="p-3 rounded-xl bg-slate-900/80 border border-slate-800 text-xs space-y-1">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-rose-400 font-mono text-[10px] uppercase">{{ $log->action }}</span>
                        <span class="text-[10px] text-slate-500 font-mono">{{ $log->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="text-slate-200 leading-snug">{{ $log->description }}</div>
                    <div class="text-[10px] text-slate-400">User: {{ $log->user?->name ?? 'System' }}</div>
                </div>
                @endforeach
            </div>
        </div>

    </div>

</div>
@endsection
