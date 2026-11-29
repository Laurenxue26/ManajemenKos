<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Property;
use App\Models\Room;
use App\Models\RoomOccupancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class TenantController extends Controller
{
    // Menampilkan daftar penghuni dan riwayat hunian
    public function index()
    {
        $occupancies = RoomOccupancy::with([
            'tenant',
            'room.property'
        ])
            ->whereHas('room.property', function ($query) {
                $query->where('owner_id', auth()->id());
            })
            ->latest()
            ->get();

        return view('owner.tenants.index', compact('occupancies'));
    }

    // Menampilkan form tambah penghuni
    public function create()
    {
        $properties = Property::where('owner_id', auth()->id())
            ->where('is_active', true)
            ->with(['rooms' => function ($query) {
                $query->where('status', 'vacant')
                    ->orderBy('room_number');
            }])
            ->orderBy('name')
            ->get();

        return view('owner.tenants.create', compact('properties'));
    }

    // Menyimpan akun penghuni dan menghubungkannya dengan kamar
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8'],
            'property_id' => ['required', 'exists:properties,id'],
            'room_id' => ['required', 'exists:rooms,id'],
            'check_in' => ['required', 'date'],
        ]);

        // Pastikan properti milik Owner
        $property = Property::where('owner_id', auth()->id())
            ->findOrFail($validated['property_id']);

        // Pastikan kamar berada di properti yang dipilih
        $room = Room::where('property_id', $property->id)
            ->where('id', $validated['room_id'])
            ->firstOrFail();

        // Kamar harus kosong
        if ($room->status !== 'vacant') {
            return back()->withInput()->withErrors([
                'room_id' => 'Kamar tidak tersedia untuk penghuni baru.',
            ]);
        }

        // Pastikan kamar tidak memiliki penghuni aktif
        $roomOccupied = $room->occupancies()
            ->where('status', 'active')
            ->exists();

        if ($roomOccupied) {
            return back()->withInput()->withErrors([
                'room_id' => 'Kamar sudah memiliki penghuni aktif.',
            ]);
        }

        DB::transaction(function () use ($validated, $room) {

            // Membuat akun tenant
            $tenant = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'password' => Hash::make($validated['password']),
                'role' => 'tenant',
                'is_active' => true,
                'must_change_password' => true,
            ]);

            // Membuat catatan hunian
            RoomOccupancy::create([
                'room_id' => $room->id,
                'tenant_id' => $tenant->id,
                'check_in' => $validated['check_in'],
                'check_out' => null,
                'status' => 'active',
            ]);

            // Mengubah status kamar
            $room->update([
                'status' => 'occupied',
            ]);
        });

        return redirect()
            ->route('owner.tenants.index')
            ->with('success', 'Penghuni berhasil ditambahkan dan akun tenant berhasil dibuat.');
    }

    // Menampilkan form edit data penghuni
    public function edit(string $id)
    {
        $occupancy = RoomOccupancy::with(['tenant', 'room.property'])
            ->whereHas('room.property', function ($query) {
                $query->where('owner_id', auth()->id());
            })
            ->findOrFail($id);

        return view('owner.tenants.edit', compact('occupancy'));
    }

    // Memperbarui data akun penghuni
    public function update(Request $request, string $id)
    {
        $occupancy = RoomOccupancy::with(['tenant', 'room.property'])
            ->whereHas('room.property', function ($query) {
                $query->where('owner_id', auth()->id());
            })
            ->findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($occupancy->tenant_id),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $occupancy->tenant->update($validated);

        return redirect()
            ->route('owner.tenants.index')
            ->with('success', 'Data penghuni berhasil diperbarui.');
    }

    // Mengakhiri masa hunian tanpa menghapus akun dan riwayat
    public function destroy(string $id)
    {
        $occupancy = RoomOccupancy::with(['tenant', 'room.property'])
            ->whereHas('room.property', function ($query) {
                $query->where('owner_id', auth()->id());
            })
            ->findOrFail($id);

        if ($occupancy->status !== 'active') {
            return back()->with(
                'error',
                'Riwayat hunian ini sudah berakhir.'
            );
        }

        DB::transaction(function () use ($occupancy) {

            // Mengakhiri masa hunian
            $occupancy->update([
                'check_out' => now()->toDateString(),
                'status' => 'ended',
            ]);

            // Menonaktifkan akun tenant
            $occupancy->tenant->update([
                'is_active' => false,
            ]);

            // Mengosongkan kamar jika tidak dalam maintenance
            $room = $occupancy->room;

            $anotherActiveTenant = $room->occupancies()
                ->where('status', 'active')
                ->exists();

            if (!$anotherActiveTenant && $room->status === 'occupied') {
                $room->update([
                    'status' => 'vacant',
                ]);
            }
        });

        return redirect()
            ->route('owner.tenants.index')
            ->with('success', 'Masa hunian berhasil diakhiri. Riwayat penghuni tetap tersimpan.');
    }
}
