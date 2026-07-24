<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;

class LogController extends Controller
{
    public function index()
    {
        $logs = ActivityLog::with('user')->latest()->paginate(30);
        return view('admin.logs.index', compact('logs'));
    }

    public function export()
    {
        $logs = ActivityLog::with('user')->latest()->get();
        $csv = "ID,User,Action,Model,Model ID,IP,Date\n";
        foreach ($logs as $log) {
            $csv .= implode(',', [
                $log->id,
                $log->user?->name ?? 'System',
                $log->action,
                $log->model ?? '',
                $log->model_id ?? '',
                $log->ip_address ?? '',
                $log->created_at->format('Y-m-d H:i:s'),
            ]) . "\n";
        }
        return response($csv, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="activity-logs.csv"',
        ]);
    }
}