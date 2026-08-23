@extends('layouts.app', ['title' => 'Beta Tester Sandbox — PRAHLIX ERP', 'pageHeader' => 'Beta Community Bug Portal'])

@section('content')
<div class="space-y-6">

    <div class="glass-panel p-6 rounded-2xl border-l-4 border-slate-500 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-1 rounded-md bg-slate-700 text-slate-300 font-bold text-xs uppercase border border-slate-600">Tier 6 — Sandboxed Beta Portal</span>
                <span class="text-xs text-slate-400 font-mono">Scope: External Bug Reporting Only</span>
            </div>
            <h1 class="text-2xl font-extrabold text-white mt-2">Beta Bug Tracker & Community Portal</h1>
            <p class="text-sm text-slate-400">Submit bug reports for published beta builds and track issue status.</p>
        </div>
    </div>

    <!-- Submit Bug Form -->
    <div class="glass-panel p-6 rounded-2xl space-y-4">
        <h3 class="text-lg font-bold text-white">Submit New Beta Bug Report</h3>
        <form method="POST" action="{{ route('tasks.store') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf
            <input type="hidden" name="project_id" value="1">
            <input type="hidden" name="type" value="bug">
            <input type="hidden" name="status" value="backlog">

            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-300 mb-1">Issue Title</label>
                <input type="text" name="title" required placeholder="e.g. UI alignment glitch in dark mode header" class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1">Priority Level</label>
                <select name="priority" class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs">
                    <option value="low">Low</option>
                    <option value="medium" selected>Medium</option>
                    <option value="high">High</option>
                    <option value="critical">Critical</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-300 mb-1">Steps to Reproduce & Description</label>
                <textarea name="description" rows="3" placeholder="Provide detailed steps..." class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-white text-xs"></textarea>
            </div>

            <div class="md:col-span-2">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold shadow-lg shadow-indigo-600/30">
                    Submit Bug Report
                </button>
            </div>
        </form>
    </div>

    <!-- My Submitted Bugs -->
    <div class="glass-panel p-6 rounded-2xl space-y-4">
        <h3 class="text-lg font-bold text-white">My Submitted Issue Tickets</h3>
        <div class="space-y-3">
            @forelse($reportedBugs as $bug)
            <div class="p-4 rounded-xl bg-slate-900/80 border border-slate-800 flex items-center justify-between">
                <div>
                    <div class="font-bold text-sm text-white">{{ $bug->title }}</div>
                    <div class="text-xs text-slate-400 mt-1">Submitted: {{ $bug->created_at->format('d M Y') }}</div>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-slate-800 text-slate-300 text-xs font-bold uppercase">{{ $bug->status }}</span>
            </div>
            @empty
            <div class="text-xs text-slate-500 p-4 bg-slate-900/50 rounded-xl">No bug reports submitted yet.</div>
            @endforelse
        </div>
    </div>

</div>
@endsection
