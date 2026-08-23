@extends('layouts.app', ['title' => 'Notifications — PRAHLIX ERP', 'pageHeader' => 'Notification Center'])

@section('content')
<div class="space-y-6">

    <div class="glass-panel p-6 rounded-2xl">
        <h1 class="text-2xl font-extrabold text-white">System Notifications & Alerts</h1>
        <p class="text-xs text-slate-400">In-app notifications for payroll approvals, payslip availability, leave status, and critical bug assignments.</p>
    </div>

    <div class="glass-panel p-6 rounded-2xl space-y-3">
        @forelse($notifications as $notif)
        <div class="p-4 rounded-xl bg-slate-900/80 border border-slate-800 flex items-center justify-between">
            <div class="space-y-1">
                <div class="flex items-center gap-2">
                    <span class="font-bold text-sm text-white">{{ $notif->title }}</span>
                    @if(!$notif->is_read)
                        <span class="px-2 py-0.5 rounded bg-rose-500 text-white font-bold text-[9px] uppercase">New</span>
                    @endif
                </div>
                <div class="text-xs text-slate-300">{{ $notif->message }}</div>
                <div class="text-[10px] text-slate-500 font-mono">{{ $notif->created_at->diffForHumans() }}</div>
            </div>

            @if(!$notif->is_read)
            <form method="POST" action="{{ route('notifications.read', $notif->id) }}">
                @csrf
                <button type="submit" class="px-3 py-1.5 rounded-lg bg-indigo-600/30 hover:bg-indigo-600 text-indigo-300 hover:text-white text-xs font-bold">Mark Read</button>
            </form>
            @endif
        </div>
        @empty
        <div class="text-xs text-slate-500 p-6 text-center">No notifications in your inbox.</div>
        @endforelse
    </div>

</div>
@endsection
