@extends('layouts.app', ['title' => 'My Account Profile — PRAHLIX ERP', 'pageHeader' => 'Employee Profile & Security Settings'])

@section('content')
<div class="space-y-6">

    <!-- Profile Header Card -->
    <div class="glass-panel p-6 rounded-2xl flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-indigo-600 to-purple-600 flex items-center justify-center font-bold text-white text-2xl font-display shadow-lg shadow-indigo-500/30">
                {{ strtoupper(substr($user->name, 0, 2)) }}
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-2xl font-extrabold text-white">{{ $user->name }}</h1>
                    <span class="px-2.5 py-0.5 rounded bg-indigo-900/60 text-indigo-300 font-mono text-xs font-bold uppercase">{{ $user->employee_id ?? 'PRX-001' }}</span>
                </div>
                <p class="text-xs text-slate-400 mt-1">{{ $user->designation ?? 'Team Member' }} | {{ $user->department ?? 'General' }}</p>
                <div class="text-xs text-slate-400 mt-0.5">Email: <span class="text-slate-200 font-semibold">{{ $user->email }}</span></div>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <span class="px-3 py-1.5 rounded-xl bg-emerald-500/20 text-emerald-300 font-bold text-xs uppercase border border-emerald-500/30">
                Account Status: {{ strtoupper($user->status) }}
            </span>
        </div>
    </div>

    <!-- Info Grid & Change Password -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Employment & Statutory Data -->
        <div class="lg:col-span-2 space-y-6">
            
            <div class="glass-panel p-6 rounded-2xl space-y-4">
                <h3 class="text-lg font-bold text-white">Employment & Compensation Profile</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="p-3 rounded-xl bg-slate-900/80 border border-slate-800">
                        <div class="text-slate-400">Monthly Gross CTC</div>
                        <div class="text-2xl font-extrabold text-emerald-400 mt-1">₹{{ number_format($user->monthly_gross) }}</div>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-900/80 border border-slate-800">
                        <div class="text-slate-400">Reporting Line Manager</div>
                        <div class="text-lg font-bold text-white mt-1">{{ $user->manager?->name ?? 'Executive Governance' }}</div>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-900/80 border border-slate-800">
                        <div class="text-slate-400">PAN Card Number</div>
                        <div class="text-base font-bold font-mono text-white mt-1">{{ $user->pan_number ?? 'AAACP1234F' }}</div>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-900/80 border border-slate-800">
                        <div class="text-slate-400">PF Account Number</div>
                        <div class="text-base font-bold font-mono text-white mt-1">{{ $user->pf_account_no ?? 'PF-PRX-9981' }}</div>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-900/80 border border-slate-800">
                        <div class="text-slate-400">Bank Account Number</div>
                        <div class="text-base font-bold font-mono text-white mt-1">{{ $user->bank_account_no ?? 'XXXX-XXXX-9876' }}</div>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-900/80 border border-slate-800">
                        <div class="text-slate-400">Bank IFSC Code</div>
                        <div class="text-base font-bold font-mono text-white mt-1">{{ $user->bank_ifsc ?? 'HDFC0001234' }}</div>
                    </div>
                </div>
            </div>

            <!-- Assigned Hardware Assets -->
            <div class="glass-panel p-6 rounded-2xl space-y-4">
                <h3 class="text-lg font-bold text-white">Assigned IT Assets</h3>
                <div class="space-y-3 text-xs">
                    @forelse($user->assignedAssets as $ast)
                    <div class="p-3 rounded-xl bg-slate-900/80 border border-slate-800 flex items-center justify-between">
                        <div>
                            <div class="font-bold text-white">{{ $ast->name }}</div>
                            <div class="text-slate-400">Serial: <span class="font-mono">{{ $ast->serial_number ?? 'N/A' }}</span> | MAC: <span class="font-mono">{{ $ast->mac_address ?? 'N/A' }}</span></div>
                        </div>
                        <span class="px-2 py-0.5 rounded bg-amber-500/20 text-amber-300 font-bold uppercase text-[10px]">{{ $ast->asset_tag }}</span>
                    </div>
                    @empty
                    <div class="text-xs text-slate-500 p-3 bg-slate-900/50 rounded-xl">No physical hardware assigned.</div>
                    @endforelse
                </div>
            </div>

        </div>

        <!-- Change Password Card with Real-time Strength Meter -->
        <div class="glass-panel p-6 rounded-2xl space-y-4" x-data="{
            currentPass: '',
            newPass: '',
            confirmPass: '',
            showCurrent: false,
            showNew: false,
            showConfirm: false,
            get lengthOk() { return this.newPass.length >= 8; },
            get uppercaseOk() { return /[A-Z]/.test(this.newPass); },
            get numberOk() { return /[0-9]/.test(this.newPass); },
            get specialOk() { return /[@$!%*?&]/.test(this.newPass); },
            get score() {
                if (!this.newPass) return 0;
                let s = 0;
                if (this.lengthOk) s++;
                if (this.uppercaseOk) s++;
                if (this.numberOk) s++;
                if (this.specialOk) s++;
                return s;
            },
            get strengthLabel() {
                if (this.score === 0) return 'Enter New Password';
                if (this.score === 1) return 'Weak Password';
                if (this.score === 2) return 'Fair Password';
                if (this.score === 3) return 'Good Password';
                return 'Strong Password';
            },
            get strengthColor() {
                if (this.score === 1) return 'text-rose-400';
                if (this.score === 2) return 'text-amber-400';
                if (this.score === 3) return 'text-cyan-400';
                if (this.score === 4) return 'text-emerald-400';
                return 'text-slate-400';
            }
        }">
            <h3 class="text-lg font-bold text-white">Security & Password Management</h3>

            <form method="POST" action="{{ route('profile.password') }}" class="space-y-4 text-xs">
                @csrf
                
                <!-- Current Password -->
                <div>
                    <label class="block font-semibold text-slate-300 mb-1">Current Password</label>
                    <div class="relative">
                        <input :type="showCurrent ? 'text' : 'password'" 
                               name="current_password" 
                               x-model="currentPass"
                               required 
                               placeholder="Enter your current password" 
                               class="w-full px-3.5 py-2.5 pr-10 rounded-xl bg-slate-950 border border-slate-800 text-white focus:border-indigo-500 transition-colors">
                        <button type="button" @click="showCurrent = !showCurrent" class="absolute right-3 top-3 text-slate-400 hover:text-white">
                            <span x-text="showCurrent ? '🙈' : '👁️'"></span>
                        </button>
                    </div>
                </div>

                <!-- New Password -->
                <div>
                    <label class="block font-semibold text-slate-300 mb-1">New Password</label>
                    <div class="relative">
                        <input :type="showNew ? 'text' : 'password'" 
                               name="password" 
                               x-model="newPass"
                               required 
                               placeholder="Minimum 8 characters" 
                               class="w-full px-3.5 py-2.5 pr-10 rounded-xl bg-slate-950 border border-slate-800 text-white focus:border-indigo-500 transition-colors">
                        <button type="button" @click="showNew = !showNew" class="absolute right-3 top-3 text-slate-400 hover:text-white">
                            <span x-text="showNew ? '🙈' : '👁️'"></span>
                        </button>
                    </div>

                    <!-- Password Strength Segment Progress Bar -->
                    <div class="mt-2 space-y-1.5" x-show="newPass">
                        <div class="flex items-center justify-between text-[11px]">
                            <span class="text-slate-400 font-medium">Strength:</span>
                            <span class="font-bold" :class="strengthColor" x-text="strengthLabel"></span>
                        </div>

                        <div class="grid grid-cols-4 gap-1.5">
                            <div class="h-1.5 rounded-full transition-all duration-300" :class="score >= 1 ? (score === 1 ? 'bg-rose-500' : (score === 2 ? 'bg-amber-500' : (score === 3 ? 'bg-cyan-500' : 'bg-emerald-500'))) : 'bg-slate-800'"></div>
                            <div class="h-1.5 rounded-full transition-all duration-300" :class="score >= 2 ? (score === 2 ? 'bg-amber-500' : (score === 3 ? 'bg-cyan-500' : 'bg-emerald-500')) : 'bg-slate-800'"></div>
                            <div class="h-1.5 rounded-full transition-all duration-300" :class="score >= 3 ? (score === 3 ? 'bg-cyan-500' : 'bg-emerald-500') : 'bg-slate-800'"></div>
                            <div class="h-1.5 rounded-full transition-all duration-300" :class="score >= 4 ? 'bg-emerald-500' : 'bg-slate-800'"></div>
                        </div>

                        <!-- Rule Criteria Badges -->
                        <div class="grid grid-cols-2 gap-1 pt-1 text-[10px]">
                            <div class="flex items-center gap-1.5" :class="lengthOk ? 'text-emerald-400 font-bold' : 'text-slate-500'">
                                <span x-text="lengthOk ? '✓' : '○'"></span>
                                <span>8+ Characters</span>
                            </div>
                            <div class="flex items-center gap-1.5" :class="uppercaseOk ? 'text-emerald-400 font-bold' : 'text-slate-500'">
                                <span x-text="uppercaseOk ? '✓' : '○'"></span>
                                <span>Uppercase (A-Z)</span>
                            </div>
                            <div class="flex items-center gap-1.5" :class="numberOk ? 'text-emerald-400 font-bold' : 'text-slate-500'">
                                <span x-text="numberOk ? '✓' : '○'"></span>
                                <span>Number (0-9)</span>
                            </div>
                            <div class="flex items-center gap-1.5" :class="specialOk ? 'text-emerald-400 font-bold' : 'text-slate-500'">
                                <span x-text="specialOk ? '✓' : '○'"></span>
                                <span>Special Symbol (@$!)</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Confirm Password -->
                <div>
                    <label class="block font-semibold text-slate-300 mb-1">Confirm New Password</label>
                    <div class="relative">
                        <input :type="showConfirm ? 'text' : 'password'" 
                               name="password_confirmation" 
                               x-model="confirmPass"
                               required 
                               placeholder="Re-enter new password" 
                               class="w-full px-3.5 py-2.5 pr-10 rounded-xl bg-slate-950 border border-slate-800 text-white focus:border-indigo-500 transition-colors">
                        <button type="button" @click="showConfirm = !showConfirm" class="absolute right-3 top-3 text-slate-400 hover:text-white">
                            <span x-text="showConfirm ? '🙈' : '👁️'"></span>
                        </button>
                    </div>

                    <!-- Password Match Alert -->
                    <div class="mt-1.5 text-[11px] font-bold" x-show="confirmPass">
                        <span x-show="newPass === confirmPass" class="text-emerald-400">✓ Passwords Match</span>
                        <span x-show="newPass !== confirmPass" class="text-rose-400">✕ Passwords Do Not Match</span>
                    </div>
                </div>

                <button type="submit" 
                        :disabled="score < 2 || newPass !== confirmPass"
                        :class="score >= 2 && newPass === confirmPass ? 'bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-600/30' : 'bg-slate-800 text-slate-500 cursor-not-allowed'"
                        class="w-full py-3 rounded-xl font-bold text-xs transition-all">
                    Update Account Password
                </button>
            </form>
        </div>

    </div>

</div>
@endsection
