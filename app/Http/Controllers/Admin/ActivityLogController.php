<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(): View
    {
        $logs = ActivityLog::query()
            ->with('user')
            ->whereIn('action', [ActivityLog::ACTION_LOGIN, ActivityLog::ACTION_LOGOUT])
            ->latest('created_at')
            ->limit(100)
            ->get();

        return view('admin.activity-logs.index', [
            'logs' => $logs,
        ]);
    }
}
