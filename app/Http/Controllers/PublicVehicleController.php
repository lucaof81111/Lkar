<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class PublicVehicleController extends Controller
{
    public function index(Request $request)
    {
        $brands = Brand::orderBy('name')
            ->withCount([
                'vehicles as vehicles_count' => fn ($query) => $query->published(),
            ])
            ->get();

        $filters = $request->only(['brand', 'term']);

        $vehiclesQuery = Vehicle::with(['brand', 'carModel', 'color'])
            ->published();

        if ($request->filled('brand')) {
            $vehiclesQuery->where('brand_id', $request->integer('brand'));
        }

        if ($request->filled('term')) {
            $term = $request->get('term');
            $vehiclesQuery->where(function ($query) use ($term) {
                $query->whereHas('carModel', fn ($q) => $q->where('name', 'like', "%{$term}%"))
                    ->orWhere('version', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%");
            });
        }

        $vehicles = $vehiclesQuery
            ->latest('created_at')
            ->paginate(9)
            ->withQueryString();

        return view('public.vehicles.index', compact('vehicles', 'brands', 'filters'));
    }

    public function show(Vehicle $vehicle)
    {
        abort_unless($vehicle->is_published, 404);

        $vehicle->load(['brand', 'carModel', 'color', 'photos']);

        $similarVehicles = Vehicle::with(['brand', 'carModel', 'color'])
            ->published()
            ->where('brand_id', $vehicle->brand_id)
            ->whereKeyNot($vehicle->id)
            ->limit(3)
            ->get();

        return view('public.vehicles.show', compact('vehicle', 'similarVehicles'));
    }
}
