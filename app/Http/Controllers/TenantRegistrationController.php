<?php

namespace App\Http\Controllers;

use App\Models\TenantRegistrationRequest;
use App\Models\Room;
use App\Models\RoomOccupancy;
use App\Models\RoomQrCode;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class TenantRegistrationController extends Controller
{
    /**
     * Memeriksa QR Code dan menampilkan form pendaftaran.
     */
    public function showForm(string $token)
    {
        $qrCode = RoomQrCode::with(['room.property'])
            ->where('token_hash', hash('sha256', $token))
            ->where('is_active', true)
            ->first();

        if (!$qrCode) {
            abort(404, 'QR Code tidak valid atau sudah dinonaktifkan.');
        }

        if ($qrCode->expires_at && $qrCode->expires_at->isPast()) {
            abort(404, 'QR Code sudah kedaluwarsa.');
        }

        if (!$qrCode->room || !$qrCode->room->property) {
            abort(404, 'Data kamar tidak ditemukan.');
        }

        $room = $qrCode->room;
        $property = $room->property;

        if ($room->status !== 'vacant') {
            return response()->view('public.registration-unavailable', compact(
                'room',
                'property'
            ), 403);
        }

        return view('public.registration', compact(
            'room',
            'property',
            'token'
        ));
    }

    /**
     * Menyimpan pendaftaran calon penghuni melalui QR Code.
     */
    public function storePublic(Request $request, string $token)
    {
        $qrCode = RoomQrCode::with(['room.property'])
            ->where('token_hash', hash('sha256', $token))
            ->where('is_active', true)
            ->first();

        if (!$qrCode) {
            abort(404, 'QR Code tidak valid atau sudah dinonaktifkan.');
        }

        if ($qrCode->expires_at && $qrCode->expires_at->isPast()) {
            abort(404, 'QR Code sudah kedaluwarsa.');
        }

        $room = $qrCode->room;

        if (!$room || !$room->property || $room->status !== 'vacant') {
            return back()->with(
                'error',
                'Maaf, kamar ini sudah tidak tersedia.'
            );
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
                'unique:tenant_registration_requests,email',
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'requested_check_in' => ['nullable', 'date', 'after_or_equal:today'],
        ]);

        DB::transaction(function () use ($validated, $room) {

            $lockedRoom = Room::whereKey($room->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRoom->status !== 'vacant') {
                throw ValidationException::withMessages([
                    'room' => 'Maaf, kamar sudah tidak tersedia.',
                ]);
            }

            $alreadyOccupied = RoomOccupancy::where('room_id', $lockedRoom->id)
                ->where('status', 'active')
                ->exists();

            if ($alreadyOccupied) {
                throw ValidationException::withMessages([
                    'room' => 'Kamar sudah memiliki penghuni aktif.',
                ]);
            }

            TenantRegistrationRequest::create([
                'property_id' => $lockedRoom->property_id,
                'room_id' => $lockedRoom->id,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'password' => Hash::make($validated['password']),
                'requested_check_in' => $validated['requested_check_in'] ?? null,
                'status' => 'pending',
            ]);
        });

        return redirect()
            ->route('register.show', ['token' => $token])
            ->with('success', 'Pendaftaran berhasil dikirim! Silakan tunggu persetujuan Owner.');
    }

    /**
     * Menampilkan permintaan registrasi untuk properti milik Owner.
     */
    public function index()
    {
        $requests = TenantRegistrationRequest::with([
            'property',
            'room',
        ])
            ->whereHas('property', function ($query) {
                $query->where('owner_id', auth()->id());
            })
            ->latest()
            ->get();

        return view('owner.registrations.index', compact('requests'));
    }

    /**
     * Menyetujui permintaan registrasi.
     */
    public function approve(string $id)
    {
        $registration = TenantRegistrationRequest::whereHas(
            'property',
            function ($query) {
                $query->where('owner_id', auth()->id());
            }
        )->findOrFail($id);

        if ($registration->status !== 'pending') {
            return back()->with('error', 'Permintaan ini sudah diproses.');
        }

        DB::transaction(function () use ($registration) {

            $registration = TenantRegistrationRequest::whereKey($registration->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($registration->status !== 'pending') {
                throw ValidationException::withMessages([
                    'registration' => 'Permintaan ini sudah diproses.',
                ]);
            }

            $room = Room::where('property_id', $registration->property_id)
                ->whereKey($registration->room_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($room->status !== 'vacant') {
                throw ValidationException::withMessages([
                    'room' => 'Kamar sudah tidak tersedia.',
                ]);
            }

            $alreadyOccupied = RoomOccupancy::where('room_id', $room->id)
                ->where('status', 'active')
                ->exists();

            if ($alreadyOccupied) {
                throw ValidationException::withMessages([
                    'room' => 'Kamar sudah memiliki penghuni aktif.',
                ]);
            }

            if (User::where('email', $registration->email)->exists()) {
                throw ValidationException::withMessages([
                    'email' => 'Email ini sudah terdaftar sebagai akun.',
                ]);
            }

            $tenant = User::create([
                'name' => $registration->name,
                'email' => $registration->email,
                'phone' => $registration->phone,
                'password' => $registration->password,
                'role' => 'tenant',
                'is_active' => true,
                'must_change_password' => false,
            ]);

            RoomOccupancy::create([
                'room_id' => $room->id,
                'tenant_id' => $tenant->id,
                'check_in' => $registration->requested_check_in ?? now()->toDateString(),
                'check_out' => null,
                'status' => 'active',
            ]);

            $room->update([
                'status' => 'occupied',
            ]);

            $registration->update([
                'status' => 'approved',
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
            ]);
        });

        return back()->with(
            'success',
            'Registrasi penghuni berhasil disetujui dan akun Tenant telah dibuat.'
        );
    }

    /**
     * Menolak permintaan registrasi.
     */
    public function reject(Request $request, string $id)
    {
        $validated = $request->validate([
            'owner_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $registration = TenantRegistrationRequest::whereHas(
            'property',
            function ($query) {
                $query->where('owner_id', auth()->id());
            }
        )->findOrFail($id);

        if ($registration->status !== 'pending') {
            return back()->with('error', 'Permintaan ini sudah diproses.');
        }

        $registration->update([
            'status' => 'rejected',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'owner_notes' => $validated['owner_notes'] ?? null,
        ]);

        return back()->with(
            'success',
            'Permintaan registrasi berhasil ditolak.'
        );
    }
}
