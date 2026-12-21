<?php

namespace App\Http\Controllers\PetugasLapangan;

use App\Enums\DistributionStatus;
use App\Http\Controllers\Controller;
use App\Models\Distribution;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $base = Distribution::where('field_officer_id', $user->id);

        $metrics = [
            'assigned_tasks' => (clone $base)->count(),
            'pending_pickups' => (clone $base)->where('status', DistributionStatus::Ready)->count(),
            'in_transit' => (clone $base)->whereIn('status', [DistributionStatus::PickedUp, DistributionStatus::InTransit])->count(),
            'delivered_handover' => (clone $base)->whereIn('status', [DistributionStatus::Delivered, DistributionStatus::Received])->count(),
            'returned_tasks' => (clone $base)->where('status', DistributionStatus::Returned)->count(),
        ];

        $activeTasks = Distribution::query()
            ->with(['event', 'logisticRequest.borrowing', 'details.item'])
            ->where('field_officer_id', $user->id)
            ->whereNotIn('status', [DistributionStatus::Returned])
            ->orderBy('delivery_date')
            ->limit(8)
            ->get();

        $completedHistory = Distribution::query()
            ->with(['event'])
            ->where('field_officer_id', $user->id)
            ->whereIn('status', [DistributionStatus::Received, DistributionStatus::Returned])
            ->latest('updated_at')
            ->limit(5)
            ->get();

        return view('petugas-lapangan.dashboard', compact('metrics', 'activeTasks', 'completedHistory'));
    }
}
