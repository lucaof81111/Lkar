<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $brands = Brand::orderBy('name')->paginate(10);
        return view('admin.brands.index', compact('brands'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $brand = new Brand();
        return view('admin.brands.form', compact('brand'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $this->validateBrand($request);
        Brand::create($validated);
        return redirect()->route('admin.brands.index')
            ->with('status', 'Marca cadastrada com sucesso.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Brand $brand)
    {
        return view('admin.brands.form', compact('brand'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Brand $brand)
    {
        $validated = $this->validateBrand($request, $brand->id);
        $brand->update($validated);
        return redirect()->route('admin.brands.index')
            ->with('status', 'Marca atualizada com sucesso.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Brand $brand)
    {
        $brand->delete();
        return redirect()->route('admin.brands.index')
            ->with('status', 'Marca removida.');
    }

    private function validateBrand(Request $request, ?int $brandId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150', 'unique:brands,name,' . $brandId],
            'logo_url' => ['nullable', 'url'],
            'description' => ['nullable', 'string'],
        ]);
    }
}
