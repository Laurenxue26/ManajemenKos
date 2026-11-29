<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceReport;
use App\Models\ReportStatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MaintenanceReportController extends Controller
{
    // Menampilkan semua laporan milik Owner
    public function index()
    {
        $reports = MaintenanceReport::with([
            'property',
            'room',
            'reporter',
            'assignedGuard',
        ])
            ->whereHas('property', function ($query) {
                $query->where('owner_id', auth()->id());
            })
            ->latest()
            ->get();

        return view('owner.reports.index', compact('reports'));
    }

    // Menampilkan detail laporan
    public function show(string $id)
    {
        $report = MaintenanceReport::with([
            'property',
            'room',
            'reporter',
            'assignedGuard',
            'photos',
            'statusHistories.changedBy',
        ])
            ->whereHas('property', function ($query) {
                $query->where('owner_id', auth()->id());
            })
            ->findOrFail($id);

        return view('owner.reports.show', compact('report'));
    }

    // Mengubah status laporan oleh Owner
    public function updateStatus(Request $request, string $id)
    {
        $report = MaintenanceReport::whereHas('property', function ($query) {
            $query->where('owner_id', auth()->id());
        })->findOrFail($id);

        $validated = $request->validate([
            'status' => [
                'required',
                'in:acknowledged,completed,revision,rejected,unsubstantiated'
            ],
            'notes' => ['nullable', 'string'],
        ]);

        $newStatus = $validated['status'];
        $oldStatus = $report->status;

        // Owner hanya dapat mengakui laporan yang masih pending
        if ($newStatus === 'acknowledged' && $oldStatus !== 'pending') {
            throw ValidationException::withMessages([
                'status' => 'Hanya laporan pending yang dapat diakui.',
            ]);
        }

        // Persetujuan atau revisi hanya dapat dilakukan
        // setelah Guard mengirim hasil penanganan
        if (
            in_array($newStatus, ['completed', 'revision']) &&
            $oldStatus !== 'waiting_approval'
        ) {
            throw ValidationException::withMessages([
                'status' => 'Laporan harus menunggu persetujuan sebelum disetujui atau direvisi.',
            ]);
        }

        DB::transaction(function () use ($report, $validated, $newStatus, $oldStatus) {
            $report->update([
                'status' => $newStatus,
                'completed_at' => $newStatus === 'completed' ? now() : null,
            ]);

            ReportStatusHistory::create([
                'maintenance_report_id' => $report->id,
                'changed_by' => auth()->id(),
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return back()->with(
            'success',
            'Status laporan berhasil diperbarui.'
        );
    }
}
