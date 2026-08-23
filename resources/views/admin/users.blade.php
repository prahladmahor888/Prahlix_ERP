@extends('layouts.app', ['title' => 'User Management — PRAHLIX ERP', 'pageHeader' => 'User Directory & Role RBAC Management'])

@section('content')
<div class="space-y-6" x-data="{ createModal: false, editModal: false, activeUser: null }">

    <div class="glass-panel p-6 rounded-2xl flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-white">Employee Directory & Role RBAC</h1>
            <p class="text-xs text-slate-400">Manage employee accounts, assign role permissions, update compensation CTC details, and toggle access.</p>
        </div>
        <button @click="createModal = true" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-rose-600 to-indigo-600 hover:from-rose-500 hover:to-indigo-500 text-white font-bold text-xs shadow-lg shadow-rose-600/30">
            + Register New Employee
        </button>
    </div>

    <!-- Users Table -->
    <div class="glass-panel p-6 rounded-2xl space-y-4">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-800/80 text-slate-400 font-semibold uppercase">
                    <tr>
                        <th class="p-3">Employee ID</th>
                        <th class="p-3">Full Name & Email</th>
                        <th class="p-3">Assigned Role</th>
                        <th class="p-3">Designation & Department</th>
                        <th class="p-3">Monthly Gross (CTC)</th>
                        <th class="p-3">Reporting Manager</th>
                        <th class="p-3">Status</th>
                        <th class="p-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @foreach($users as $u)
                    <tr class="hover:bg-slate-800/40">
                        <td class="p-3 font-mono font-bold text-indigo-400">{{ $u->employee_id ?? 'PRX-00' . $u->id }}</td>
                        <td class="p-3 font-bold text-white">
                            {{ $u->name }}
                            <div class="text-[10px] text-slate-400 font-normal">{{ $u->email }}</div>
                        </td>
                        <td class="p-3">
                            <span class="px-2.5 py-1 rounded font-mono font-bold text-[10px] uppercase bg-indigo-900/60 text-indigo-300 border border-indigo-500/30">
                                {{ $u->roles->first()?->name ?? 'Developer' }}
                            </span>
                        </td>
                        <td class="p-3">
                            <div class="font-semibold text-white">{{ $u->designation ?? 'N/A' }}</div>
                            <div class="text-[10px] text-slate-400">{{ $u->department ?? 'General' }}</div>
                        </td>
                        <td class="p-3 font-extrabold text-emerald-400 text-sm">₹{{ number_format($u->monthly_gross) }}</td>
                        <td class="p-3 text-slate-300">{{ $u->manager?->name ?? 'Executive' }}</td>
                        <td class="p-3">
                            <span class="px-2 py-0.5 rounded font-bold uppercase text-[10px] {{ $u->status === 'active' ? 'bg-emerald-500/20 text-emerald-300' : 'bg-rose-500/20 text-rose-300' }}">
                                {{ $u->status }}
                            </span>
                        </td>
                        <td class="p-3 text-right space-x-2">
                            <form method="POST" action="{{ route('admin.users.toggle-status', $u->id) }}" class="inline">
                                @csrf
                                <button type="submit" class="px-2.5 py-1 rounded bg-slate-800 hover:bg-slate-700 text-slate-300 text-[10px] font-bold">
                                    {{ $u->status === 'active' ? 'Deactivate' : 'Activate' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Create User Modal -->
    <div x-show="createModal" x-transition class="fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-md flex items-center justify-center p-4">
        <div @click.away="createModal = false" class="bg-slate-900 border border-slate-800 rounded-3xl p-6 w-full max-w-xl space-y-4 shadow-2xl">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-bold text-white">Register New Employee Account</h3>
                <button @click="createModal = false" class="text-slate-400 hover:text-white">✕</button>
            </div>

            <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4 text-xs">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Full Name</label>
                        <input type="text" name="name" required placeholder="John Doe" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-white">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Company Email</label>
                        <input type="email" name="email" required placeholder="john@prahlix.com" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-white">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Password</label>
                        <input type="password" name="password" required value="password" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-white">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Assign Role</label>
                        <select name="role_id" required class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-white">
                            @foreach($roles as $r)
                                <option value="{{ $r->id }}">{{ $r->name }} ({{ $r->tier }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Designation</label>
                        <input type="text" name="designation" placeholder="Senior Backend Developer" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-white">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Department</label>
                        <input type="text" name="department" placeholder="Engineering" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-white">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Monthly Gross Salary (₹)</label>
                        <input type="number" name="monthly_gross" required value="120000" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-white font-bold text-emerald-400">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Reporting Manager</label>
                        <select name="manager_id" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-white">
                            <option value="">None (Executive)</option>
                            @foreach($managers as $m)
                                <option value="{{ $m->id }}">{{ $m->name }} ({{ $m->designation }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Bank Account Number</label>
                        <input type="text" name="bank_account_no" placeholder="50200012345678" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-white font-mono">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">PF Account Number</label>
                        <input type="text" name="pf_account_no" placeholder="PF-PRX-1298" class="w-full px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-white font-mono">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="createModal = false" class="px-4 py-2 rounded-xl bg-slate-800 text-slate-300 font-bold">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 text-white font-bold">Create Account</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
