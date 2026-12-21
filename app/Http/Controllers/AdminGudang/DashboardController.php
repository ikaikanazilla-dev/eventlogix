<?php

namespace App\Http\Controllers\AdminGudang;

use App\Enums\ItemCondition;
use App\Enums\RequestStatus;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Item;
use App\Models\LogisticRequest;
use App\Models\StockMovement;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $metrics = [
            'total_items' => (int) Item::sum('total_stock'),
            'available_items' => (int) Item::sum('available_stock'),
            'borrowed_items' => (int) Item::sum('borrowed_stock'),
            'damaged_items' => (int) Item::sum('damaged_stock'),
            'pending_requests' => LogisticRequest::whereIn('status', [RequestStatus::Submitted, RequestStatus::StockCheck])->count(),
        ];

        $recentRequests = LogisticRequest::query()
            ->with(['event', 'coordinator'])
            ->latest()
            ->limit(6)
            ->get();

        $lowStockItems = Item::query()
            ->with('category')
            ->whereColumn('available_stock', '<=', 'min_stock_threshold')
            ->orderBy('available_stock')
            ->limit(5)
            ->get();

        $recentMovements = StockMovement::query()
            ->with(['item', 'user'])
            ->latest()
            ->limit(6)
            ->get();

        $upcomingEvents = Event::query()
            ->where('start_date', '>=', now()->toDateString())
            ->orderBy('start_date')
            ->limit(4)
            ->get();

        $totalStockAll = max(1, $metrics['total_items']);
        $conditionStats = [
            'baik' => (int) Item::where('condition', ItemCondition::Baik)->sum('available_stock') + (int) Item::where('condition', ItemCondition::Baik)->sum('borrowed_stock'),
            'rusak_ringan' => (int) Item::where('condition', ItemCondition::RusakRingan)->sum('total_stock'),
            'rusak_berat' => (int) Item::whereIn('condition', [ItemCondition::RusakBerat, ItemCondition::DalamPerbaikan])->sum('total_stock'),
            'total' => $totalStockAll,
        ];

        return view('admin-gudang.dashboard', compact(
            'metrics',
            'recentRequests',
            'lowStockItems',
            'recentMovements',
            'upcomingEvents',
            'conditionStats'
        ));
    }
}
