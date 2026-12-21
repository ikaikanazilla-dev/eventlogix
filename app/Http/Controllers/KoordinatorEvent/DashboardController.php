<?php

namespace App\Http\Controllers\KoordinatorEvent;

use App\Enums\DistributionStatus;
use App\Enums\EventStatus;
use App\Enums\RequestStatus;
use App\Http\Controllers\Controller;
use App\Models\Distribution;
use App\Models\Event;
use App\Models\Item;
use App\Models\LogisticRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $metrics = [
            'active_events' => Event::where('coordinator_id', $user->id)
                ->whereNotIn('status', [EventStatus::Completed, EventStatus::Cancelled])
                ->count(),
            'total_requests' => LogisticRequest::where('coordinator_id', $user->id)->count(),
            'pending_requests' => LogisticRequest::where('coordinator_id', $user->id)
                ->whereIn('status', [RequestStatus::Submitted, RequestStatus::StockCheck])
                ->count(),
            'active_distributions' => Distribution::whereHas('event', fn ($q) => $q->where('coordinator_id', $user->id))
                ->whereIn('status', [DistributionStatus::Ready, DistributionStatus::PickedUp, DistributionStatus::InTransit])
                ->count(),
            'completed_requests' => LogisticRequest::where('coordinator_id', $user->id)
                ->where('status', RequestStatus::Completed)
                ->count(),
        ];

        $myEvents = Event::query()
            ->where('coordinator_id', $user->id)
            ->orderBy('start_date')
            ->limit(6)
            ->get();

        $recentRequests = LogisticRequest::query()
            ->with(['event', 'details'])
            ->where('coordinator_id', $user->id)
            ->latest()
            ->limit(6)
            ->get();

        $availableItems = Item::query()
            ->with('category')
            ->where('available_stock', '>', 0)
            ->orderByDesc('available_stock')
            ->limit(6)
            ->get();

        return view('koordinator-event.dashboard', compact('metrics', 'myEvents', 'recentRequests', 'availableItems'));
    }
}
