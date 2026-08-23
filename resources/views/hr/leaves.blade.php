@extends('layouts.app', ['title' => 'Leave Management — PRAHLIX ERP', 'pageHeader' => 'Employee Leave Application & Manager Approval'])

@section('content')
<div class="space-y-6" x-data="{ applyLeaveModal: false }">

    <div class="glass-panel p-6 rounded-2xl flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-white">Leave & Attendance Hub</h1>
            <p class="text-xs text-slate-400">Apply for leave, manage manager sign-offs, and automatically sync LWP deductions with Payroll Engine.</p>
        </div>
        <button @click="applyLeaveModal = true" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-500 text-white font-bold text-xs shadow-lg shadow-rose-600/30">
            + Apply For Leave
        </button>
    </div>

    <!-- Pending Leave Approvals Queue -->
    <div class="glass-panel p-6 rounded-2xl space-y-4">
        <h3 class="text-lg font-bold text-white">Pending Leave Applications</h3>
        <div class="space-y-3">
            @forelse($pendingLeaves as $leave)
            <div class="p-4 rounded-xl bg-slate-900/80 border border-slate-800 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="font-bold text-sm text-white">{{ $leave->user->name }}</div>
                    <div class="text-xs text-slate-400 mt-1">
                        {{ $leave->leaveType->name }} | {{ $leave->start_date->format('d M Y') }} – {{ $leave->end_date->format('d M Y') }} (<strong>{{ $leave->total_days }} days</strong>)
                    </div>
                    <div class="text-xs text-slate-300 mt-1">Reason: "{{ $leave->reason }}"</div>
                </div>

                <form method="POST" action="{{ route('hr.leave.status', $leave->id) }}" class="flex items-center gap-2">
                    @csrf
                    <button type="submit" name="status" value="approved" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow-md">Approve</button>
                    <button type="submit" name="status" value="rejected" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold shadow-md">Reject</button>
                </form>
            </div>
            @empty
            <div class="text-xs text-slate-500 p-4 bg-slate-900/50 rounded-xl">No pending leave applications.</div>
            @endforelse
        </div>
    </div>

    <!-- All Leaves History Table -->
    <div class="glass-panel p-6 rounded-2xl space-y-4">
        <h3 class="text-lg font-bold text-white">Leave Application Records</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-800/80 text-slate-400 font-semibold uppercase">
                    <tr>
                        <th class="p-3">Employee</th>
                        <th class="p-3">Leave Type</th>
                        <th class="p-3">Dates</th>
                        <th class="p-3">Total Days</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Approved By</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @foreach($allLeaves as $l)
                    <tr class="hover:bg-slate-800/40">
                        <td class="p-3 font-bold text-white">{{ $l->user->name }}</td>
                        <td class="p-3 font-semibold text-indigo-400">{{ $l->leaveType->name }}</td>
                        <td class="p-3 font-mono text-slate-300">{{ $l->start_date->format('d M') }} – {{ $l->end_date->format('d M Y') }}</td>
                        <td class="p-3 font-bold text-white">{{ $l->total_days }} Days</td>
                        <td class="p-3">
                            @if($l->status === 'approved')
                                <span class="px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300 font-bold uppercase text-[10px]">Approved</span>
                            @elseif($l->status === 'rejected')
                                <span class="px-2 py-0.5 rounded bg-rose-500/20 text-rose-300 font-bold uppercase text-[10px]">Rejected</span>
                            @else
                                <span class="px-2 py-0.5 rounded bg-amber-500/20 text-amber-300 font-bold uppercase text-[10px]">Pending</span>
                            @endif
                        </td>
                        <td class="p-3 text-slate-400">{{ $l->approver?->name ?? 'Pending' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Apply Leave Modal -->
    <div x-show="applyLeaveModal" x-transition class="fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-md flex items-center justify-center p-4">
        <div @click.away="applyLeaveModal = false" class="bg-slate-900 border border-slate-800 rounded-3xl p-6 w-full max-w-lg space-y-4 shadow-2xl">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold text-white">Apply For Leave</h3>
                <button @click="applyLeaveModal = false" class="text-slate-400 hover:text-white">✕</button>
            </div>
            <form method="POST" action="{{ route('hr.leave.store') }}" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-semibold text-slate-300 mb-1">Leave Type</label>
                    <select name="leave_type_id" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-white">
                        @foreach($leaveTypes as $lt)
                            <option value="{{ $lt->id }}">{{ $lt->name }} (Allowance: {{ $lt->annual_allowance }} days)</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Start Date</label>
                        <input type="date" name="start_date" required onclick="this.showPicker && this.showPicker()" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-white cursor-pointer">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">End Date</label>
                        <input type="date" name="end_date" required onclick="this.showPicker && this.showPicker()" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-white cursor-pointer">
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-slate-300 mb-1">Reason</label>
                    <textarea name="reason" rows="3" required class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-white"></textarea>
                </div>
                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="applyLeaveModal = false" class="px-4 py-2 rounded-xl bg-slate-800 text-slate-300 font-bold">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 text-white font-bold">Submit Application</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
