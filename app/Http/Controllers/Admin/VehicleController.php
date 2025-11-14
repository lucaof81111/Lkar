<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\CarModel;
use App\Models\Color;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::with(['brand', 'carModel', 'color'])
            ->latest('created_at')
            ->paginate(10);

        return view('admin.vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        $vehicle = new Vehicle([
            'is_published' => true,
        ]);

        return $this->formView($vehicle);
    }

    public function store(Request $request)
    {
        $validated = $this->validateVehicle($request);

        DB::transaction(function () use ($validated) {
            $vehicle = Vehicle::create($validated['data']);
            $this->syncPhotos($vehicle, $validated['photo_urls']);
        });

        return redirect()->route('admin.vehicles.index')->with('status', 'Veículo cadastrado com sucesso.');
    }

    public function edit(Vehicle $vehicle)
    {
        $vehicle->load('photos');
        return $this->formView($vehicle);
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $this->validateVehicle($request);

        DB::transaction(function () use ($vehicle, $validated) {
            $vehicle->update($validated['data']);
            $this->syncPhotos($vehicle, $validated['photo_urls']);
        });

        return redirect()->route('admin.vehicles.index')->with('status', 'Veículo atualizado.');
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();

        return redirect()->route('admin.vehicles.index')->with('status', 'Veículo removido.');
    }

    private function formView(Vehicle $vehicle)
    {
        $brands = Brand::orderBy('name')->get();
        $colors = Color::orderBy('name')->get();
        $models = CarModel::with('brand')->orderBy('name')->get();
        $photoList = $vehicle->exists ? $vehicle->photos->pluck('url')->implode(PHP_EOL) : null;
        $featureList = collect($vehicle->features)->implode(PHP_EOL);

        return view('admin.vehicles.form', [
            'vehicle' => $vehicle,
            'brands' => $brands,
            'colors' => $colors,
            'models' => $models,
            'photoList' => $photoList,
            'featureList' => $featureList,
        ]);
    }

    private function validateVehicle(Request $request): array
    {
        $currentYear = (int) now()->year;

        $rules = [
            'brand_id' => ['required', 'exists:brands,id'],
            'car_model_id' => [
                'required',
                Rule::exists('car_models', 'id')->where(
                    fn ($query) => $query->where('brand_id', $request->input('brand_id'))
                ),
            ],
            'color_id' => ['required', 'exists:colors,id'],
            'version' => ['nullable', 'string', 'max:150'],
            'year' => ['required', 'integer', 'min:1980', 'max:' . ($currentYear + 1)],
            'mileage' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
            'main_photo_url' => ['required', 'url'],
            'description' => ['required', 'string'],
            'doors' => ['nullable', 'integer', 'min:2', 'max:5'],
            'transmission' => ['nullable', 'string', 'max:50'],
            'fuel_type' => ['nullable', 'string', 'max:50'],
            'features' => ['nullable', 'string'],
            'photo_urls' => ['required', 'string'],
            'is_published' => ['boolean'],
        ];

        $validatedData = $request->validate($rules);

        $photoUrls = collect(preg_split('/[\r\n,]+/', $validatedData['photo_urls'] ?? ''))
            ->map(fn ($url) => trim($url))
            ->filter(fn ($url) => !empty($url))
            ->values();

        if ($photoUrls->count() < 3) {
            throw ValidationException::withMessages([
                'photo_urls' => 'Informe pelo menos 3 URLs de fotos.',
            ]);
        }

        $features = collect(preg_split('/\r\n|[\r\n]+/', (string) ($validatedData['features'] ?? '')))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->all();

        $data = collect($validatedData)
            ->except(['photo_urls', 'features'])
            ->put('features', $features)
            ->put('is_published', $request->boolean('is_published'))
            ->toArray();

        return [
            'data' => $data,
            'photo_urls' => $photoUrls->all(),
        ];
    }

    private function syncPhotos(Vehicle $vehicle, array $photoUrls): void
    {
        $vehicle->photos()->delete();

        foreach ($photoUrls as $index => $url) {
            $vehicle->photos()->create([
                'url' => $url,
                'display_order' => $index + 1,
                'is_primary' => $index === 0,
            ]);
        }
    }
}
