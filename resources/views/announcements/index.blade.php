@extends('layouts.app', ['title' => 'Company Broadcasts & Holidays — PRAHLIX ERP', 'pageHeader' => 'Company Broadcast Board & Holiday Calendar'])

@section('content')
<div class="space-y-6" x-data="{ postModal: false }">

    <!-- Header -->
    <div class="glass-panel p-6 rounded-2xl border-l-4 border-indigo-500 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded bg-indigo-500/20 text-indigo-300 font-mono text-xs font-bold uppercase">Enterprise Broadcast Hub</span>
                <span class="text-xs text-slate-400 font-mono">Company-wide Communications</span>
            </div>
            <h1 class="text-2xl font-extrabold text-white mt-1">Company Announcements & Holiday Calendar</h1>
            <p class="text-xs text-slate-400 mt-1">Official corporate announcements, townhall alerts, policy updates, and annual gazetted holiday schedule.</p>
        </div>

        @if(in_array(session('active_role'), ['super_admin', 'admin', 'chairman', 'ceo', 'gm', 'hr_manager']))
        <div class="flex items-center gap-3">
            <button @click="postModal = true" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-bold text-xs shadow-lg shadow-indigo-600/30 transition-all">
                + Post New Broadcast
            </button>
        </div>
        @endif
    </div>

    <!-- Main Grid: Announcements + Holiday Calendar -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Announcements Feed -->
        <div class="lg:col-span-2 space-y-4">
            <h3 class="text-lg font-bold text-white flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                <span>Latest Company Broadcasts</span>
            </h3>

            @forelse($announcements as $ann)
            <div class="glass-panel p-5 rounded-2xl space-y-3 border-l-4 {{ $ann->pinned ? 'border-amber-500 bg-slate-900/90' : 'border-indigo-500' }}">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        @if($ann->pinned)
                            <span class="px-2 py-0.5 rounded bg-amber-500/20 text-amber-300 font-bold text-[10px] uppercase">PINNED ANNOUNCEMENT</span>
                        @endif
                        <span class="px-2 py-0.5 rounded bg-indigo-500/20 text-indigo-300 font-bold text-[10px] uppercase">{{ $ann->category }}</span>
                    </div>
                    <span class="text-[11px] text-slate-400 font-mono">{{ $ann->created_at->format('M d, Y • h:i A') }}</span>
                </div>

                <h4 class="text-base font-bold text-white">{{ $ann->title }}</h4>
                <p class="text-xs text-slate-300 leading-relaxed">{{ $ann->content }}</p>

                <div class="flex items-center justify-between pt-2 border-t border-slate-800 text-xs text-slate-400">
                    <span>Posted by: <strong class="text-white">{{ $ann->author?->name ?? 'Management' }}</strong></span>
                    @if(in_array(session('active_role'), ['super_admin', 'admin']))
                    <form method="POST" action="{{ route('announcements.destroy', $ann->id) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Remove broadcast?')" class="text-rose-400 hover:text-rose-300 text-[11px] font-semibold">Delete</button>
                    </form>
                    @endif
                </div>
            </div>
            @empty
            <div class="glass-panel p-8 rounded-2xl text-center text-slate-400 text-xs">No active broadcasts.</div>
            @endforelse
        </div>

        <!-- Annual Holiday Calendar -->
        <div class="space-y-4">
            <h3 class="text-lg font-bold text-white flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span>Holiday Calendar 2026</span>
            </h3>

            <div class="glass-panel p-5 rounded-2xl space-y-3">
                @foreach($holidays as $hol)
                <div class="p-3 rounded-xl bg-slate-900/80 border border-slate-800 flex items-center justify-between text-xs">
                    <div>
                        <div class="font-bold text-white">{{ $hol->title }}</div>
                        <div class="text-[11px] text-slate-400 font-mono">{{ $hol->day }}, {{ \Carbon\Carbon::parse($hol->date)->format('M d, Y') }}</div>
                    </div>
                    <span class="px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300 font-bold uppercase text-[10px]">{{ $hol->type }}</span>
                </div>
                @endforeach
            </div>
        </div>

    </div>

    <!-- Post Modal -->
    <div x-show="postModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md">
        <div class="glass-panel p-6 rounded-3xl w-full max-w-lg space-y-4 border border-slate-700">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <h3 class="text-lg font-bold text-white">Post Official Company Broadcast</h3>
                <button @click="postModal = false" class="text-slate-400 hover:text-white">✕</button>
            </div>

            <form method="POST" action="{{ route('announcements.store') }}" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-semibold text-slate-300 mb-1">Announcement Title</label>
                    <input type="text" name="title" required placeholder="e.g. Q3 Townhall Meeting" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-white">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Category</label>
                        <select name="category" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-white">
                            <option value="event">Event / Townhall</option>
                            <option value="policy">Policy Update</option>
                            <option value="urgent">Urgent Notice</option>
                            <option value="general">General</option>
                        </select>
                    </div>

                    <div class="flex items-center gap-2 pt-6">
                        <input type="checkbox" name="pinned" id="pinCheck" class="w-4 h-4 rounded bg-slate-950 border-slate-800 text-indigo-600">
                        <label for="pinCheck" class="font-semibold text-slate-300">Pin to Top</label>
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-slate-300 mb-1">Broadcast Details</label>
                    <textarea name="content" rows="4" required placeholder="Write the details..." class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-white"></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" @click="postModal = false" class="px-4 py-2 rounded-xl bg-slate-800 text-slate-300 font-bold">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold">Publish Broadcast</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
