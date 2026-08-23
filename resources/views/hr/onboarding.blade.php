@extends('layouts.app', ['title' => 'Onboarding Checklists — PRAHLIX ERP', 'pageHeader' => 'Employee Onboarding & Offboarding Workflows'])

@section('content')
<div class="space-y-6">

    <div class="glass-panel p-6 rounded-2xl">
        <h1 class="text-2xl font-extrabold text-white">Employee Onboarding & Offboarding Hub</h1>
        <p class="text-xs text-slate-400">Track hardware allocation, account creation, policy sign-offs, and final settlement checklists.</p>
    </div>

    <!-- Checklists List -->
    <div class="glass-panel p-6 rounded-2xl space-y-4">
        <h3 class="text-lg font-bold text-white">Active Onboarding Tasks</h3>

        <div class="space-y-3">
            @forelse($checklists as $chk)
            <div class="p-4 rounded-xl bg-slate-900/80 border border-slate-800 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <form method="POST" action="{{ route('hr.checklist.toggle', $chk->id) }}">
                        @csrf
                        <button type="submit" class="w-6 h-6 rounded-lg flex items-center justify-center border transition-all {{ $chk->is_completed ? 'bg-emerald-500 border-emerald-400 text-white' : 'border-slate-700 hover:border-slate-500' }}">
                            @if($chk->is_completed) ✓ @endif
                        </button>
                    </form>
                    <div>
                        <div class="font-bold text-sm text-white {{ $chk->is_completed ? 'line-through text-slate-500' : '' }}">{{ $chk->task_name }}</div>
                        <div class="text-xs text-slate-400">Employee: {{ $chk->user->name }} | Role: <span class="uppercase font-mono text-indigo-400 font-bold">{{ str_replace('_', ' ', $chk->assigned_role) }}</span></div>
                    </div>
                </div>

                <div>
                    @if($chk->is_completed)
                        <span class="px-2.5 py-1 rounded bg-emerald-500/20 text-emerald-300 text-xs font-bold">Completed {{ $chk->completed_at?->format('d M H:i') }}</span>
                    @else
                        <span class="px-2.5 py-1 rounded bg-amber-500/20 text-amber-300 text-xs font-bold">Pending Action</span>
                    @endif
                </div>
            </div>
            @empty
            <div class="text-xs text-slate-500 p-4 bg-slate-900/50 rounded-xl">No active onboarding tasks.</div>
            @endforelse
        </div>
    </div>

</div>
@endsection
