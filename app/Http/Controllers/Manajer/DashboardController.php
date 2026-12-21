<?php

namespace App\Http\Controllers\Manajer;

use App\Enums\EventStatus;
use App\Enums\ItemCondition;
use App\Enums\RequestStatus;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Event;
use App\Models\Item;
use App\Models\LogisticRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $period = $request->query('period', 'month');
        $startDate = match ($period) {
            'quarter' => now()->subMonths(3)->startOfDay(),
            'ytd' => now()->startOfYear(),
            default => now()->startOfMonth(),
        };

        $totalStock = (int) Item::sum('total_stock');
        $borrowedStock = (int) Item::sum('borrowed_stock');
        $utilizationRate = $totalStock > 0 ? round(($borrowedStock / $totalStock) * 100, 1) : 0;

        $totalRequests = LogisticRequest::where('created_at', '>=', $startDate)->count();
        $approvedRequests = LogisticRequest::where('created_at', '>=', $startDate)
            ->whereIn('status', [
                RequestStatus::Approved,
                RequestStatus::Preparation,
                RequestStatus::ReadyForDistribution,
                RequestStatus::Completed,
            ])
            ->count();

        $metrics = [
            'total_inventory' => $totalStock,
            'total_events' => Event::where('created_at', '>=', $startDate)->count(),
            'utilization_rate' => $utilizationRate,
            'logistics_activity' => $totalRequests,
            'fulfillment_rate' => $totalRequests > 0 ? round(($approvedRequests / $totalRequests) * 100, 1) : 100,
        ];

        $approvalQueue = LogisticRequest::query()
            ->with(['event', 'coordinator', 'details'])
            ->whereIn('status', [RequestStatus::Submitted, RequestStatus::StockCheck])
            ->latest()
            ->limit(6)
            ->get();

        $conditionStats = [
            'baik' => Item::where('condition', ItemCondition::Baik)->count(),
            'rusak_ringan' => Item::where('condition', ItemCondition::RusakRingan)->count(),
            'rusak_berat' => Item::where('condition', ItemCondition::RusakBerat)->count(),
            'dalam_perbaikan' => Item::where('condition', ItemCondition::DalamPerbaikan)->count(),
        ];

        $monthlyTrends = LogisticRequest::query()
            ->select(DB::raw("DATE_FORMAT(created_at, '%Y-%m') as ym"), DB::raw('COUNT(*) as total'))
            ->where('created_at', '>=', now()->subMonths(5)->startOfMonth())
            ->groupBy('ym')
            ->orderBy('ym')
            ->pluck('total', 'ym')
            ->all();

        $recentActivities = ActivityLog::with('user')->latest('created_at')->limit(8)->get();

        $activeEventsCount = Event::whereIn('status', [EventStatus::Planned, EventStatus::InPreparation, EventStatus::Ongoing])->count();

        return view('manajer.dashboard', compact(
            'period',
            'metrics',
            'approvalQueue',
            'conditionStats',
            'monthlyTrends',
            'recentActivities',
            'activeEventsCount'
        ));
    }
}
