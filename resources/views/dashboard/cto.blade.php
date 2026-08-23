@extends('layouts.app', ['title' => 'CTO Tech Engineering — PRAHLIX ERP', 'pageHeader' => 'CTO Engineering & Sprint Command'])

@section('content')
<div class="space-y-6">

    <div class="glass-panel p-6 rounded-2xl border-l-4 border-emerald-500 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-1 rounded-md bg-emerald-500/20 text-emerald-300 font-bold text-xs uppercase border border-emerald-500/30">Tier 3 — Technical Leadership</span>
                <span class="text-xs text-slate-400 font-mono">Scope: Agile Engineering & Bug Tracking</span>
            </div>
            <h1 class="text-2xl font-extrabold text-white mt-2">Engineering & Velocity Command</h1>
            <p class="text-sm text-slate-400">Sprint burndown metrics, critical bug severity distribution, and Git auto-status updates.</p>
        </div>
        <a href="{{ route('projects.index') }}" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold shadow-lg shadow-emerald-600/30">
            Open Agile Boards →
        </a>
    </div>

    <!-- Bug Severity & Critical Alerts Grid -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
        <div class="glass-card p-5 rounded-2xl border-l-4 border-rose-500">
            <div class="text-rose-400 text-xs font-bold uppercase tracking-wider">Critical Bugs</div>
            <div class="text-3xl font-extrabold text-white mt-2 font-display">{{ $bugSeverity['critical'] }}</div>
            <div class="text-xs text-slate-400 mt-1">Requires immediate PR</div>
        </div>

        <div class="glass-card p-5 rounded-2xl border-l-4 border-amber-500">
            <div class="text-amber-400 text-xs font-bold uppercase tracking-wider">High Priority</div>
            <div class="text-3xl font-extrabold text-white mt-2 font-display">{{ $bugSeverity['high'] }}</div>
            <div class="text-xs text-slate-400 mt-1">Active in Sprint</div>
        </div>

        <div class="glass-card p-5 rounded-2xl border-l-4 border-indigo-500">
            <div class="text-indigo-400 text-xs font-bold uppercase tracking-wider">Medium Priority</div>
            <div class="text-3xl font-extrabold text-white mt-2 font-display">{{ $bugSeverity['medium'] }}</div>
            <div class="text-xs text-slate-400 mt-1">Backlog / QA</div>
        </div>

        <div class="glass-card p-5 rounded-2xl border-l-4 border-slate-500">
            <div class="text-slate-400 text-xs font-bold uppercase tracking-wider">Low Priority</div>
            <div class="text-3xl font-extrabold text-white mt-2 font-display">{{ $bugSeverity['low'] }}</div>
            <div class="text-xs text-slate-400 mt-1">Minor Tweaks</div>
        </div>
    </div>

    <!-- Burndown Chart & Critical Bugs List -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 glass-panel p-6 rounded-2xl">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-white">Sprint Burndown & Velocity</h3>
                <span class="text-xs text-emerald-400 font-mono">Git Webhook Active</span>
            </div>
            <canvas id="ctoBurndown" class="w-full h-64"></canvas>
        </div>

        <div class="glass-panel p-6 rounded-2xl space-y-4">
            <h3 class="text-lg font-bold text-rose-400 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                Critical Bug Alerts
            </h3>
            <div class="space-y-3">
                @forelse($criticalBugs as $bug)
                <div class="p-3 rounded-xl bg-rose-500/10 border border-rose-500/30 text-xs space-y-1">
                    <div class="font-bold text-white">{{ $bug->title }}</div>
                    <div class="text-slate-400">Project: {{ $bug->project?->name }} | Assignee: {{ $bug->assignee?->name ?? 'Unassigned' }}</div>
                    <div class="text-[10px] text-rose-300 font-mono">Git Branch: {{ $bug->git_branch ?? 'main' }}</div>
                </div>
                @empty
                <div class="text-xs text-emerald-400 p-3 bg-emerald-500/10 rounded-xl border border-emerald-500/20">Zero critical open bugs! Excellent sprint health.</div>
                @endforelse
            </div>
        </div>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('ctoBurndown').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Start', 'Day 3', 'Day 6', 'Day 9', 'Day 12', 'Day 14'],
                datasets: [{
                    label: 'Ideal Burndown (Points)',
                    data: [60, 48, 36, 24, 12, 0],
                    borderColor: '#94a3b8',
                    borderDash: [4, 4],
                    fill: false
                }, {
                    label: 'Actual Remaining Points',
                    data: [60, 52, 38, 22, 10, 2],
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    fill: true,
                    tension: 0.3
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
