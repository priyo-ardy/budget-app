<?php

namespace App\Http\Controllers\Logs;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;
use Inertia\Inertia;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    public function index()
    {
        $logs = Activity::with('causer')
            ->latest()
            ->paginate(20)
            ->through(function ($log) {
                return [
                    'id' => $log->id,
                    'description' => $log->description,
                    'causer' => $log->causer ? $log->causer->name : 'System/Guest',
                    'properties' => $log->properties,
                    'created_at' => $log->created_at
                ];
            });

        return Inertia::render('ActivityLogs/List', [
            'logs' => $logs
        ]);
    }
}
