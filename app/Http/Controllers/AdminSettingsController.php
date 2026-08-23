<?php

namespace App\Http\Controllers;

use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminSettingsController extends Controller
{
    public function index()
    {
        $systemInfo = [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'db_driver' => DB::connection()->getDriverName(),
            'database_name' => config('database.connections.sqlite.database'),
            'database_size' => file_exists(database_path('database.sqlite')) ? number_format(filesize(database_path('database.sqlite')) / 1024, 2) . ' KB' : 'N/A',
            'memory_usage' => number_format(memory_get_usage(true) / 1024 / 1024, 2) . ' MB',
        ];

        return view('admin.settings', compact('systemInfo'));
    }

    public function clearCache()
    {
        Artisan::call('cache:clear');
        Artisan::call('view:clear');

        AuditLogService::log(
            'SYSTEM_CACHE_CLEARED',
            'Admin Console',
            'Admin cleared application and Blade template caches.'
        );

        return back()->with('success', 'Application & View Caches cleared successfully!');
    }

    public function downloadDbBackup()
    {
        $dbPath = database_path('database.sqlite');
        if (file_exists($dbPath)) {
            AuditLogService::log(
                'DB_BACKUP_DOWNLOADED',
                'Admin Console',
                'Super Admin downloaded SQLite database backup file.'
            );
            return response()->download($dbPath, 'prahlix_erp_backup_' . date('Y-m-d_H-i-s') . '.sqlite');
        }

        return back()->with('error', 'Database backup file not found.');
    }
}
