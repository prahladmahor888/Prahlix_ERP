@extends('layouts.app', ['title' => 'Company Policies & Code of Conduct — PRAHLIX ERP', 'pageHeader' => 'Official Corporate Policies & Compliance Repository'])

@section('content')
<div class="space-y-6" x-data="{ policyModal: false }">

    <!-- Header -->
    <div class="glass-panel p-6 rounded-2xl border-l-4 border-purple-500 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded bg-purple-500/20 text-purple-300 font-mono text-xs font-bold uppercase">Corporate Governance Repository</span>
                <span class="text-xs text-slate-400 font-mono">Internal Compliance Documents</span>
            </div>
            <h1 class="text-2xl font-extrabold text-white mt-1">Official Company Policies & Code of Conduct</h1>
            <p class="text-xs text-slate-400 mt-1">Official corporate compliance documentation covering HR Leave & Attendance Rules, IT Hardware Code, Data Privacy, and IP Protection.</p>
        </div>

        @if(in_array(session('active_role'), ['super_admin', 'admin', 'chairman', 'ceo', 'hr_manager']))
        <div class="flex items-center gap-3">
            <button @click="policyModal = true" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-500 hover:to-indigo-500 text-white font-bold text-xs shadow-lg shadow-purple-600/30 transition-all">
                + Publish Policy Document
            </button>
        </div>
        @endif
    </div>

    <!-- Policy Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($policies as $p)
        <div class="glass-panel p-6 rounded-3xl space-y-4 border border-slate-800/80 hover:border-purple-500/40 transition-all">
            <div class="flex items-center justify-between">
                <span class="px-2.5 py-0.5 rounded bg-purple-500/20 text-purple-300 font-bold uppercase text-[10px]">{{ $p->category }}</span>
                <span class="font-mono text-xs text-slate-400 font-bold">{{ $p->version }}</span>
            </div>

            <h3 class="text-lg font-bold text-white">{{ $p->title }}</h3>
            <p class="text-xs text-slate-300 leading-relaxed">{{ $p->summary }}</p>

            <div class="pt-3 border-t border-slate-800 flex items-center justify-between text-xs text-slate-400">
                <span>Last Updated: {{ $p->updated_at->format('M d, Y') }}</span>
                <span class="text-indigo-400 font-bold">Active Standard ✓</span>
            </div>
        </div>
        @empty
        <div class="md:col-span-2 glass-panel p-8 rounded-2xl text-center text-slate-400 text-xs">No active policies published.</div>
        @endforelse
    </div>

    <!-- Create Policy Modal -->
    <div x-show="policyModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md">
        <div class="glass-panel p-6 rounded-3xl w-full max-w-lg space-y-4 border border-slate-700">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <h3 class="text-lg font-bold text-white">Publish Corporate Policy Document</h3>
                <button @click="policyModal = false" class="text-slate-400 hover:text-white">✕</button>
            </div>

            <form method="POST" action="{{ route('policies.store') }}" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-semibold text-slate-300 mb-1">Policy Title</label>
                    <input type="text" name="title" required placeholder="e.g. Employee Code of Conduct" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-white">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Category</label>
                        <select name="category" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-white">
                            <option value="hr">HR & People</option>
                            <option value="security">Data & Security</option>
                            <option value="it">IT & Infrastructure</option>
                            <option value="compensation">Compensation & Taxes</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Version</label>
                        <input type="text" name="version" value="v1.0" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-white font-mono">
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-slate-300 mb-1">Policy Summary & Guidelines</label>
                    <textarea name="summary" rows="4" required placeholder="Write the policy summary..." class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-white"></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" @click="policyModal = false" class="px-4 py-2 rounded-xl bg-slate-800 text-slate-300 font-bold">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-purple-600 hover:bg-purple-500 text-white font-bold">Publish Document</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
