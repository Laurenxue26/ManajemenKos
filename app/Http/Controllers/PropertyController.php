<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index()
    {
        $properties = Property::where('owner_id', auth()->id())
            ->latest()
            ->get();

        return view('owner.properties.index', compact('properties'));
    }

    public function create()
    {
        return view('owner.properties.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string'],
            'description' => ['nullable', 'string'],
        ]);

        Property::create([
            'owner_id' => auth()->id(),
            'name' => $validated['name'],
            'address' => $validated['address'],
            'description' => $validated['description'] ?? null,
            'is_active' => true,
        ]);

        return redirect()
            ->route('owner.properties.index')
            ->with('success', 'Properti berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $property = Property::where('owner_id', auth()->id())
            ->findOrFail($id);

        return view('owner.properties.edit', compact('property'));
    }

    public function update(Request $request, string $id)
    {
        $property = Property::where('owner_id', auth()->id())
            ->findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string'],
            'description' => ['nullable', 'string'],
        ]);

        $property->update($validated);

        return redirect()
            ->route('owner.properties.index')
            ->with('success', 'Properti berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $property = Property::where('owner_id', auth()->id())
            ->findOrFail($id);

        $property->delete();

        return redirect()
            ->route('owner.properties.index')
            ->with('success', 'Properti berhasil dihapus.');
    }
}
