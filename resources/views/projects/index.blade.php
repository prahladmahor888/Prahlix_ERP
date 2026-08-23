@extends('layouts.app', ['title' => 'Agile Projects — PRAHLIX ERP', 'pageHeader' => 'Agile Project Operations & Sprint Boards'])

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between glass-panel p-6 rounded-2xl">
        <div>
            <h1 class="text-2xl font-extrabold text-white">Engineering & Client Projects</h1>
            <p class="text-xs text-slate-400">2-week Agile sprints, bug tracker with severity classification, and Git auto-status updates.</p>
        </div>
    </div>

    <!-- Projects Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($projects as $p)
        <div class="glass-panel p-6 rounded-2xl space-y-4 hover:border-indigo-500/50 transition-all flex flex-col justify-between">
            <div class="space-y-2">
                <div class="flex items-center justify-between">
                    <span class="px-2.5 py-0.5 rounded bg-indigo-900/60 text-indigo-300 text-[10px] font-mono font-bold">{{ $p->code }}</span>
                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 text-[10px] uppercase font-bold">{{ $p->status }}</span>
                </div>
                <h3 class="text-xl font-bold text-white">{{ $p->name }}</h3>
                <p class="text-xs text-slate-400">Client: <strong class="text-slate-200">{{ $p->client?->company_name ?? 'Internal Engineering' }}</strong></p>
                <div class="text-xs text-slate-400">Tech Lead: <strong class="text-slate-200">{{ $p->techLead?->name ?? 'CTO' }}</strong></div>
            </div>

            <div class="pt-4 border-t border-slate-800 flex items-center justify-between text-xs">
                <div>
                    <div class="text-slate-400">Budget:</div>
                    <div class="font-extrabold text-emerald-400">₹{{ number_format($p->budget) }}</div>
                </div>
                <a href="{{ route('projects.show', $p->id) }}" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs shadow-md">
                    Sprint Board →
                </a>
            </div>
        </div>
        @empty
        <div class="col-span-full p-8 text-center text-slate-500 glass-panel rounded-2xl">No projects created yet.</div>
        @endforelse
    </div>

</div>
@endsection
