<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;

class TenantInvoiceController extends Controller
{
    public function index()
    {
        $tenantId = auth()->id();

        $invoices = Invoice::with(['property', 'room', 'payments'])
            ->where('tenant_id', $tenantId)
            ->latest('billing_period_start')
            ->paginate(10);

        $totalInvoices = Invoice::where('tenant_id', $tenantId)->count();

        $unpaidInvoices = Invoice::where('tenant_id', $tenantId)
            ->whereIn('status', ['unpaid', 'overdue', 'rejected'])
            ->count();

        $waitingInvoices = Invoice::where('tenant_id', $tenantId)
            ->where('status', 'waiting_verification')
            ->count();

        $paidInvoices = Invoice::where('tenant_id', $tenantId)
            ->where('status', 'paid')
            ->count();

        $dueInvoices = Invoice::where('tenant_id', $tenantId)
            ->whereIn('status', ['unpaid', 'overdue', 'rejected'])
            ->orderBy('due_date', 'asc')
            ->get();

        $totalDueAmount = (float) $dueInvoices->sum('amount');
        $nextDueInvoice = $dueInvoices->first();

        return view('tenant.invoices.index', compact(
            'invoices',
            'totalInvoices',
            'unpaidInvoices',
            'waitingInvoices',
            'paidInvoices',
            'dueInvoices',
            'totalDueAmount',
            'nextDueInvoice'
        ));
    }
}
