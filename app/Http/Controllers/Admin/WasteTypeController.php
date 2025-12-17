<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WasteType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WasteTypeController extends Controller
{
    public function index()
    {
        $wasteTypes = WasteType::latest()->get();

        return view('admin.waste-types.index', compact('wasteTypes'));
    }

    public function create()
    {
        return view('admin.waste-types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'            => ['required','string','max:255','unique:waste_types,name'],
            'unit'            => ['required','string','max:255'],
            'price_per_unit'  => ['required','numeric','min:0'],
        ]);

        WasteType::create($validated);

        return to_route('admin.waste-types.index')
            ->with('success', 'Jenis sampah berhasil ditambahkan.');
    }

    public function edit(WasteType $wasteType)
    {
        return view('admin.waste-types.edit', compact('wasteType'));
    }

    public function update(Request $request, WasteType $wasteType)
    {
        $validated = $request->validate([
            'name'            => ['required','string','max:255',
                                  Rule::unique('waste_types','name')->ignore($wasteType->id)],
            'unit'            => ['required','string','max:255'],
            'price_per_unit'  => ['required','numeric','min:0'],
        ]);

        $wasteType->update($validated);

        return to_route('admin.waste-types.index')
            ->with('success', 'Jenis sampah berhasil diperbarui.');
    }

    public function destroy(WasteType $wasteType)
    {
        $wasteType->delete();

        return to_route('admin.waste-types.index')
            ->with('success', 'Jenis sampah berhasil dihapus.');
    }
}
