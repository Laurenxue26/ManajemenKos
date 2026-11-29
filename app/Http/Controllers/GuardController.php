<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class GuardController extends Controller
{
    /**
     * Menampilkan daftar penjaga.
     */
    public function index()
    {
        $properties = Property::where('owner_id', auth()->id())
            ->with('guards')
            ->orderBy('name')
            ->get();

        $guards = $properties
            ->flatMap(function ($property) {
                return $property->guards;
            })
            ->unique('id')
            ->values();

        foreach ($guards as $guard) {
            $guard->assigned_property_names = $properties
                ->filter(function ($property) use ($guard) {
                    return $property->guards->contains('id', $guard->id);
                })
                ->pluck('name')
                ->implode(', ');
        }

        return view('owner.guards.index', compact('guards'));
    }

    /**
     * Form tambah penjaga.
     */
    public function create()
    {
        $properties = Property::where('owner_id', auth()->id())
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('owner.guards.create', compact('properties'));
    }

    /**
     * Menyimpan akun penjaga baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8'],
            'property_ids' => ['required', 'array', 'min:1'],
            'property_ids.*' => ['required', 'integer', 'distinct', 'exists:properties,id'],
        ]);

        $propertyIds = Property::where('owner_id', auth()->id())
            ->whereIn('id', $validated['property_ids'])
            ->pluck('id')
            ->all();

        if (count($propertyIds) !== count($validated['property_ids'])) {
            return back()->withInput()->withErrors([
                'property_ids' => 'Terdapat properti yang bukan milik akun Owner ini.',
            ]);
        }

        DB::transaction(function () use ($validated, $propertyIds) {
            $guard = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'password' => Hash::make($validated['password']),
                'role' => 'guard',
                'is_active' => true,
                'must_change_password' => true,
            ]);

            foreach ($propertyIds as $propertyId) {
                DB::table('property_guards')->insert([
                    'property_id' => $propertyId,
                    'guard_id' => $guard->id,
                    'assigned_at' => now()->toDateString(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return redirect()
            ->route('owner.guards.index')
            ->with('success', 'Akun penjaga berhasil dibuat dan ditugaskan ke properti.');
    }

    /**
     * Form edit penjaga.
     */
    public function edit(string $id)
    {
        $guard = User::where('role', 'guard')->findOrFail($id);

        $properties = Property::where('owner_id', auth()->id())
            ->orderBy('name')
            ->get();

        $assignedPropertyIds = DB::table('property_guards')
            ->join('properties', 'property_guards.property_id', '=', 'properties.id')
            ->where('properties.owner_id', auth()->id())
            ->where('property_guards.guard_id', $guard->id)
            ->pluck('property_guards.property_id')
            ->all();

        if (empty($assignedPropertyIds)) {
            abort(404);
        }

        return view('owner.guards.edit', compact(
            'guard',
            'properties',
            'assignedPropertyIds'
        ));
    }

    /**
     * Memperbarui data penjaga.
     */
    public function update(Request $request, string $id)
    {
        $guard = User::where('role', 'guard')->findOrFail($id);

        $ownedPropertyIds = Property::where('owner_id', auth()->id())
            ->pluck('id')
            ->all();

        $isAssigned = DB::table('property_guards')
            ->where('guard_id', $guard->id)
            ->whereIn('property_id', $ownedPropertyIds)
            ->exists();

        if (!$isAssigned) {
            abort(404);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($guard->id),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'property_ids' => ['required', 'array', 'min:1'],
            'property_ids.*' => ['required', 'integer', 'distinct', 'exists:properties,id'],
        ]);

        $propertyIds = Property::where('owner_id', auth()->id())
            ->whereIn('id', $validated['property_ids'])
            ->pluck('id')
            ->all();

        if (count($propertyIds) !== count($validated['property_ids'])) {
            return back()->withInput()->withErrors([
                'property_ids' => 'Terdapat properti yang bukan milik akun Owner ini.',
            ]);
        }

        DB::transaction(function () use ($guard, $validated, $propertyIds, $ownedPropertyIds) {
            $guard->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
            ]);

            // Hanya memperbarui penugasan pada properti milik Owner ini.
            DB::table('property_guards')
                ->where('guard_id', $guard->id)
                ->whereIn('property_id', $ownedPropertyIds)
                ->delete();

            foreach ($propertyIds as $propertyId) {
                DB::table('property_guards')->insert([
                    'property_id' => $propertyId,
                    'guard_id' => $guard->id,
                    'assigned_at' => now()->toDateString(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return redirect()
            ->route('owner.guards.index')
            ->with('success', 'Data penjaga berhasil diperbarui.');
    }

    /**
     * Menonaktifkan akun penjaga.
     */
    public function destroy(string $id)
    {
        $guard = User::where('role', 'guard')->findOrFail($id);

        $isAssigned = DB::table('property_guards')
            ->join('properties', 'property_guards.property_id', '=', 'properties.id')
            ->where('properties.owner_id', auth()->id())
            ->where('property_guards.guard_id', $guard->id)
            ->exists();

        if (!$isAssigned) {
            abort(404);
        }

        $guard->update([
            'is_active' => false,
        ]);

        return redirect()
            ->route('owner.guards.index')
            ->with('success', 'Akun penjaga berhasil dinonaktifkan.');
    }
}
