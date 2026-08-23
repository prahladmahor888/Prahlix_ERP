@extends('layouts.app', ['title' => $sprint->name . ' Kanban — PRAHLIX ERP', 'pageHeader' => 'Agile Sprint Kanban Board'])

@section('content')
<div class="space-y-6">

    <!-- Sprint Header -->
    <div class="glass-panel p-6 rounded-2xl flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded bg-indigo-900/60 text-indigo-300 font-mono text-xs font-bold">{{ $sprint->project->code }}</span>
                <span class="text-xs text-slate-400">2-Week Iteration: {{ $sprint->start_date->format('d M') }} – {{ $sprint->end_date->format('d M Y') }}</span>
            </div>
            <h1 class="text-2xl font-extrabold text-white mt-1">{{ $sprint->name }}</h1>
            <p class="text-xs text-slate-400 mt-1">Goal: "{{ $sprint->goal }}"</p>
        </div>

        <a href="{{ route('projects.show', $sprint->project_id) }}" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-bold border border-slate-700">
            ← Project Dashboard
        </a>
    </div>

    <!-- 5-Column Kanban Board -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 overflow-x-auto min-w-[1000px]">
        @foreach(['backlog' => 'Backlog', 'todo' => 'To-Do', 'in_progress' => 'In-Progress', 'qa_testing' => 'QA Testing', 'done' => 'Done'] as $colKey => $colLabel)
        <div class="glass-panel p-4 rounded-2xl flex flex-col space-y-3 min-h-[500px]">
            <!-- Column Header -->
            <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                <span class="font-bold text-xs uppercase tracking-wider text-slate-300">{{ $colLabel }}</span>
                <span class="px-2 py-0.5 rounded-full bg-slate-800 text-slate-400 font-mono font-bold text-[10px]">
                    {{ $sprint->tasks->where('status', $colKey)->count() }}
                </span>
            </div>

            <!-- Task Cards -->
            <div class="space-y-3 flex-1">
                @foreach($sprint->tasks->where('status', $colKey) as $t)
                <div class="glass-card p-3.5 rounded-xl border border-slate-800/80 space-y-2 hover:border-indigo-500/50 transition-all">
                    
                    <div class="flex items-center justify-between text-[10px]">
                        <span class="px-2 py-0.5 rounded font-mono font-bold uppercase {{ $t->type === 'bug' ? 'bg-rose-500/20 text-rose-300 border border-rose-500/30' : 'bg-indigo-500/20 text-indigo-300' }}">
                            {{ $t->type }} #{{ $t->id }}
                        </span>
                        
                        @php
                            $prioColors = [
                                'critical' => 'bg-rose-600 text-white font-bold animate-pulse',
                                'high' => 'bg-amber-500/20 text-amber-300',
                                'medium' => 'bg-indigo-500/20 text-indigo-300',
                                'low' => 'bg-slate-700 text-slate-300',
                            ];
                        @endphp
                        <span class="px-2 py-0.5 rounded uppercase font-bold text-[9px] {{ $prioColors[$t->priority] ?? '' }}">
                            {{ $t->priority }}
                        </span>
                    </div>

                    <h4 class="font-bold text-xs text-white leading-snug">{{ $t->title }}</h4>

                    @if($t->git_branch)
                    <div class="text-[10px] font-mono text-indigo-400 bg-slate-950/60 p-1.5 rounded border border-slate-800 truncate">
                        git: {{ $t->git_branch }}
                    </div>
                    @endif

                    <div class="flex items-center justify-between pt-2 border-t border-slate-800 text-[11px]">
                        <div class="flex items-center gap-1 text-slate-400">
                            <span class="w-5 h-5 rounded-full bg-indigo-600 flex items-center justify-center font-bold text-white text-[9px]">
                                {{ strtoupper(substr($t->assignee?->name ?? 'U', 0, 1)) }}
                            </span>
                            <span class="truncate max-w-[80px]">{{ $t->assignee?->name ?? 'Unassigned' }}</span>
                        </div>

                        <!-- Status Shift Buttons -->
                        <form method="POST" action="{{ route('tasks.update-status', $t->id) }}" class="flex items-center gap-1">
                            @csrf
                            @if($colKey !== 'backlog')
                                <button type="submit" name="status" value="{{ array_keys(['backlog' => 'Backlog', 'todo' => 'To-Do', 'in_progress' => 'In-Progress', 'qa_testing' => 'QA Testing', 'done' => 'Done'])[array_search($colKey, array_keys(['backlog' => 'Backlog', 'todo' => 'To-Do', 'in_progress' => 'In-Progress', 'qa_testing' => 'QA Testing', 'done' => 'Done'])) - 1] }}" class="p-1 rounded bg-slate-800 hover:bg-slate-700 text-slate-300 text-[10px]">←</button>
                            @endif
                            @if($colKey !== 'done')
                                <button type="submit" name="status" value="{{ array_keys(['backlog' => 'Backlog', 'todo' => 'To-Do', 'in_progress' => 'In-Progress', 'qa_testing' => 'QA Testing', 'done' => 'Done'])[array_search($colKey, array_keys(['backlog' => 'Backlog', 'todo' => 'To-Do', 'in_progress' => 'In-Progress', 'qa_testing' => 'QA Testing', 'done' => 'Done'])) + 1] }}" class="p-1 rounded bg-indigo-600 hover:bg-indigo-500 text-white text-[10px]">→</button>
                            @endif
                        </form>
                    </div>

                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>

</div>
@endsection
