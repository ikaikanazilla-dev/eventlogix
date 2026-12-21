<?php

namespace App\Http\Controllers;

use App\Enums\DistributionStatus;
use App\Enums\ItemCondition;
use App\Models\Distribution;
use App\Models\Item;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_assets' => Item::sum('total_stock'),
            'available_assets' => Item::sum('available_stock'),
            'deliveries_total' => Distribution::count(),
            'deliveries_completed' => Distribution::whereIn('status', [DistributionStatus::Delivered, DistributionStatus::Received, DistributionStatus::Returned])->count(),
            'damaged_assets' => Item::where('condition', '!=', ItemCondition::Baik)->count(),
        ];

        return view('landing.index', compact('stats'));
    }
}
