@extends('layouts.app', ['title' => 'Live Traffic Telemetry — PRAHLIX ERP', 'pageHeader' => 'Live Web Traffic Telemetry Monitoring'])

@section('content')
<div class="space-y-6" x-data="{
    autoRefresh: true,
    refreshInterval: null,
    totalHits: {{ $totalHits }},
    avgLatency: {{ number_format($avgResponseTime, 2) }},
    uniqueIps: {{ $uniqueIps }},
    errorHits: {{ $errorHits }},
    requestsLastMin: 0,
    liveLogs: [],
    init() {
        this.fetchStream();
        this.startPolling();
    },
    startPolling() {
        if (this.refreshInterval) clearInterval(this.refreshInterval);
        this.refreshInterval = setInterval(() => {
            if (this.autoRefresh) {
                this.fetchStream();
            }
        }, 3000);
    },
    async fetchStream() {
        try {
            const res = await fetch('{{ route('traffic.stream') }}');
            if (res.ok) {
                const data = await res.json();
                this.totalHits = data.metrics.total_hits;
                this.avgLatency = data.metrics.avg_latency;
                this.uniqueIps = data.metrics.unique_ips;
                this.errorHits = data.metrics.error_hits;
                this.requestsLastMin = data.metrics.requests_last_min;
                this.liveLogs = data.logs;
            }
        } catch (e) {
            console.error('Traffic stream error:', e);
        }
    }
}">

    <!-- Header & Live Stream Controls -->
    <div class="glass-panel p-6 rounded-2xl border-l-4 border-cyan-500 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded bg-cyan-500/20 text-cyan-300 font-mono text-xs font-bold uppercase flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-ping" x-show="autoRefresh"></span>
                    <span>Live Monitoring Active</span>
                </span>
                <span class="text-xs text-slate-400 font-mono">Real-Time Polling (3s)</span>
            </div>
            <h1 class="text-2xl font-extrabold text-white mt-1">Live Web Traffic Telemetry Monitoring</h1>
            <p class="text-xs text-slate-400 mt-1">Inspecting real-time HTTP requests, response execution latency (ms), device signatures, and status codes.</p>
        </div>

        <div class="flex items-center gap-3">
            <button @click="autoRefresh = !autoRefresh; if (autoRefresh) startPolling();" 
                    :class="autoRefresh ? 'bg-emerald-600/30 text-emerald-300 border-emerald-500/40' : 'bg-slate-800 text-slate-400 border-slate-700'"
                    class="px-4 py-2 rounded-xl border text-xs font-bold transition-all flex items-center gap-2">
                <span class="w-2 h-2 rounded-full" :class="autoRefresh ? 'bg-emerald-400 animate-pulse' : 'bg-slate-500'"></span>
                <span x-text="autoRefresh ? 'Live Refresh: ON (3s)' : 'Live Refresh: PAUSED'"></span>
            </button>

            <form method="POST" action="{{ route('traffic.purge') }}" onsubmit="return confirm('Purge all captured traffic logs?')">
                @csrf
                <button type="submit" class="px-4 py-2 rounded-xl bg-rose-900/60 hover:bg-rose-800 text-rose-300 border border-rose-500/30 text-xs font-bold">
                    Purge Logs
                </button>
            </form>
        </div>
    </div>

    <!-- Live Telemetry KPI Metrics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="glass-card p-4 rounded-2xl border-l-4 border-cyan-500 min-w-0">
            <div class="text-slate-400 text-xs font-semibold uppercase truncate">Total Captured Hits</div>
            <div class="text-xl sm:text-2xl font-extrabold text-white mt-1 font-display truncate" x-text="Number(totalHits).toLocaleString()">{{ number_format($totalHits) }}</div>
            <div class="text-[11px] text-cyan-300 mt-0.5 truncate">Middleware Telemetry</div>
        </div>

        <div class="glass-card p-4 rounded-2xl border-l-4 border-emerald-500 min-w-0">
            <div class="text-slate-400 text-xs font-semibold uppercase truncate">Avg Latency</div>
            <div class="text-xl sm:text-2xl font-extrabold text-emerald-400 mt-1 font-display truncate"><span x-text="avgLatency"></span> ms</div>
            <div class="text-[11px] text-slate-400 mt-0.5 truncate">Server Execution Time</div>
        </div>

        <div class="glass-card p-4 rounded-2xl border-l-4 border-indigo-500 min-w-0">
            <div class="text-slate-400 text-xs font-semibold uppercase truncate">Unique Visitors</div>
            <div class="text-xl sm:text-2xl font-extrabold text-indigo-400 mt-1 font-display truncate" x-text="Number(uniqueIps).toLocaleString()">{{ number_format($uniqueIps) }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5 truncate">Unique IP Addresses</div>
        </div>

        <div class="glass-card p-4 rounded-2xl border-l-4 border-purple-500 min-w-0">
            <div class="text-slate-400 text-xs font-semibold uppercase truncate">Traffic Rate</div>
            <div class="text-xl sm:text-2xl font-extrabold text-purple-400 mt-1 font-display truncate"><span x-text="requestsLastMin"></span> req/min</div>
            <div class="text-[11px] text-purple-300 mt-0.5 truncate">Active Velocity</div>
        </div>

        <div class="glass-card p-4 rounded-2xl border-l-4 border-rose-500 min-w-0">
            <div class="text-slate-400 text-xs font-semibold uppercase truncate">HTTP Error Hits</div>
            <div class="text-xl sm:text-2xl font-extrabold text-rose-400 mt-1 font-display truncate" x-text="Number(errorHits).toLocaleString()">{{ number_format($errorHits) }}</div>
            <div class="text-[11px] text-rose-300 mt-0.5 truncate">4xx / 5xx Exceptions</div>
        </div>
    </div>

    <!-- Live Stream Table & Filter Bar -->
    <div class="glass-panel p-6 rounded-2xl space-y-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <h3 class="text-lg font-bold text-white">Real-Time Telemetry Stream</h3>
                <span class="px-2.5 py-0.5 rounded bg-indigo-500/20 text-indigo-300 font-mono text-[11px] font-bold">Auto-Updating</span>
            </div>
            <button @click="fetchStream()" class="px-3 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-bold flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                <span>Manual Refresh</span>
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-800/80 text-slate-400 font-semibold uppercase">
                    <tr>
                        <th class="p-3">Timestamp</th>
                        <th class="p-3">Method</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Path Endpoint</th>
                        <th class="p-3">Authenticated User</th>
                        <th class="p-3">Client IP & Region</th>
                        <th class="p-3">Execution Latency</th>
                        <th class="p-3">Device</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    <template x-for="log in liveLogs" :key="log.id">
                        <tr class="hover:bg-slate-800/40 transition-all">
                            <td class="p-3 font-mono text-slate-400 whitespace-nowrap">
                                <span x-text="log.created_at_time"></span>
                                <div class="text-[10px] text-slate-500" x-text="log.created_at_diff"></div>
                            </td>
                            <td class="p-3">
                                <span class="px-2 py-0.5 rounded font-mono font-bold text-[10px] uppercase bg-slate-900 border border-slate-700 text-cyan-400" x-text="log.method"></span>
                            </td>
                            <td class="p-3">
                                <span class="px-2 py-0.5 rounded font-mono font-bold text-[10px]"
                                      :class="log.status_code >= 400 ? 'bg-rose-500/20 text-rose-300 border border-rose-500/30' : (log.status_code >= 300 ? 'bg-amber-500/20 text-amber-300' : 'bg-emerald-500/20 text-emerald-300')"
                                      x-text="log.status_code"></span>
                            </td>
                            <td class="p-3">
                                <div class="font-mono font-bold text-white max-w-xs truncate" x-text="log.path"></div>
                                <div class="text-[10px] text-slate-500 font-mono truncate max-w-xs" x-text="log.url"></div>
                            </td>
                            <td class="p-3">
                                <div class="font-bold text-white" x-text="log.user_name"></div>
                                <div class="text-[10px] text-slate-400" x-text="log.user_email"></div>
                            </td>
                            <td class="p-3 font-mono text-slate-400 text-[11px]">
                                <div x-text="log.ip_address"></div>
                                <div class="text-[10px] text-slate-500" x-text="log.country"></div>
                            </td>
                            <td class="p-3 font-mono font-bold"
                                :class="log.response_time_ms > 100 ? 'text-amber-400' : 'text-emerald-400'">
                                <span x-text="log.response_time_ms.toFixed(2)"></span> ms
                            </td>
                            <td class="p-3 text-slate-300">
                                <span class="px-2 py-0.5 rounded bg-slate-900 text-slate-300 text-[10px] font-semibold border border-slate-800" x-text="log.device_type"></span>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Analytics Breakdown -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Top Requested Endpoints -->
        <div class="lg:col-span-2 glass-panel p-6 rounded-2xl space-y-4">
            <h3 class="text-lg font-bold text-white">Top Requested Endpoints & Latencies</h3>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="bg-slate-800/80 text-slate-400 font-semibold uppercase">
                        <tr>
                            <th class="p-3">Endpoint Path</th>
                            <th class="p-3 text-center">Hit Count</th>
                            <th class="p-3 text-right">Avg Latency</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @foreach($topEndpoints as $ep)
                        <tr class="hover:bg-slate-800/40">
                            <td class="p-3 font-mono font-bold text-indigo-300">{{ $ep->path }}</td>
                            <td class="p-3 text-center font-bold text-white">{{ number_format($ep->count) }}</td>
                            <td class="p-3 text-right font-mono text-emerald-400">{{ number_format($ep->avg_latency, 2) }} ms</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- HTTP Methods & Devices Breakdown -->
        <div class="glass-panel p-6 rounded-2xl space-y-4">
            <h3 class="text-lg font-bold text-white">Traffic Breakdown</h3>

            <div class="space-y-4 text-xs">
                <div>
                    <div class="text-slate-400 font-semibold mb-2">HTTP Methods</div>
                    <div class="flex flex-wrap gap-2">
                        @foreach($methodStats as $m => $cnt)
                        <div class="px-3 py-1.5 rounded-xl bg-slate-900 border border-slate-800 flex items-center gap-2">
                            <span class="font-mono font-bold uppercase text-indigo-400">{{ $m }}</span>
                            <span class="text-white font-extrabold">{{ $cnt }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div>
                    <div class="text-slate-400 font-semibold mb-2">Device Categories</div>
                    <div class="flex flex-wrap gap-2">
                        @foreach($deviceStats as $d => $cnt)
                        <div class="px-3 py-1.5 rounded-xl bg-slate-900 border border-slate-800 flex items-center gap-2">
                            <span class="text-slate-300">{{ $d }}</span>
                            <span class="text-emerald-400 font-bold">{{ $cnt }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div>
                    <div class="text-slate-400 font-semibold mb-2">HTTP Status Codes</div>
                    <div class="flex flex-wrap gap-2">
                        @foreach($statusStats as $code => $cnt)
                        <div class="px-3 py-1.5 rounded-xl bg-slate-900 border border-slate-800 flex items-center gap-2">
                            <span class="font-mono font-bold {{ $code >= 400 ? 'text-rose-400' : 'text-emerald-400' }}">{{ $code }}</span>
                            <span class="text-white font-bold">{{ $cnt }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
