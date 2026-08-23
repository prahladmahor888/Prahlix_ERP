@extends('layouts.app', ['title' => 'Chairman Dashboard — PRAHLIX ERP', 'pageHeader' => 'Governance & Macro Board'])

@section('content')
<div class="space-y-6">

    <!-- Governance Banner -->
    <div class="glass-panel p-6 rounded-2xl border-l-4 border-amber-500 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-1 rounded-md bg-amber-500/20 text-amber-300 font-bold text-xs uppercase border border-amber-500/30">Tier 1 — Strategic Governance</span>
                <span class="text-xs text-slate-400 font-mono">Scope: Macro Summary Only</span>
            </div>
            <h1 class="text-2xl font-extrabold text-white mt-2">Chairman Executive Oversight</h1>
            <p class="text-sm text-slate-400">High-level company valuation, headcount trajectory, YoY cost trends, and expansion metrics.</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-xs font-mono text-slate-400">Updated Real-Time</span>
            <div class="w-3 h-3 rounded-full bg-emerald-400 animate-pulse"></div>
        </div>
    </div>

    <!-- Macro Metrics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Valuation -->
        <div class="glass-card p-5 rounded-2xl relative overflow-hidden">
            <div class="flex items-center justify-between text-slate-400 text-xs font-semibold uppercase tracking-wider">
                <span>Estimated Valuation</span>
                <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
            </div>
            <div class="text-3xl font-extrabold text-white mt-3 font-display">{{ $companyValuation }}</div>
            <div class="text-xs text-emerald-400 mt-2 flex items-center gap-1 font-medium">
                <span>↑ +18% YoY Expansion</span>
            </div>
        </div>

        <!-- Total Headcount -->
        <div class="glass-card p-5 rounded-2xl">
            <div class="flex items-center justify-between text-slate-400 text-xs font-semibold uppercase tracking-wider">
                <span>Active Headcount</span>
                <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
            <div class="text-3xl font-extrabold text-white mt-3 font-display">{{ $totalHeadcount }} Employees</div>
            <div class="text-xs text-indigo-300 mt-2">Across Tech, HR, Finance, DevOps</div>
        </div>

        <!-- YTD Payroll Expenditure (Aggregated) -->
        <div class="glass-card p-5 rounded-2xl min-w-0">
            <div class="flex items-center justify-between text-slate-400 text-xs font-semibold uppercase tracking-wider truncate">
                <span>YTD Payroll Outflow</span>
                <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="text-2xl sm:text-3xl font-extrabold text-white mt-3 font-display truncate">@compactCurrency($totalPayrollYTD)</div>
            <div class="text-xs text-slate-400 mt-2 truncate">Aggregated payroll expenditure</div>
        </div>

        <!-- YTD Client Revenue -->
        <div class="glass-card p-5 rounded-2xl min-w-0">
            <div class="flex items-center justify-between text-slate-400 text-xs font-semibold uppercase tracking-wider truncate">
                <span>YTD Invoiced Revenue</span>
                <svg class="w-5 h-5 text-purple-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            </div>
            <div class="text-2xl sm:text-3xl font-extrabold text-emerald-400 mt-3 font-display truncate">@compactCurrency($totalRevenueYTD)</div>
            <div class="text-xs text-purple-300 mt-2 truncate">Milestone Invoicing Engine</div>
        </div>
    </div>

    <!-- Macro Growth Trends Chart & Strategic Expansion Summary -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 glass-panel p-6 rounded-2xl">
            <h3 class="text-lg font-bold text-white mb-4">Macro Revenue & Operating Cost Growth</h3>
            <canvas id="macroChart" class="w-full h-64"></canvas>
        </div>

        <div class="glass-panel p-6 rounded-2xl space-y-4">
            <h3 class="text-lg font-bold text-white">Strategic Scope Note</h3>
            <div class="p-4 rounded-xl bg-amber-500/10 border border-amber-500/30 text-amber-200 text-xs leading-relaxed space-y-2">
                <p><strong>PRD Governance Rule Enforced:</strong> As Chairman, your dashboard is intentionally scoped to macro-level figures only.</p>
                <p>Individual salary details, line-item expenses, and daily developer bug tickets are restricted to operational tier roles (CEO, Finance, HR, Tech Leads).</p>
            </div>

            <div class="space-y-3 pt-2">
                <h4 class="text-xs font-bold uppercase text-slate-400 tracking-wider">Active Strategic Verticals</h4>
                <div class="flex items-center justify-between text-sm py-2 border-b border-slate-800">
                    <span class="text-slate-200">ERP & Enterprise Systems</span>
                    <span class="px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300 text-xs font-semibold">Active ({{ $activeProjectsCount }} Projects)</span>
                </div>
                <div class="flex items-center justify-between text-sm py-2 border-b border-slate-800">
                    <span class="text-slate-200">Cloud Infrastructure SaaS</span>
                    <span class="px-2 py-0.5 rounded bg-indigo-500/20 text-indigo-300 text-xs font-semibold">In Expansion</span>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('macroChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Q1 2025', 'Q2 2025', 'Q3 2025', 'Q4 2025', 'Q1 2026', 'Q2 2026'],
                datasets: [{
                    label: 'Gross Invoiced Revenue (₹)',
                    data: [1200000, 1800000, 2400000, 3100000, 3900000, 4500000],
                    borderColor: '#818cf8',
                    backgroundColor: 'rgba(129, 140, 248, 0.1)',
                    fill: true,
                    tension: 0.4
                }, {
                    label: 'Total Operating Costs (₹)',
                    data: [800000, 1100000, 1400000, 1750000, 2100000, 2450000],
                    borderColor: '#f43f5e',
                    backgroundColor: 'transparent',
                    borderDash: [5, 5],
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { labels: { color: '#94a3b8' } } },
                scales: {
                    x: { ticks: { color: '#94a3b8' }, grid: { color: 'rgba(255,255,255,0.05)' } },
                    y: { ticks: { color: '#94a3b8' }, grid: { color: 'rgba(255,255,255,0.05)' } }
                }
            }
        });
    });
</script>
@endsection
