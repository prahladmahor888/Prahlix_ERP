@extends('layouts.app', ['title' => 'Audit Trail Logs — PRAHLIX ERP', 'pageHeader' => 'Database Audit & Activity Logs'])

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="glass-panel p-6 rounded-2xl border-l-4 border-indigo-500 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded bg-indigo-500/20 text-indigo-300 font-mono text-xs font-bold uppercase">Immutable DB Ledger</span>
                <span class="text-xs text-slate-400 font-mono">PRD Section 6.5 Compliant</span>
            </div>
            <h1 class="text-2xl font-extrabold text-white mt-1">Database Activity & Audit Logs</h1>
            <p class="text-xs text-slate-400 mt-1">Real-time audit trail capturing logins, payroll approvals, salary edits, asset assignments, and leave decisions.</p>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="glass-panel p-6 rounded-2xl">
        <form method="GET" action="{{ route('audit.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
            <div>
                <label class="block font-semibold text-slate-300 mb-1">Module Category</label>
                <select name="module" onchange="this.form.submit()" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white">
                    <option value="">All Modules</option>
                    @foreach($modules as $mod)
                        <option value="{{ $mod }}" {{ request('module') === $mod ? 'selected' : '' }}>{{ $mod }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-semibold text-slate-300 mb-1">Filter by Employee</label>
                <select name="user_id" onchange="this.form.submit()" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white">
                    <option value="">All Users</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }} ({{ $u->email }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-semibold text-slate-300 mb-1">Action Search</label>
                <input type="text" name="action" value="{{ request('action') }}" placeholder="e.g. PAYROLL, LOGIN..." class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="w-full py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold">Filter Logs</button>
                <a href="{{ route('audit.index') }}" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold">Reset</a>
            </div>
        </form>
    </div>

    <!-- Logs Table -->
    <div class="glass-panel p-6 rounded-2xl space-y-4">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-800/80 text-slate-400 font-semibold uppercase">
                    <tr>
                        <th class="p-3">Timestamp</th>
                        <th class="p-3">User</th>
                        <th class="p-3">Module</th>
                        <th class="p-3">Action Event</th>
                        <th class="p-3">Description</th>
                        <th class="p-3">IP Address</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse($logs as $log)
                    <tr class="hover:bg-slate-800/40">
                        <td class="p-3 font-mono text-slate-400 whitespace-nowrap">
                            {{ $log->created_at->format('d M Y, H:i:s') }}
                            <div class="text-[10px] text-slate-500">{{ $log->created_at->diffForHumans() }}</div>
                        </td>
                        <td class="p-3">
                            @if($log->user)
                                <div class="font-bold text-white">{{ $log->user->name }}</div>
                                <div class="text-[10px] text-slate-400">{{ $log->user->email }}</div>
                            @else
                                <span class="text-slate-500 italic">System / Guest</span>
                            @endif
                        </td>
                        <td class="p-3">
                            <span class="px-2 py-0.5 rounded bg-indigo-900/60 text-indigo-300 font-mono text-[10px] font-bold uppercase border border-indigo-500/30">
                                {{ $log->module }}
                            </span>
                        </td>
                        <td class="p-3">
                            <span class="px-2 py-0.5 rounded font-mono font-bold text-[10px] uppercase bg-slate-800 text-emerald-400 border border-slate-700">
                                {{ $log->action }}
                            </span>
                        </td>
                        <td class="p-3 text-slate-200 leading-snug">
                            {{ $log->description }}
                        </td>
                        <td class="p-3 font-mono text-slate-400 text-[11px]">
                            {{ $log->ip_address ?? '127.0.0.1' }}
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="p-4 text-center text-slate-500">No audit log records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="pt-2">
            {{ $logs->links() }}
        </div>
    </div>

</div>
@endsection
