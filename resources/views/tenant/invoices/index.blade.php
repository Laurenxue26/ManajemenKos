
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rent & Payment | INNORA</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background: #f6f2f4;
            color: #30242c;
        }

        .main {
            margin-left: 250px;
            padding: 35px 40px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .topbar h2 {
            font-size: 23px;
        }

        .topbar p {
            color: #8c7c86;
            font-size: 12px;
            margin-top: 6px;
        }

        .profile {
            height: 40px;
            background: white;
            padding: 0 16px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid #eee5ea;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .welcome {
            background: linear-gradient(110deg, #35232d, #805064);
            color: white;
            padding: 28px 30px;
            border-radius: 15px;
            margin-bottom: 25px;
        }

        .welcome h2 {
            font-size: 22px;
            margin-bottom: 9px;
        }

        .welcome p {
            color: #ead9e0;
            font-size: 12px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 13px;
            border: 1px solid #eee5ea;
        }

        .card .label {
            color: #95848e;
            font-size: 11px;
        }

        .card h2 {
            font-size: 27px;
            margin: 13px 0 5px;
        }

        .card small {
            color: #9e788a;
            font-size: 10px;
        }

        .section-title {
            font-size: 15px;
            margin-bottom: 18px;
        }

        .invoice-card {
            background: white;
            border: 1px solid #eee5ea;
            border-radius: 13px;
            padding: 23px;
            margin-bottom: 15px;
        }

        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 18px;
        }

        .invoice-header h3 {
            font-size: 15px;
            margin-bottom: 6px;
        }

        .invoice-header small {
            color: #95848e;
            font-size: 11px;
        }

        .invoice-details {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            padding: 17px 0;
            border-top: 1px solid #f0e9ed;
            border-bottom: 1px solid #f0e9ed;
        }

        .detail span {
            display: block;
            color: #95848e;
            font-size: 10px;
            margin-bottom: 7px;
        }

        .detail strong {
            font-size: 12px;
        }

        .invoice-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding-top: 17px;
        }

        .amount-label {
            font-size: 10px;
            color: #95848e;
            margin-bottom: 5px;
        }

        .amount {
            font-size: 19px;
            font-weight: 800;
            color: #805064;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-unpaid,
        .status-overdue,
        .status-rejected {
            background: #fbe9ec;
            color: #b34d60;
        }

        .status-waiting_verification {
            background: #fff2dc;
            color: #a87524;
        }

        .status-paid {
            background: #e5f4e9;
            color: #43865a;
        }

        .empty {
            background: white;
            border: 1px solid #eee5ea;
            border-radius: 13px;
            padding: 50px 20px;
            text-align: center;
            color: #95848e;
        }

        .empty h3 {
            color: #493641;
            font-size: 16px;
            margin-bottom: 8px;
        }

        .pagination {
            margin-top: 20px;
        }

        .pagination nav {
            display: flex;
            justify-content: center;
        }

        .pagination a,
        .pagination span {
            display: inline-block;
            padding: 8px 12px;
            margin: 3px;
            background: white;
            border: 1px solid #eee5ea;
            border-radius: 7px;
            color: #704456;
            text-decoration: none;
            font-size: 12px;
        }

        @media(max-width: 1100px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 700px) {
            .sidebar {
                width: 70px;
                padding: 25px 8px;
            }

            .logo {
                font-size: 12px;
                padding: 10px 0 30px;
                text-align: center;
            }

            .menu-title {
                display: none;
            }

            .menu a {
                font-size: 0;
                text-align: center;
                padding: 15px 5px;
            }

            .main {
                margin-left: 70px;
                padding: 22px 15px;
            }

            .topbar h2 {
                font-size: 18px;
            }

            .profile {
                font-size: 10px;
                padding: 9px;
            }

            .stats {
                gap: 10px;
            }

            .card {
                padding: 15px;
            }

            .card h2 {
                font-size: 21px;
            }

            .invoice-details {
                grid-template-columns: 1fr 1fr;
            }

            .invoice-footer {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
    @include('tenant.partials.sidebar-styles')
</head>

<body>

@include('tenant.partials.sidebar')


<main class="main">

    <header class="topbar">
        <div>
            <h2>Pengingat Sewa & Pembayaran</h2>
            <p>Informasi tanggal jatuh tempo dan besaran nominal tagihan kos Anda.</p>
        </div>

        <div style="display:flex; align-items:center; gap:12px;">
            @include('tenant.partials.notification-bell')

            <div class="profile">
                ♙ &nbsp; {{ auth()->user()->name }}
            </div>
        </div>
    </header>


    @if($nextDueInvoice)
        @php
            $isOverdue = $nextDueInvoice->due_date->isPast() || $nextDueInvoice->status === 'overdue';
        @endphp
        <section class="welcome" style="background: {{ $isOverdue ? 'linear-gradient(110deg, #6d1f30, #a3364b)' : 'linear-gradient(110deg, #35232d, #805064)' }};">
            <h2>
                {{ $isOverdue ? '⚠ Pengingat: Ada Tagihan Sudah Jatuh Tempo!' : '🔔 Pengingat Tagihan Sewa Kos' }}
            </h2>
            <p style="font-size:13px; margin-top:6px;">
                Anda memiliki <strong>{{ $dueInvoices->count() }} tagihan</strong> yang perlu dibayar dengan total nominal
                <strong>Rp {{ number_format($totalDueAmount, 0, ',', '.') }}</strong>.
                Jatuh tempo terdekat: <strong>{{ $nextDueInvoice->due_date->format('d M Y') }}</strong>.
            </p>
        </section>
    @else
        <section class="welcome" style="background: linear-gradient(110deg, #214e36, #378052);">
            <h2>✓ Tidak Ada Tagihan Jatuh Tempo</h2>
            <p style="font-size:13px; margin-top:6px;">
                Saat ini seluruh tagihan sewa kos Anda sudah lunas atau sedang menunggu verifikasi.
            </p>
        </section>
    @endif


    <!-- INVOICE STATISTICS -->

    <section class="stats">

        <div class="card">
            <div class="label">TOTAL INVOICES</div>
            <h2>{{ $totalInvoices }}</h2>
            <small>All rental invoices</small>
        </div>

        <div class="card">
            <div class="label">UNPAID INVOICES</div>
            <h2>{{ $unpaidInvoices }}</h2>
            <small>Require payment</small>
        </div>

        <div class="card">
            <div class="label">WAITING VERIFICATION</div>
            <h2>{{ $waitingInvoices }}</h2>
            <small>Payment being reviewed</small>
        </div>

        <div class="card">
            <div class="label">PAID INVOICES</div>
            <h2>{{ $paidInvoices }}</h2>
            <small>Successfully verified</small>
        </div>

    </section>


    <!-- INVOICE LIST -->

    <section>

        <h3 class="section-title">Daftar Pengingat Tagihan</h3>

        @if($invoices->count() > 0)

            @foreach($invoices as $invoice)

                @php
                    $statusLabels = [
                        'unpaid' => 'Belum Dibayar',
                        'waiting_verification' => 'Menunggu Verifikasi',
                        'paid' => 'Lunas',
                        'rejected' => 'Ditolak',
                        'overdue' => 'Jatuh Tempo',
                    ];

                    $statusLabel = $statusLabels[$invoice->status] ?? ucfirst($invoice->status);
                @endphp

                <div class="invoice-card">

                    <div class="invoice-header">

                        <div>
                            <h3>{{ $invoice->invoice_number }}</h3>

                            <small>
                                {{ $invoice->property->name ?? 'Property' }}
                                -
                                Room {{ $invoice->room->room_number ?? '-' }}
                            </small>
                        </div>

                        <span class="status status-{{ $invoice->status }}">
                            {{ $statusLabel }}
                        </span>

                    </div>


                    <div class="invoice-details">

                        <div class="detail">
                            <span>Periode Sewa</span>
                            <strong>
                                {{ $invoice->billing_period_start->format('d M Y') }}
                                -
                                {{ $invoice->billing_period_end->format('d M Y') }}
                            </strong>
                        </div>

                        <div class="detail">
                            <span>Tanggal Terbit</span>
                            <strong>{{ $invoice->issued_at->format('d M Y') }}</strong>
                        </div>

                        <div class="detail">
                            <span>Tanggal Jatuh Tempo</span>
                            <strong>{{ $invoice->due_date->format('d M Y') }}</strong>
                        </div>

                    </div>


                    <div class="invoice-footer">

                        <div>
                            <div class="amount-label">BESARAN NOMINAL</div>

                            <div class="amount">
                                Rp {{ number_format((float) $invoice->amount, 0, ',', '.') }}
                            </div>
                        </div>

                        @if($invoice->status === 'unpaid' || $invoice->status === 'overdue' || $invoice->status === 'rejected')
                            <div style="font-size:11px; color:#a34d5b; font-weight:600;">
                                Pengingat: Segera lakukan pembayaran sebelum {{ $invoice->due_date->format('d M Y') }}.
                            </div>
                        @elseif($invoice->status === 'waiting_verification')
                            <div style="font-size:11px; color:#a87524;">
                                Pembayaran sedang menunggu verifikasi Pemilik Kos.
                            </div>
                        @elseif($invoice->status === 'paid')
                            <div style="font-size:11px; color:#43865a;">
                                Pembayaran sudah lunas dan terverifikasi.
                            </div>
                        @endif

                    </div>

                </div>

            @endforeach

            <div class="pagination">
                {{ $invoices->links() }}
            </div>

        @else

            <div class="empty">
                <h3>No Invoices Yet</h3>
                <p>Your rental invoices will appear here when they are generated.</p>
            </div>

        @endif

    </section>

</main>

</body>
</html>
