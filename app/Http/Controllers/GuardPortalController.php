<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceReport;
use App\Models\Property;
use App\Models\SosAlert;
use Illuminate\Http\Request;

class GuardPortalController extends Controller
{
    private function guardPropertyIds($guardId)
    {
        return Property::whereHas('guards', function ($q) use ($guardId) {
            $q->where('users.id', $guardId);
        })->pluck('id');
    }

    public function dashboard()
    {
        $guard = auth()->user();

        $properties = Property::whereHas('guards', function ($q) use ($guard) {
            $q->where('users.id', $guard->id);
        })->withCount([
            'rooms',
            'rooms as occupied_rooms_count' => function ($q) {
                $q->where('status', 'occupied');
            },
        ])->get();

        $propertyIds = $properties->pluck('id');

        $sosQuery = SosAlert::with(['tenant', 'property', 'room'])
            ->where('status', 'active')
            ->latest();

        if ($propertyIds->isNotEmpty()) {
            $sosQuery->where(function ($q) use ($propertyIds) {
                $q->whereIn('property_id', $propertyIds)
                  ->orWhereNull('property_id');
            });
        }

        $activeSosAlerts = $sosQuery->get();

        $reportsQuery = MaintenanceReport::with(['property', 'room', 'reporter'])
            ->whereNotIn('status', ['completed', 'rejected', 'unsubstantiated'])
            ->latest();

        if ($propertyIds->isNotEmpty()) {
            $reportsQuery->whereIn('property_id', $propertyIds);
        }

        $pendingReports = $reportsQuery->limit(5)->get();

        $totalRooms = $properties->sum('rooms_count');
        $occupiedRooms = $properties->sum('occupied_rooms_count');

        return view('guard.dashboard', compact(
            'guard',
            'properties',
            'activeSosAlerts',
            'pendingReports',
            'totalRooms',
            'occupiedRooms'
        ));
    }

    public function sos()
    {
        $guard = auth()->user();
        $propertyIds = $this->guardPropertyIds($guard->id);

        $alertsQuery = SosAlert::with(['tenant', 'property', 'room'])->latest();

        if ($propertyIds->isNotEmpty()) {
            $alertsQuery->where(function ($q) use ($propertyIds) {
                $q->whereIn('property_id', $propertyIds)
                  ->orWhereNull('property_id');
            });
        }

        $alerts = $alertsQuery->paginate(12);

        return view('guard.sos', compact('guard', 'alerts'));
    }

    public function resolveSos($id)
    {
        $alert = SosAlert::findOrFail($id);
        $alert->update([
            'status' => 'resolved',
            'resolved_at' => now(),
        ]);

        return back()->with('success', 'Sinyal SOS berhasil ditandai sudah ditangani.');
    }

    public function reports()
    {
        $guard = auth()->user();
        $propertyIds = $this->guardPropertyIds($guard->id);

        $reportsQuery = MaintenanceReport::with(['property', 'room', 'reporter'])->latest();

        if ($propertyIds->isNotEmpty()) {
            $reportsQuery->whereIn('property_id', $propertyIds);
        }

        $reports = $reportsQuery->paginate(12);

        return view('guard.reports', compact('guard', 'reports'));
    }

    public function updateReportStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:acknowledged,in_progress,completed',
        ]);

        $report = MaintenanceReport::findOrFail($id);

        $updateData = [
            'status' => $validated['status'],
            'assigned_guard_id' => auth()->id(),
        ];

        if ($validated['status'] === 'acknowledged' && !$report->acknowledged_at) {
            $updateData['acknowledged_at'] = now();
        }
        if ($validated['status'] === 'in_progress' && !$report->picked_up_at) {
            $updateData['picked_up_at'] = now();
        }
        if ($validated['status'] === 'completed') {
            $updateData['completed_at'] = now();
        }

        $report->update($updateData);

        return back()->with('success', 'Status laporan kerusakan berhasil diperbarui.');
    }

    public function properties()
    {
        $guard = auth()->user();

        $properties = Property::whereHas('guards', function ($q) use ($guard) {
            $q->where('users.id', $guard->id);
        })->with(['rooms' => function ($q) {
            $q->orderBy('room_number');
        }])->get();

        return view('guard.properties', compact('guard', 'properties'));
    }
}

