<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use App\Models\RoomOccupancy;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class GenerateMonthlyInvoices extends Command
{
    protected $signature = 'innora:generate-monthly-invoices';

    protected $description = 'Generate monthly invoices for active tenants';

    public function handle(): int
    {
        $periodStart = now()->startOfMonth()->toDateString();
        $periodEnd = now()->endOfMonth()->toDateString();
        $issuedAt = now()->toDateString();

        // Jatuh tempo pembayaran: tanggal 10 setiap bulan
        $dueDate = now()->startOfMonth()->addDays(9)->toDateString();

        $occupancies = RoomOccupancy::with(['room.property', 'tenant'])
            ->where('status', 'active')
            ->get();

        $created = 0;
        $skipped = 0;

        foreach ($occupancies as $occupancy) {
            $room = $occupancy->room;
            $tenant = $occupancy->tenant;

            if (!$room || !$room->property || !$tenant || !$tenant->is_active) {
                $skipped++;
                continue;
            }

            if ($occupancy->check_in && $occupancy->check_in->gt(Carbon::parse($periodEnd))) {
                $skipped++;
                continue;
            }

            $alreadyExists = Invoice::where('room_id', $room->id)
                ->where('tenant_id', $tenant->id)
                ->whereDate('billing_period_start', $periodStart)
                ->whereDate('billing_period_end', $periodEnd)
                ->exists();

            if ($alreadyExists) {
                $skipped++;
                continue;
            }

            DB::transaction(function () use (
                $room,
                $tenant,
                $periodStart,
                $periodEnd,
                $issuedAt,
                $dueDate,
                &$created
            ) {
                Invoice::create([
                    'invoice_number' => 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(8)),
                    'property_id' => $room->property_id,
                    'room_id' => $room->id,
                    'tenant_id' => $tenant->id,
                    'billing_period_start' => $periodStart,
                    'billing_period_end' => $periodEnd,
                    'issued_at' => $issuedAt,
                    'due_date' => $dueDate,
                    'amount' => $room->rent_price,
                    'description' => 'Tagihan sewa kamar bulan ' . now()->translatedFormat('F Y'),
                    'status' => 'unpaid',
                ]);

                $created++;
            });
        }

        $this->info("Invoice berhasil dibuat: {$created}");
        $this->info("Data dilewati: {$skipped}");

        return self::SUCCESS;
    }
}
