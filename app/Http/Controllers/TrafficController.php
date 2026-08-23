<?php

namespace App\Http\Controllers;

use App\Models\TrafficLog;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TrafficController extends Controller
{
    public function index(Request $request)
    {
        $query = TrafficLog::with('user')->orderBy('id', 'desc');

        if ($request->filled('method')) {
            $query->where('method', $request->method);
        }

        if ($request->filled('status_code')) {
            $query->where('status_code', $request->status_code);
        }

        if ($request->filled('ip_address')) {
            $query->where('ip_address', 'LIKE', '%' . $request->ip_address . '%');
        }

        if ($request->filled('path')) {
            $query->where('path', 'LIKE', '%' . $request->path . '%');
        }

        $logs = $query->paginate(30);

        // Traffic Analytics Aggregations
        $totalHits = TrafficLog::count();
        $avgResponseTime = TrafficLog::avg('response_time_ms') ?: 12.5;
        $uniqueIps = TrafficLog::distinct('ip_address')->count('ip_address');
        $errorHits = TrafficLog::where('status_code', '>=', 400)->count();

        // Method Breakdown
        $methodStats = TrafficLog::select('method', DB::raw('count(*) as count'))
            ->groupBy('method')
            ->pluck('count', 'method');

        // Top Endpoints
        $topEndpoints = TrafficLog::select('path', DB::raw('count(*) as count'), DB::raw('avg(response_time_ms) as avg_latency'))
            ->groupBy('path')
            ->orderBy('count', 'desc')
            ->take(5)
            ->get();

        // Device Breakdown
        $deviceStats = TrafficLog::select('device_type', DB::raw('count(*) as count'))
            ->groupBy('device_type')
            ->pluck('count', 'device_type');

        // Status Code Breakdown
        $statusStats = TrafficLog::select('status_code', DB::raw('count(*) as count'))
            ->groupBy('status_code')
            ->pluck('count', 'status_code');

        return view('traffic.index', compact(
            'logs', 'totalHits', 'avgResponseTime', 'uniqueIps', 'errorHits',
            'methodStats', 'topEndpoints', 'deviceStats', 'statusStats'
        ));
    }

    public function stream()
    {
        $recentLogs = TrafficLog::with('user')->orderBy('id', 'desc')->take(15)->get()->map(function ($log) {
            return [
                'id' => $log->id,
                'ip_address' => $log->ip_address,
                'method' => $log->method,
                'path' => $log->path,
                'url' => $log->url,
                'status_code' => $log->status_code,
                'response_time_ms' => floatval($log->response_time_ms),
                'device_type' => $log->device_type,
                'country' => $log->country,
                'user_name' => $log->user?->name ?? 'Guest / Public',
                'user_email' => $log->user?->email ?? '',
                'created_at_time' => $log->created_at->format('H:i:s'),
                'created_at_diff' => $log->created_at->diffForHumans(),
            ];
        });

        $totalHits = TrafficLog::count();
        $avgResponseTime = round(TrafficLog::avg('response_time_ms') ?: 12.5, 2);
        $uniqueIps = TrafficLog::distinct('ip_address')->count('ip_address');
        $errorHits = TrafficLog::where('status_code', '>=', 400)->count();

        // Requests in last 1 minute
        $requestsLastMin = TrafficLog::where('created_at', '>=', now()->subMinute())->count();

        return response()->json([
            'status' => 'success',
            'metrics' => [
                'total_hits' => $totalHits,
                'avg_latency' => $avgResponseTime,
                'unique_ips' => $uniqueIps,
                'error_hits' => $errorHits,
                'requests_last_min' => $requestsLastMin,
            ],
            'logs' => $recentLogs,
        ]);
    }

    public function purge()
    {
        TrafficLog::truncate();

        AuditLogService::log(
            'TRAFFIC_LOGS_PURGED',
            'Traffic Capture Module',
            'All database traffic telemetry records were purged.'
        );

        return back()->with('success', 'Traffic capture logs purged successfully.');
    }
}
