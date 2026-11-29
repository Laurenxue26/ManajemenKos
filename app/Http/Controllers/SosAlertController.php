<?php

namespace App\Http\Controllers;

use App\Models\RoomOccupancy;
use App\Models\SosAlert;
use App\Models\User;
use Illuminate\Http\Request;

class SosAlertController extends Controller
{
    public function index()
    {
        $tenant = auth()->user();

        $occupancy = RoomOccupancy::with(['room.property.owner', 'room.property.guards'])
            ->where('tenant_id', $tenant->id)
            ->where('status', 'active')
            ->latest('check_in')
            ->first();

        $property = $occupancy?->room?->property;
        $ownerContact = $property?->owner ?? User::where('role', 'owner')->where('is_active', true)->first();
        $guardContacts = ($property && $property->guards->isNotEmpty())
            ? $property->guards
            : User::where('role', 'guard')->where('is_active', true)->get();

        $alerts = SosAlert::with(['property', 'room'])
            ->where('tenant_id', $tenant->id)
            ->latest()
            ->limit(10)
            ->get();

        return view('tenant.security.index', compact('tenant', 'occupancy', 'ownerContact', 'guardContacts', 'alerts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => 'nullable|in:darurat,keamanan,kebakaran,medis,listrik,lainnya',
            'message' => 'nullable|string|max:500',
        ]);

        $tenant = auth()->user();

        $occupancy = RoomOccupancy::with('room.property')
            ->where('tenant_id', $tenant->id)
            ->where('status', 'active')
            ->latest('check_in')
            ->first();

        SosAlert::create([
            'tenant_id' => $tenant->id,
            'property_id' => $occupancy?->room?->property_id,
            'room_id' => $occupancy?->room_id,
            'category' => $validated['category'] ?? 'darurat',
            'message' => $validated['message'] ?? null,
            'status' => 'active',
        ]);

        return redirect()
            ->route('tenant.security.index')
            ->with('success', 'Sinyal SOS darurat berhasil dikirim ke Penjaga & Pemilik Kos!');
    }
}

