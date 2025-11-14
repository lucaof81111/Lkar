<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Color;
use Illuminate\Http\Request;

class ColorController extends Controller
{
    public function index()
    {
        $colors = Color::orderBy('name')->paginate(15);
        return view('admin.colors.index', compact('colors'));
    }

    public function create()
    {
        $color = new Color();
        return view('admin.colors.form', compact('color'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateColor($request);
        Color::create($validated);
        return redirect()->route('admin.colors.index')->with('status', 'Cor cadastrada.');
    }

    public function edit(Color $color)
    {
        return view('admin.colors.form', compact('color'));
    }

    public function update(Request $request, Color $color)
    {
        $validated = $this->validateColor($request, $color->id);
        $color->update($validated);
        return redirect()->route('admin.colors.index')->with('status', 'Cor atualizada.');
    }

    public function destroy(Color $color)
    {
        $color->delete();
        return redirect()->route('admin.colors.index')->with('status', 'Cor removida.');
    }

    private function validateColor(Request $request, ?int $colorId = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:colors,name,' . $colorId],
            'hex_code' => ['nullable', 'regex:/^#?[0-9a-fA-F]{6}$/'],
        ]);

        if (!empty($validated['hex_code'])) {
            $validated['hex_code'] = '#' . ltrim($validated['hex_code'], '#');
        }

        return $validated;
    }
}
