<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceReport;
use App\Models\ReportStatusHistory;
use App\Models\RoomOccupancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TenantReportController extends Controller
{
    // Menampilkan form laporan Tenant
    public function create()
    {
        $occupancy = RoomOccupancy::with([
            'room.property'
        ])
            ->where('tenant_id', auth()->id())
            ->where('status', 'active')
            ->whereNull('check_out')
            ->latest('check_in')
            ->first();

        if (!$occupancy) {
            return redirect()
                ->route('tenant.dashboard')
                ->with('error', 'Kamu belum memiliki kamar aktif untuk membuat laporan.');
        }

        return view('tenant.reports.create', compact('occupancy'));
    }

    // Menyimpan laporan dari Tenant
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => [
                'required',
                'in:ketertiban,keamanan,fasilitas,kebersihan,pelanggaran,lainnya'
            ],
            'urgency' => [
                'required',
                'in:normal,medium,high,urgent'
            ],
            'title' => [
                'required',
                'string',
                'max:150'
            ],
            'description' => [
                'required',
                'string'
            ],
        ]);

        // Mengambil kamar aktif milik Tenant yang login
        $occupancy = RoomOccupancy::with('room.property')
            ->where('tenant_id', auth()->id())
            ->where('status', 'active')
            ->whereNull('check_out')
            ->latest('check_in')
            ->first();

        if (!$occupancy) {
            return redirect()
                ->route('tenant.dashboard')
                ->with('error', 'Kamu tidak memiliki kamar aktif.');
        }

        DB::transaction(function () use ($validated, $occupancy) {

            // Membuat laporan
            $report = MaintenanceReport::create([
                'property_id' => $occupancy->room->property_id,
                'room_id' => $occupancy->room_id,
                'reporter_id' => auth()->id(),
                'category' => $validated['category'],
                'title' => $validated['title'],
                'description' => $validated['description'],
                'urgency' => $validated['urgency'],
                'status' => 'pending',
            ]);

            // Mencatat status awal laporan
            ReportStatusHistory::create([
                'maintenance_report_id' => $report->id,
                'changed_by' => auth()->id(),
                'old_status' => null,
                'new_status' => 'pending',
                'notes' => 'Laporan dikirim oleh penghuni kos.',
            ]);
        });

        return redirect()
            ->route('tenant.dashboard')
            ->with('success', 'Laporan berhasil dikirim. Owner akan menerima laporan kamu.');
    }
}
