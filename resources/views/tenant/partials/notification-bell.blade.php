@php
    $notifTenantId = auth()->id();

    $notifInvoices = \App\Models\Invoice::where('tenant_id', $notifTenantId)
        ->whereIn('status', ['unpaid', 'overdue', 'rejected'])
        ->orderBy('due_date', 'asc')
        ->limit(5)
        ->get();

    $notifReports = \App\Models\MaintenanceReport::where('reporter_id', $notifTenantId)
        ->latest('updated_at')
        ->limit(5)
        ->get();

    $activeReportCount = $notifReports->whereNotIn('status', ['completed', 'rejected', 'unsubstantiated'])->count();
    $notifCount = $notifInvoices->count() + $activeReportCount;

    $reportStatusLabels = [
        'pending' => 'Menunggu',
        'acknowledged' => 'Diterima',
        'inspection' => 'Inspeksi',
        'in_progress' => 'Diproses',
        'waiting_approval' => 'Menunggu Persetujuan',
        'revision' => 'Revisi',
        'completed' => 'Selesai',
        'rejected' => 'Ditolak',
        'unsubstantiated' => 'Tidak Terbukti',
    ];
@endphp

<style>
    .notif-wrap {
        position: relative;
        display: inline-block;
    }

    .notif-btn {
        position: relative;
        height: 40px;
        background: #ffffff;
        border: 1px solid #eee5ea;
        color: #30242c;
        padding: 0 13px;
        border-radius: 12px;
        font-size: 18px;
        line-height: 1;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: .2s;
    }

    .notif-btn:hover {
        background: #f4e7ec;
        border-color: #d9c3ce;
    }

    .notif-badge {
        background: #c03950;
        color: #ffffff;
        font-size: 10px;
        font-weight: 800;
        padding: 2px 6px;
        border-radius: 999px;
        line-height: 1.2;
    }

    .notif-panel {
        display: none;
        position: absolute;
        right: 0;
        top: calc(100% + 10px);
        width: 330px;
        max-height: 420px;
        overflow-y: auto;
        background: #ffffff;
        border: 1px solid #eee5ea;
        border-radius: 14px;
        box-shadow: 0 12px 30px rgba(36, 27, 34, 0.14);
        z-index: 100;
        text-align: left;
    }

    .notif-panel.open {
        display: block;
    }

    .notif-head {
        padding: 14px 16px;
        border-bottom: 1px solid #f2eaee;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13px;
        font-weight: 800;
        color: #30242c;
    }

    .notif-head span {
        font-size: 11px;
        font-weight: 600;
        color: #8c7c86;
    }

    .notif-item {
        display: block;
        padding: 12px 16px;
        border-bottom: 1px solid #f7f2f5;
        text-decoration: none;
        color: #30242c;
        transition: .15s;
    }

    .notif-item:hover {
        background: #faf6f8;
    }

    .notif-item-title {
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .notif-item-desc {
        font-size: 11px;
        color: #7d6d76;
        line-height: 1.5;
    }

    .notif-tag {
        display: inline-block;
        font-size: 10px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 999px;
        margin-top: 6px;
    }

    .notif-tag.due {
        background: #fde9ec;
        color: #a3364b;
    }

    .notif-tag.info {
        background: #f3e8ed;
        color: #704456;
    }

    .notif-empty {
        padding: 28px 16px;
        text-align: center;
        font-size: 12px;
        color: #8c7c86;
    }
</style>

<div class="notif-wrap" id="notifWrap">
    <button type="button" class="notif-btn" id="notifToggle" aria-label="Notifikasi">
        🔔
        @if($notifCount > 0)
            <span class="notif-badge">{{ $notifCount }}</span>
        @endif
    </button>

    <div class="notif-panel" id="notifPanel">
        <div class="notif-head">
            Notifikasi
            <span>{{ $notifCount }} aktif</span>
        </div>

        @forelse($notifInvoices as $inv)
            @php
                $isDue = $inv->due_date->isPast() || $inv->status === 'overdue';
            @endphp
            <a href="{{ route('tenant.invoices.index') }}" class="notif-item">
                <div class="notif-item-title">
                    {{ $isDue ? '⚠ Tagihan Jatuh Tempo' : '💳 Pengingat Tagihan Sewa' }}
                </div>
                <div class="notif-item-desc">
                    {{ $inv->invoice_number }} &middot;
                    <strong>Rp {{ number_format((float) $inv->amount, 0, ',', '.') }}</strong><br>
                    Jatuh tempo: {{ $inv->due_date->format('d M Y') }}
                </div>
                <span class="notif-tag due">
                    {{ $isDue ? 'Sudah Jatuh Tempo' : 'Belum Dibayar' }}
                </span>
            </a>
        @empty
        @endforelse

        @forelse($notifReports as $rep)
            <div class="notif-item">
                <div class="notif-item-title">🔧 Laporan: {{ $rep->title }}</div>
                <div class="notif-item-desc">
                    Diperbarui {{ $rep->updated_at->diffForHumans() }}
                </div>
                <span class="notif-tag info">
                    Status: {{ $reportStatusLabels[$rep->status] ?? ucfirst($rep->status) }}
                </span>
            </div>
        @empty
        @endforelse

        @if($notifInvoices->isEmpty() && $notifReports->isEmpty())
            <div class="notif-empty">
                Belum ada notifikasi saat ini.
            </div>
        @endif
    </div>
</div>

<script>
    (function () {
        const toggle = document.getElementById('notifToggle');
        const panel = document.getElementById('notifPanel');
        const wrap = document.getElementById('notifWrap');

        if (!toggle || !panel || !wrap) return;

        toggle.addEventListener('click', function (e) {
            e.stopPropagation();
            panel.classList.toggle('open');
        });

        document.addEventListener('click', function (e) {
            if (!wrap.contains(e.target)) {
                panel.classList.remove('open');
            }
        });
    })();
</script>

