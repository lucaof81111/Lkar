<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\CarModel;
use App\Models\Color;
use App\Models\Vehicle;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'brands' => Brand::count(),
            'models' => CarModel::count(),
            'colors' => Color::count(),
            'vehicles' => Vehicle::count(),
        ];

        $recentVehicles = Vehicle::with(['brand', 'carModel', 'color'])
            ->latest('created_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentVehicles'));
    }
}
