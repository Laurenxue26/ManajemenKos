<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Property;
use App\Models\Room;
use App\Models\RoomOccupancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class InvoiceController extends Controller
{
    /**
     * Menampilkan daftar invoice milik Owner.
     */
    public function index()
    {
        $ownerId = auth()->id();

        $invoices = Invoice::with([
            'property',
            'room',
            'tenant',
            'payments',
        ])
            ->whereHas('property', function ($query) use ($ownerId) {
                $query->where('owner_id', $ownerId);
            })
            ->latest()
            ->paginate(10);

        return view('owner.invoices.index', compact('invoices'));
    }

    /**
     * Menampilkan form pembuatan invoice.
     */
    public function create()
    {
        $ownerId = auth()->id();

        $properties = Property::where('owner_id', $ownerId)
            ->where('is_active', true)
            ->with([
                'rooms' => function ($query) {
                    $query->where('status', 'occupied');
                },
                'rooms.activeOccupancy.tenant',
            ])
            ->get();

        return view('owner.invoices.create', compact('properties'));
    }

    /**
     * Menyimpan invoice baru.
     */
    public function store(Request $request)
    {
        $ownerId = auth()->id();

        $validated = $request->validate([
            'property_id' => [
                'required',
                'integer',
                Rule::exists('properties', 'id')
                    ->where('owner_id', $ownerId),
            ],

            'room_id' => [
                'required',
                'integer',
                Rule::exists('rooms', 'id')
                    ->where('status', 'occupied'),
            ],

            'billing_period_start' => [
                'required',
                'date',
            ],

            'billing_period_end' => [
                'required',
                'date',
                'after_or_equal:billing_period_start',
            ],

            'issued_at' => [
                'required',
                'date',
            ],

            'due_date' => [
                'required',
                'date',
                'after_or_equal:issued_at',
            ],

            'amount' => [
                'required',
                'numeric',
                'min:1',
                'max:9999999999999.99',
            ],

            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        return DB::transaction(function () use ($validated, $ownerId) {

            $room = Room::where('id', $validated['room_id'])
                ->where('property_id', $validated['property_id'])
                ->where('status', 'occupied')
                ->lockForUpdate()
                ->firstOrFail();

            $occupancy = RoomOccupancy::where('room_id', $room->id)
                ->where('status', 'active')
                ->latest('check_in')
                ->first();

            if (!$occupancy) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'room_id' => 'Kamar ini belum memiliki penghuni aktif.',
                    ]);
            }

            $tenant = $occupancy->tenant;

            if (!$tenant || $tenant->role !== 'tenant' || !$tenant->is_active) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'room_id' => 'Data penghuni kamar tidak valid atau tidak aktif.',
                    ]);
            }

            $invoice = Invoice::create([
                'invoice_number' => 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(8)),
                'property_id' => $room->property_id,
                'room_id' => $room->id,
                'tenant_id' => $tenant->id,
                'billing_period_start' => $validated['billing_period_start'],
                'billing_period_end' => $validated['billing_period_end'],
                'issued_at' => $validated['issued_at'],
                'due_date' => $validated['due_date'],
                'amount' => $validated['amount'],
                'description' => $validated['description'] ?? null,
                'status' => 'unpaid',
            ]);

            return redirect()
                ->route('owner.invoices.index')
                ->with('success', 'Invoice berhasil dibuat.');
        });
    }

    /**
     * Menampilkan detail invoice.
     */
    public function show(string $id)
    {
        $ownerId = auth()->id();

        $invoice = Invoice::with([
            'property',
            'room',
            'tenant',
            'payments.verifier',
        ])
            ->whereHas('property', function ($query) use ($ownerId) {
                $query->where('owner_id', $ownerId);
            })
            ->findOrFail($id);

        return view('owner.invoices.show', compact('invoice'));
    }

    /**
     * Menghapus invoice yang belum memiliki pembayaran.
     */
    public function destroy(string $id)
    {
        $ownerId = auth()->id();

        $invoice = Invoice::whereHas('property', function ($query) use ($ownerId) {
            $query->where('owner_id', $ownerId);
        })
            ->with('payments')
            ->findOrFail($id);

        if ($invoice->payments->isNotEmpty()) {
            return back()->with(
                'error',
                'Invoice tidak dapat dihapus karena sudah memiliki riwayat pembayaran.'
            );
        }

        if ($invoice->status === 'paid') {
            return back()->with(
                'error',
                'Invoice yang sudah lunas tidak dapat dihapus.'
            );
        }

        $invoice->delete();

        return redirect()
            ->route('owner.invoices.index')
            ->with('success', 'Invoice berhasil dihapus.');
    }
}
