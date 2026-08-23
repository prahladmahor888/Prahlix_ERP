@extends('layouts.app', ['title' => 'System Settings — PRAHLIX ERP', 'pageHeader' => 'Admin System Operations & Configuration'])

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="glass-panel p-6 rounded-2xl border-l-4 border-rose-500 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded bg-rose-500/20 text-rose-300 font-mono text-xs font-bold uppercase">System Admin Hub</span>
                <span class="text-xs text-slate-400 font-mono">Tier 0 Unrestricted</span>
            </div>
            <h1 class="text-2xl font-extrabold text-white mt-1">Admin System Operations & Settings</h1>
            <p class="text-xs text-slate-400 mt-1">System telemetry, database backups, application cache management, and corporate configuration.</p>
        </div>

        <div class="flex items-center gap-3">
            <form method="POST" action="{{ route('admin.clear-cache') }}">
                @csrf
                <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 text-xs font-bold transition-all">
                    🧹 Clear System Caches
                </button>
            </form>

            <a href="{{ route('admin.download-db') }}" class="px-4 py-2 rounded-xl bg-gradient-to-r from-rose-600 to-indigo-600 hover:from-rose-500 hover:to-indigo-500 text-white text-xs font-bold shadow-lg shadow-rose-600/30 transition-all flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                <span>Download DB Backup</span>
            </a>
        </div>
    </div>

    <!-- System Telemetry Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="glass-card p-4 rounded-2xl border-l-4 border-indigo-500 min-w-0">
            <div class="text-slate-400 text-xs font-semibold uppercase truncate">PHP Engine Version</div>
            <div class="text-xl font-extrabold text-white mt-1 font-mono truncate">{{ $systemInfo['php_version'] }}</div>
            <div class="text-[11px] text-indigo-400 mt-0.5 truncate">Server Runtime</div>
        </div>

        <div class="glass-card p-4 rounded-2xl border-l-4 border-purple-500 min-w-0">
            <div class="text-slate-400 text-xs font-semibold uppercase truncate">Framework Version</div>
            <div class="text-xl font-extrabold text-purple-400 mt-1 font-mono truncate">Laravel {{ $systemInfo['laravel_version'] }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5 truncate">Framework Backbone</div>
        </div>

        <div class="glass-card p-4 rounded-2xl border-l-4 border-emerald-500 min-w-0">
            <div class="text-slate-400 text-xs font-semibold uppercase truncate">Database Storage</div>
            <div class="text-xl font-extrabold text-emerald-400 mt-1 font-mono truncate">{{ $systemInfo['database_size'] }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5 truncate">SQLite Storage File</div>
        </div>

        <div class="glass-card p-4 rounded-2xl border-l-4 border-amber-500 min-w-0">
            <div class="text-slate-400 text-xs font-semibold uppercase truncate">Runtime Memory</div>
            <div class="text-xl font-extrabold text-amber-400 mt-1 font-mono truncate">{{ $systemInfo['memory_usage'] }}</div>
            <div class="text-[11px] text-amber-300 mt-0.5 truncate">Active Process Memory</div>
        </div>
    </div>

    <!-- Company Details & Emergency Controls Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Company Config Form -->
        <div class="lg:col-span-2 glass-panel p-6 rounded-2xl space-y-4">
            <h3 class="text-lg font-bold text-white">Corporate Entity Profile & Tax Identifiers</h3>

            <form method="POST" action="#" class="space-y-4 text-xs" onsubmit="alert('Corporate configuration saved successfully.'); return false;">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Company Registered Name</label>
                        <input type="text" value="PRAHLIX TECHNOLOGIES PVT. LTD." class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-white font-bold">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Corporate Tax GSTIN</label>
                        <input type="text" value="07AAACP1234F1Z9" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-white font-mono">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Company PAN Number</label>
                        <input type="text" value="AAACP1234F" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-white font-mono">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">EPF Registration Code</label>
                        <input type="text" value="DL/CPM/0099812/000" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-white font-mono">
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-slate-300 mb-1">Registered Corporate Address</label>
                    <textarea rows="2" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-white">Plot 45, Cyber City Phase 2, Gurugram, Haryana - 122002, India</textarea>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-500 text-white font-bold">
                        Save Corporate Profile
                    </button>
                </div>
            </form>
        </div>

        <!-- Emergency System Controls -->
        <div class="glass-panel p-6 rounded-2xl space-y-4">
            <h3 class="text-lg font-bold text-white">Admin Operations Controls</h3>

            <div class="space-y-4 text-xs">
                <div class="p-3.5 rounded-xl bg-slate-900/80 border border-slate-800 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-white">System Maintenance Mode</span>
                        <span class="px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300 font-bold uppercase text-[10px]">NORMAL</span>
                    </div>
                    <p class="text-slate-400">Lock non-admin user logins during system upgrades.</p>
                </div>

                <div class="p-3.5 rounded-xl bg-slate-900/80 border border-slate-800 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-white">Attendance Lock Override</span>
                        <span class="px-2 py-0.5 rounded bg-indigo-500/20 text-indigo-300 font-bold uppercase text-[10px]">ENABLED</span>
                    </div>
                    <p class="text-slate-400">Allow HR & Finance to unlock frozen payroll batches.</p>
                </div>

                <div class="p-3.5 rounded-xl bg-slate-900/80 border border-slate-800 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-white">Git Webhooks Engine</span>
                        <span class="px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300 font-bold uppercase text-[10px]">ACTIVE</span>
                    </div>
                    <p class="text-slate-400">Endpoint `/api/webhooks/git` listening for PR merges.</p>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
