<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\CarModel;
use Illuminate\Http\Request;

class CarModelController extends Controller
{
    public function index()
    {
        $models = CarModel::with('brand')->orderBy('name')->paginate(12);
        return view('admin.models.index', compact('models'));
    }

    public function create()
    {
        $model = new CarModel();
        $brands = Brand::orderBy('name')->get();
        return view('admin.models.form', compact('model', 'brands'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateModel($request);
        CarModel::create($validated);
        return redirect()->route('admin.models.index')->with('status', 'Modelo cadastrado.');
    }

    public function edit(CarModel $model)
    {
        $brands = Brand::orderBy('name')->get();
        return view('admin.models.form', compact('model', 'brands'));
    }

    public function update(Request $request, CarModel $model)
    {
        $validated = $this->validateModel($request, $model->id);
        $model->update($validated);
        return redirect()->route('admin.models.index')->with('status', 'Modelo atualizado.');
    }

    public function destroy(CarModel $model)
    {
        $model->delete();
        return redirect()->route('admin.models.index')->with('status', 'Modelo removido.');
    }

    private function validateModel(Request $request, ?int $modelId = null): array
    {
        return $request->validate([
            'brand_id' => ['required', 'exists:brands,id'],
            'name' => [
                'required',
                'string',
                'max:150',
                function ($attribute, $value, $fail) use ($request, $modelId) {
                    $exists = CarModel::where('brand_id', $request->input('brand_id'))
                        ->where('name', $value)
                        ->when($modelId, fn ($query) => $query->where('id', '!=', $modelId))
                        ->exists();

                    if ($exists) {
                        $fail('Este modelo já está cadastrado para a marca selecionada.');
                    }
                },
            ],
            'segment' => ['nullable', 'string', 'max:120'],
        ]);
    }
}
