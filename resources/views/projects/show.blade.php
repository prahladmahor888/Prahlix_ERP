@extends('layouts.app', ['title' => $project->name . ' — PRAHLIX ERP', 'pageHeader' => 'Project Sprint Hub'])

@section('content')
<div class="space-y-6" x-data="{ createTaskModal: false }">

    <!-- Project Header -->
    <div class="glass-panel p-6 rounded-2xl flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2 py-0.5 rounded bg-indigo-900/60 text-indigo-300 font-mono text-xs font-bold">{{ $project->code }}</span>
                <span class="text-xs text-slate-400">Tech Lead: {{ $project->techLead?->name ?? 'CTO' }}</span>
            </div>
            <h1 class="text-2xl font-extrabold text-white mt-1">{{ $project->name }}</h1>
            <p class="text-xs text-slate-400 mt-1">Client: {{ $project->client?->company_name ?? 'Internal' }} | Budget: ₹{{ number_format($project->budget) }}</p>
        </div>

        <div class="flex items-center gap-3">
            @if($activeSprint)
            <a href="{{ route('sprints.kanban', $activeSprint->id) }}" class="px-4 py-2 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-bold text-xs shadow-lg">
                Open Sprint Kanban Board →
            </a>
            @endif
            <button @click="createTaskModal = true" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs border border-slate-700">
                + Create Task / Bug
            </button>
        </div>
    </div>

    <!-- Burndown Chart & Metrics -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 glass-panel p-6 rounded-2xl">
            <h3 class="text-lg font-bold text-white mb-4">Sprint Velocity & Burndown</h3>
            <canvas id="projectBurndown" class="w-full h-60"></canvas>
        </div>

        <div class="glass-panel p-6 rounded-2xl space-y-4">
            <h3 class="text-lg font-bold text-white">Bug Severity Distribution</h3>
            <div class="grid grid-cols-2 gap-3 text-xs">
                <div class="p-3 rounded-xl bg-rose-500/10 border border-rose-500/30">
                    <div class="text-rose-400 font-bold uppercase">Critical</div>
                    <div class="text-2xl font-extrabold text-white mt-1">{{ $bugSeverity['critical'] }}</div>
                </div>
                <div class="p-3 rounded-xl bg-amber-500/10 border border-amber-500/30">
                    <div class="text-amber-400 font-bold uppercase">High</div>
                    <div class="text-2xl font-extrabold text-white mt-1">{{ $bugSeverity['high'] }}</div>
                </div>
                <div class="p-3 rounded-xl bg-indigo-500/10 border border-indigo-500/30">
                    <div class="text-indigo-400 font-bold uppercase">Medium</div>
                    <div class="text-2xl font-extrabold text-white mt-1">{{ $bugSeverity['medium'] }}</div>
                </div>
                <div class="p-3 rounded-xl bg-slate-500/10 border border-slate-500/30">
                    <div class="text-slate-400 font-bold uppercase">Low</div>
                    <div class="text-2xl font-extrabold text-white mt-1">{{ $bugSeverity['low'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Task Modal -->
    <div x-show="createTaskModal" x-transition class="fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-md flex items-center justify-center p-4">
        <div @click.away="createTaskModal = false" class="bg-slate-900 border border-slate-800 rounded-3xl p-6 w-full max-w-lg space-y-4 shadow-2xl">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold text-white">Create New Sprint Task / Bug</h3>
                <button @click="createTaskModal = false" class="text-slate-400 hover:text-white">✕</button>
            </div>

            <form method="POST" action="{{ route('tasks.store') }}" class="space-y-4 text-xs">
                @csrf
                <input type="hidden" name="project_id" value="{{ $project->id }}">
                <input type="hidden" name="sprint_id" value="{{ $activeSprint?->id }}">

                <div>
                    <label class="block font-semibold text-slate-300 mb-1">Title</label>
                    <input type="text" name="title" required class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-white">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Type</label>
                        <select name="type" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-white">
                            <option value="feature">Feature Task</option>
                            <option value="bug">Bug Report</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Priority</label>
                        <select name="priority" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-white">
                            <option value="low">Low</option>
                            <option value="medium" selected>Medium</option>
                            <option value="high">High</option>
                            <option value="critical">Critical</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Assignee</label>
                        <select name="assignee_id" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-white">
                            <option value="">Unassigned</option>
                            @foreach($developers as $dev)
                                <option value="{{ $dev->id }}">{{ $dev->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Git Branch / Issue Tag</label>
                        <input type="text" name="git_branch" placeholder="feature/PRX-101" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-white">
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-slate-300 mb-1">Description</label>
                    <textarea name="description" rows="3" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-white"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="createTaskModal = false" class="px-4 py-2 rounded-xl bg-slate-800 text-slate-300 font-bold">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 text-white font-bold">Create Task</button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('projectBurndown').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($burndown['labels']) !!},
                datasets: [{
                    label: 'Ideal Burndown',
                    data: {!! json_encode($burndown['ideal']) !!},
                    borderColor: '#64748b',
                    borderDash: [4, 4],
                    fill: false
                }, {
                    label: 'Actual Remaining',
                    data: {!! json_encode($burndown['actual']) !!},
                    borderColor: '#6366f1',
                    backgroundColor: 'rgba(99, 102, 241, 0.1)',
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
