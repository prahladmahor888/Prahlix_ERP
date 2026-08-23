@extends('layouts.app', ['title' => 'Internal Helpdesk — PRAHLIX ERP', 'pageHeader' => 'Internal IT & HR Support Helpdesk'])

@section('content')
<div class="space-y-6" x-data="{ ticketModal: false }">

    <!-- Header -->
    <div class="glass-panel p-6 rounded-2xl border-l-4 border-cyan-500 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded bg-cyan-500/20 text-cyan-300 font-mono text-xs font-bold uppercase">Internal Helpdesk Engine</span>
                <span class="text-xs text-slate-400 font-mono">Hardware, Software, HR & Access Support</span>
            </div>
            <h1 class="text-2xl font-extrabold text-white mt-1">IT & HR Internal Support Helpdesk</h1>
            <p class="text-xs text-slate-400 mt-1">Log internal support requests for hardware displays, VPN credentials, software licenses, or HR queries.</p>
        </div>

        <div class="flex items-center gap-3">
            <button @click="ticketModal = true" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-cyan-600 to-indigo-600 hover:from-cyan-500 hover:to-indigo-500 text-white font-bold text-xs shadow-lg shadow-cyan-600/30 transition-all">
                + Create Support Ticket
            </button>
        </div>
    </div>

    <!-- Ticket Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="glass-card p-4 rounded-2xl border-l-4 border-cyan-500 min-w-0">
            <div class="text-slate-400 text-xs font-semibold uppercase truncate">Total Tickets Logged</div>
            <div class="text-2xl font-extrabold text-white mt-1 font-display truncate">{{ $tickets->count() }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Helpdesk Registry</div>
        </div>

        <div class="glass-card p-4 rounded-2xl border-l-4 border-amber-500 min-w-0">
            <div class="text-slate-400 text-xs font-semibold uppercase truncate">Open / In-Progress</div>
            <div class="text-2xl font-extrabold text-amber-400 mt-1 font-display truncate">{{ $tickets->whereIn('status', ['open', 'in_progress'])->count() }}</div>
            <div class="text-[11px] text-amber-300 mt-0.5">Active Queue</div>
        </div>

        <div class="glass-card p-4 rounded-2xl border-l-4 border-emerald-500 min-w-0">
            <div class="text-slate-400 text-xs font-semibold uppercase truncate">Resolved Tickets</div>
            <div class="text-2xl font-extrabold text-emerald-400 mt-1 font-display truncate">{{ $tickets->where('status', 'resolved')->count() }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Completed Issues</div>
        </div>

        <div class="glass-card p-4 rounded-2xl border-l-4 border-rose-500 min-w-0">
            <div class="text-slate-400 text-xs font-semibold uppercase truncate">High / Critical Priority</div>
            <div class="text-2xl font-extrabold text-rose-400 mt-1 font-display truncate">{{ $tickets->whereIn('priority', ['high', 'critical'])->count() }}</div>
            <div class="text-[11px] text-rose-300 mt-0.5">Urgent Escalations</div>
        </div>
    </div>

    <!-- Tickets Directory Table -->
    <div class="glass-panel p-6 rounded-2xl space-y-4">
        <h3 class="text-lg font-bold text-white">Support Tickets Queue</h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-800 text-slate-400 font-semibold uppercase text-[11px]">
                        <th class="py-3 px-4">Ticket ID</th>
                        <th class="py-3 px-4">Submitted By</th>
                        <th class="py-3 px-4">Category</th>
                        <th class="py-3 px-4">Subject & Description</th>
                        <th class="py-3 px-4">Priority</th>
                        <th class="py-3 px-4">Assigned To</th>
                        <th class="py-3 px-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($tickets as $t)
                    <tr class="hover:bg-slate-900/50 transition-colors">
                        <td class="py-3 px-4 font-mono font-bold text-cyan-400">{{ $t->ticket_number }}</td>
                        <td class="py-3 px-4 font-semibold text-white">{{ $t->user?->name }}</td>
                        <td class="py-3 px-4 font-medium uppercase text-slate-300">{{ $t->category }}</td>
                        <td class="py-3 px-4">
                            <div class="font-bold text-white">{{ $t->subject }}</div>
                            <div class="text-[11px] text-slate-400 truncate max-w-xs">{{ $t->description }}</div>
                        </td>
                        <td class="py-3 px-4">
                            @php
                                $prioColors = [
                                    'low' => 'bg-slate-500/20 text-slate-300',
                                    'medium' => 'bg-indigo-500/20 text-indigo-300',
                                    'high' => 'bg-amber-500/20 text-amber-300',
                                    'critical' => 'bg-rose-500/20 text-rose-300 font-bold',
                                ];
                            @endphp
                            <span class="px-2 py-0.5 rounded uppercase text-[10px] {{ $prioColors[$t->priority] ?? '' }}">{{ $t->priority }}</span>
                        </td>
                        <td class="py-3 px-4 font-medium text-slate-300">{{ $t->assignee?->name ?? 'Unassigned' }}</td>
                        <td class="py-3 px-4">
                            @if(in_array(session('active_role'), ['super_admin', 'admin', 'cto', 'devops', 'hr_manager']))
                            <form method="POST" action="{{ route('support.status', $t->id) }}" class="flex items-center gap-2">
                                @csrf
                                <select name="status" onchange="this.form.submit()" class="px-2 py-1 rounded bg-slate-950 border border-slate-800 text-[11px] text-white font-bold">
                                    <option value="open" {{ $t->status === 'open' ? 'selected' : '' }}>OPEN</option>
                                    <option value="in_progress" {{ $t->status === 'in_progress' ? 'selected' : '' }}>IN PROGRESS</option>
                                    <option value="resolved" {{ $t->status === 'resolved' ? 'selected' : '' }}>RESOLVED</option>
                                    <option value="closed" {{ $t->status === 'closed' ? 'selected' : '' }}>CLOSED</option>
                                </select>
                            </form>
                            @else
                                <span class="px-2 py-0.5 rounded font-bold uppercase text-[10px] {{ $t->status === 'resolved' ? 'bg-emerald-500/20 text-emerald-300' : 'bg-amber-500/20 text-amber-300' }}">
                                    {{ str_replace('_', ' ', $t->status) }}
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-slate-500 text-xs">No support tickets found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Create Ticket Modal -->
    <div x-show="ticketModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md">
        <div class="glass-panel p-6 rounded-3xl w-full max-w-lg space-y-4 border border-slate-700">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <h3 class="text-lg font-bold text-white">Create Support Ticket</h3>
                <button @click="ticketModal = false" class="text-slate-400 hover:text-white">✕</button>
            </div>

            <form method="POST" action="{{ route('support.store') }}" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-semibold text-slate-300 mb-1">Issue Subject</label>
                    <input type="text" name="subject" required placeholder="e.g. Need secondary monitor / VPN access" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-white">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Category</label>
                        <select name="category" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-white">
                            <option value="hardware">IT Hardware / Display</option>
                            <option value="software">Software / License</option>
                            <option value="payroll">Payroll Query</option>
                            <option value="hr">HR / Policy Query</option>
                            <option value="access">Cloud / Access Control</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Priority</label>
                        <select name="priority" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-white">
                            <option value="low">Low</option>
                            <option value="medium" selected>Medium</option>
                            <option value="high">High</option>
                            <option value="critical">Critical</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-slate-300 mb-1">Issue Description & Details</label>
                    <textarea name="description" rows="4" required placeholder="Describe the issue or hardware request..." class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950 border border-slate-800 text-white"></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" @click="ticketModal = false" class="px-4 py-2 rounded-xl bg-slate-800 text-slate-300 font-bold">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-cyan-600 hover:bg-cyan-500 text-white font-bold">Submit Ticket</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
