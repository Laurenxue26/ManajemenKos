<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use App\Models\Invoice;
use App\Models\MaintenanceReport;
use App\Models\Property;
use App\Models\Room;
use App\Models\SosAlert;
use Illuminate\Http\Request;

class OwnerModuleController extends Controller
{
    public function sosIndex()
    {
        $ownerId = auth()->id();
        $propertyIds = Property::where('owner_id', $ownerId)->pluck('id');

        $alerts = SosAlert::with(['tenant', 'property', 'room'])
            ->where(function ($q) use ($propertyIds) {
                $q->whereIn('property_id', $propertyIds)
                  ->orWhereNull('property_id');
            })
            ->latest()
            ->paginate(15);

        $activeCount = SosAlert::where('status', 'active')
            ->where(function ($q) use ($propertyIds) {
                $q->whereIn('property_id', $propertyIds)
                  ->orWhereNull('property_id');
            })
            ->count();

        return view('owner.sos.index', compact('alerts', 'activeCount'));
    }

    public function sosResolve($id)
    {
        $ownerId = auth()->id();
        $propertyIds = Property::where('owner_id', $ownerId)->pluck('id');

        $alert = SosAlert::where('id', $id)
            ->where(function ($q) use ($propertyIds) {
                $q->whereIn('property_id', $propertyIds)
                  ->orWhereNull('property_id');
            })
            ->firstOrFail();

        $alert->update([
            'status' => 'resolved',
            'resolved_at' => now(),
        ]);

        return back()->with('success', 'Sinyal SOS berhasil ditandai sudah ditangani.');
    }

    public function inventoryIndex()
    {
        $ownerId = auth()->id();

        $properties = Property::where('owner_id', $ownerId)->orderBy('name')->get();
        $items = InventoryItem::with('property')
            ->where('owner_id', $ownerId)
            ->latest()
            ->get();

        $totalTypes = $items->count();
        $totalStock = $items->sum('quantity');
        $totalValue = $items->sum(fn ($item) => (float) $item->purchase_price * (int) $item->quantity);

        return view('owner.inventory.index', compact('properties', 'items', 'totalTypes', 'totalStock', 'totalValue'));
    }

    public function inventoryStore(Request $request)
    {
        $ownerId = auth()->id();

        $validated = $request->validate([
            'property_id' => 'nullable|exists:properties,id',
            'name' => 'required|string|max:150',
            'category' => 'required|in:furniture,elektronik,kebersihan,perlengkapan,lainnya',
            'quantity' => 'required|integer|min:0',
            'unit' => 'required|string|max:30',
            'purchase_price' => 'required|numeric|min:0',
            'purchased_at' => 'nullable|date',
            'notes' => 'nullable|string|max:500',
        ]);

        if (!empty($validated['property_id'])) {
            Property::where('id', $validated['property_id'])
                ->where('owner_id', $ownerId)
                ->firstOrFail();
        }

        $validated['owner_id'] = $ownerId;
        InventoryItem::create($validated);

        return back()->with('success', 'Barang inventaris berhasil ditambahkan.');
    }

    public function inventoryUpdate(Request $request, $id)
    {
        $item = InventoryItem::where('id', $id)
            ->where('owner_id', auth()->id())
            ->firstOrFail();

        $validated = $request->validate([
            'quantity' => 'required|integer|min:0',
        ]);

        $item->update($validated);

        return back()->with('success', 'Stok barang berhasil diperbarui.');
    }

    public function inventoryDestroy($id)
    {
        $item = InventoryItem::where('id', $id)
            ->where('owner_id', auth()->id())
            ->firstOrFail();

        $item->delete();

        return back()->with('success', 'Barang inventaris berhasil dihapus.');
    }

    public function analyticsIndex()
    {
        $ownerId = auth()->id();
        $properties = Property::where('owner_id', $ownerId)
            ->withCount([
                'rooms',
                'rooms as occupied_count' => fn ($q) => $q->where('status', 'occupied'),
                'rooms as vacant_count' => fn ($q) => $q->where('status', 'vacant'),
                'rooms as maintenance_count' => fn ($q) => $q->where('status', 'maintenance'),
            ])
            ->get();

        $propertyIds = $properties->pluck('id');

        $totalRooms = $properties->sum('rooms_count');
        $occupiedRooms = $properties->sum('occupied_count');
        $occupancyRate = $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100, 1) : 0;

        $paidRevenue = (float) Invoice::whereIn('property_id', $propertyIds)
            ->where('status', 'paid')
            ->sum('amount');

        $unpaidRevenue = (float) Invoice::whereIn('property_id', $propertyIds)
            ->whereIn('status', ['unpaid', 'overdue', 'rejected'])
            ->sum('amount');

        $waitingRevenue = (float) Invoice::whereIn('property_id', $propertyIds)
            ->where('status', 'waiting_verification')
            ->sum('amount');

        $totalReports = MaintenanceReport::whereIn('property_id', $propertyIds)->count();
        $completedReports = MaintenanceReport::whereIn('property_id', $propertyIds)
            ->where('status', 'completed')
            ->count();

        $propertyRevenues = Invoice::whereIn('property_id', $propertyIds)
            ->where('status', 'paid')
            ->selectRaw('property_id, SUM(amount) as total_paid')
            ->groupBy('property_id')
            ->pluck('total_paid', 'property_id');

        return view('owner.analytics.index', compact(
            'properties',
            'totalRooms',
            'occupiedRooms',
            'occupancyRate',
            'paidRevenue',
            'unpaidRevenue',
            'waitingRevenue',
            'totalReports',
            'completedReports',
            'propertyRevenues'
        ));
    }
}

