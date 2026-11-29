<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Property;
use App\Models\RoomQrCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class RoomController extends Controller
{
    // Memastikan kamar memiliki QR Code dan token yang valid
    private function ensureQrCodeToken(Room $room): void
    {
        $qrCode = $room->qrCode;

        if (!$qrCode) {
            $token = Str::random(64);

            RoomQrCode::create([
                'room_id' => $room->id,
                'token_hash' => hash('sha256', $token),
                'token' => Crypt::encryptString($token),
                'is_active' => true,
            ]);

            return;
        }

        // Jika token lama masih kosong, buat token baru
        if (empty($qrCode->token)) {
            $token = Str::random(64);

            $qrCode->update([
                'token_hash' => hash('sha256', $token),
                'token' => Crypt::encryptString($token),
                'is_active' => true,
            ]);
        }
    }

    // Menampilkan seluruh kamar milik Owner
    public function index()
    {
        $properties = Property::where('owner_id', auth()->id())
            ->with(['rooms' => function ($query) {
                $query->latest();
            }])
            ->latest()
            ->get();

        $rooms = Room::whereHas('property', function ($query) {
            $query->where('owner_id', auth()->id());
        })
            ->with(['property', 'qrCode'])
            ->latest()
            ->get();

        // Memperbaiki QR Code lama yang belum memiliki token
        foreach ($rooms as $room) {
            $this->ensureQrCodeToken($room);
        }

        return view('owner.rooms.index', compact('rooms', 'properties'));
    }

    // Menampilkan form tambah kamar
    public function create()
    {
        $properties = Property::where('owner_id', auth()->id())
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('owner.rooms.create', compact('properties'));
    }

    // Menambahkan kamar atau mengaktifkan kembali kamar lama
    public function store(Request $request)
    {
        $validated = $request->validate([
            'property_id' => ['required', 'exists:properties,id'],
            'room_number' => ['required', 'string', 'max:20'],
            'floor' => ['nullable', 'string', 'max:20'],
            'rent_price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:vacant,occupied,maintenance'],
        ]);

        $property = Property::where('owner_id', auth()->id())
            ->findOrFail($validated['property_id']);

        if ($validated['status'] === 'occupied') {
            return back()->withInput()->withErrors([
                'status' => 'Kamar baru harus kosong atau maintenance. Tambahkan penghuni melalui fitur penghuni.',
            ]);
        }

        DB::transaction(function () use ($validated, $property) {

            $room = Room::withTrashed()
                ->where('property_id', $property->id)
                ->where('room_number', $validated['room_number'])
                ->first();

            if ($room && !$room->trashed()) {
                throw ValidationException::withMessages([
                    'room_number' => 'Nomor kamar sudah digunakan pada properti ini.',
                ]);
            }

            if ($room) {
                $hasActiveTenant = $room->occupancies()
                    ->where('status', 'active')
                    ->exists();

                if ($hasActiveTenant) {
                    throw ValidationException::withMessages([
                        'room_number' => 'Kamar masih memiliki penghuni aktif dan tidak dapat diaktifkan kembali.',
                    ]);
                }

                $room->restore();

                $room->update([
                    'floor' => $validated['floor'] ?? null,
                    'rent_price' => $validated['rent_price'],
                    'status' => $validated['status'],
                ]);

                $this->ensureQrCodeToken($room);

                $room->qrCode()->update([
                    'is_active' => true,
                ]);

            } else {
                $room = Room::create([
                    'property_id' => $property->id,
                    'room_number' => $validated['room_number'],
                    'floor' => $validated['floor'] ?? null,
                    'rent_price' => $validated['rent_price'],
                    'status' => $validated['status'],
                ]);

                $this->ensureQrCodeToken($room);
            }
        });

        return redirect()
            ->route('owner.rooms.index')
            ->with('success', 'Kamar berhasil ditambahkan atau diaktifkan kembali.');
    }

    // Menampilkan form edit kamar
    public function edit(string $id)
    {
        $room = Room::whereHas('property', function ($query) {
            $query->where('owner_id', auth()->id());
        })->findOrFail($id);

        $properties = Property::where('owner_id', auth()->id())
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('owner.rooms.edit', compact('room', 'properties'));
    }

    // Memperbarui kamar
    public function update(Request $request, string $id)
    {
        $room = Room::whereHas('property', function ($query) {
            $query->where('owner_id', auth()->id());
        })->findOrFail($id);

        $validated = $request->validate([
            'property_id' => ['required', 'exists:properties,id'],
            'room_number' => ['required', 'string', 'max:20'],
            'floor' => ['nullable', 'string', 'max:20'],
            'rent_price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:vacant,occupied,maintenance'],
        ]);

        $property = Property::where('owner_id', auth()->id())
            ->findOrFail($validated['property_id']);

        $duplicate = Room::where('property_id', $property->id)
            ->where('room_number', $validated['room_number'])
            ->where('id', '!=', $room->id)
            ->exists();

        if ($duplicate) {
            return back()->withInput()->withErrors([
                'room_number' => 'Nomor kamar sudah digunakan pada properti ini.',
            ]);
        }

        $hasActiveTenant = $room->occupancies()
            ->where('status', 'active')
            ->exists();

        if ($hasActiveTenant && $validated['status'] === 'vacant') {
            return back()->withInput()->withErrors([
                'status' => 'Kamar masih memiliki penghuni aktif.',
            ]);
        }

        if ($validated['status'] === 'occupied' && !$hasActiveTenant) {
            return back()->withInput()->withErrors([
                'status' => 'Tambahkan penghuni melalui fitur penghuni terlebih dahulu.',
            ]);
        }

        $room->update($validated);

        return redirect()
            ->route('owner.rooms.index')
            ->with('success', 'Data kamar berhasil diperbarui.');
    }

    // Menghapus kamar
    public function destroy(string $id)
    {
        $room = Room::whereHas('property', function ($query) {
            $query->where('owner_id', auth()->id());
        })->findOrFail($id);

        $hasActiveTenant = $room->occupancies()
            ->where('status', 'active')
            ->exists();

        if ($hasActiveTenant) {
            return back()->with(
                'error',
                'Kamar tidak dapat dihapus karena masih memiliki penghuni aktif.'
            );
        }

        $room->delete();

        return redirect()
            ->route('owner.rooms.index')
            ->with('success', 'Kamar berhasil dihapus.');
    }
}
