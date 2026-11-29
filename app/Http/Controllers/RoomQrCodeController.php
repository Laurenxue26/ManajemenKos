<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomQrCode;
use Illuminate\Support\Facades\Crypt;

class RoomQrCodeController extends Controller
{
    /**
     * Menampilkan QR Code untuk kamar milik Owner.
     */
    public function show(string $roomId)
    {
        $room = Room::whereHas('property', function ($query) {
            $query->where('owner_id', auth()->id());
        })
            ->with(['property', 'qrCode'])
            ->findOrFail($roomId);

        $qrCode = $room->qrCode;

        if (!$qrCode || !$qrCode->is_active) {
            abort(404, 'QR Code kamar tidak tersedia atau sudah dinonaktifkan.');
        }

        if ($qrCode->expires_at && $qrCode->expires_at->isPast()) {
            abort(404, 'QR Code kamar sudah kedaluwarsa.');
        }

        if (empty($qrCode->token)) {
            abort(404, 'Token QR Code belum tersedia.');
        }

        try {
            $token = Crypt::decryptString($qrCode->token);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $exception) {
            abort(404, 'Token QR Code tidak valid.');
        }

        if (!hash_equals($qrCode->token_hash, hash('sha256', $token))) {
            abort(404, 'Token QR Code tidak cocok.');
        }

        $registrationUrl = url('/register/' . $token);

        return view('owner.rooms.qr', compact(
            'room',
            'qrCode',
            'registrationUrl'
        ));
    }
}
