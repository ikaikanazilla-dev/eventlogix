<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $module = $request->query('module');
        $search = trim((string) $request->query('search', ''));

        $logs = ActivityLog::query()
            ->with('user')
            ->when($module, fn ($q) => $q->where('module', $module))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('summary', 'like', "%{$search}%")
                        ->orWhere('reference_code', 'like', "%{$search}%")
                        ->orWhere('action', 'like', "%{$search}%");
                });
            })
            ->latest('created_at')
            ->paginate(25)
            ->withQueryString();

        $modules = ActivityLog::query()->distinct()->pluck('module')->sort()->values();

        return view('activity-logs.index', compact('logs', 'modules', 'module', 'search'));
    }
}
