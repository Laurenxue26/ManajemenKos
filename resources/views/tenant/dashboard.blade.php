
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INNORA - Tenant Portal</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            color-scheme: light;
            --bg: #f6f2f4;
            --sidebar: #241b22;
            --sidebar-text: #f5edf0;
            --sidebar-muted: #c8b8c1;
            --sidebar-hover: #704456;
            --surface: #ffffff;
            --surface-hover: #f4e7ec;
            --border: #eee5ea;
            --text: #30242c;
            --muted: #8c7c86;
            --accent: #704456;
            --accent-text: #ffffff;
            --welcome-start: #35232d;
            --welcome-end: #805064;
            --success-bg: #e8f5ec;
            --success-text: #378052;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            transition: background .25s, color .25s;
        }

        .main {
            margin-left: 250px;
            padding: 35px 40px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            gap: 15px;
        }

        .topbar small {
            color: var(--muted);
            font-size: 11px;
        }

        .top-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .profile {
            height: 40px;
            background: var(--surface);
            border: 1px solid var(--border);
            padding: 0 16px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .welcome {
            background: linear-gradient(
                110deg,
                var(--welcome-start),
                var(--welcome-end)
            );
            color: #ffffff;
            border-radius: 15px;
            padding: 32px 35px;
            margin-bottom: 30px;
        }

        .welcome small {
            color: #e8cbd7;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .welcome h1 {
            font-size: 26px;
            margin: 10px 0;
            color: #ffffff;
        }

        .welcome p {
            color: #ead9e0;
            font-size: 13px;
            line-height: 1.8;
            max-width: 650px;
        }

        .section-title {
            font-size: 17px;
            margin-bottom: 18px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 17px;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 25px;
        }

        .card small {
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .5px;
        }

        .card h2 {
            font-size: 20px;
            margin: 13px 0 8px;
            overflow-wrap: anywhere;
        }

        .card p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        .property-card {
            grid-column: span 2;
            background: linear-gradient(
                120deg,
                var(--surface-hover),
                var(--surface)
            );
        }

        .rent {
            color: var(--accent);
        }

        .status {
            display: inline-block;
            background: var(--success-bg);
            color: var(--success-text);
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            margin-top: 15px;
        }

        .empty {
            background: var(--surface);
            border: 1px dashed var(--border);
            padding: 25px;
            border-radius: 15px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        .alert {
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 12px;
        }

        .success {
            background: var(--success-bg);
            color: var(--success-text);
        }

        .error {
            background: #6A303E;
            color: #FFFFFF;
        }

        footer {
            margin-top: 60px;
            text-align: center;
            color: var(--muted);
            font-size: 10px;
        }

        @media (max-width: 950px) {
            .sidebar {
                width: 225px;
            }

            .main {
                margin-left: 225px;
                padding: 25px;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                max-height: none;
                padding: 20px;
            }

            .sidebar-bottom {
                margin-top: 20px;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .grid {
                grid-template-columns: 1fr;
            }

            .property-card {
                grid-column: span 1;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .welcome {
                padding: 27px;
            }

            .welcome h1 {
                font-size: 23px;
            }
        }
    </style>
    @include('tenant.partials.sidebar-styles')
</head>

<body>

    @include('tenant.partials.sidebar')


    <main class="main">

        <div class="topbar">
            <div>
                <small>PORTAL PENYEWA / DASHBOARD</small>
            </div>

            <div class="top-actions">
                @include('tenant.partials.notification-bell')

                <div class="profile">
                    ♙ {{ $tenant->name }}
                </div>
            </div>
        </div>


        @if(session('success'))
            <div class="alert success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert error">
                {{ session('error') }}
            </div>
        @endif


        <section class="welcome">
            <small>WELCOME BACK 👋</small>

            <h1>Halo, {{ $tenant->name }}!</h1>

            <p>
                Selamat datang kembali di INNORA.
                Nikmati pengalaman tinggal yang lebih nyaman
                dengan pengelolaan kos yang praktis dalam satu platform.
            </p>
        </section>

        @if(isset($upcomingInvoice) && $upcomingInvoice)
            @php
                $isOverdue = $upcomingInvoice->due_date->isPast() || $upcomingInvoice->status === 'overdue';
            @endphp
            <div class="card" style="margin-bottom:24px; border-left: 4px solid {{ $isOverdue ? '#c03950' : '#d97706' }}; display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap;">
                <div>
                    <small style="color:{{ $isOverdue ? '#c03950' : '#d97706' }}; font-weight:700;">
                        {{ $isOverdue ? '⚠ PENGINGAT: TAGIHAN SUDAH JATUH TEMPO' : '🔔 PENGINGAT PEMBAYARAN SEWA' }}
                    </small>
                    <h2 style="font-size:20px; margin:6px 0;">
                        Rp {{ number_format((float) $upcomingInvoice->amount, 0, ',', '.') }}
                    </h2>
                    <p style="font-size:12px; color:var(--muted);">
                        Jatuh tempo: <strong>{{ $upcomingInvoice->due_date->format('d M Y') }}</strong>
                        ({{ $upcomingInvoice->invoice_number }})
                    </p>
                </div>
                <a href="{{ route('tenant.invoices.index') }}" style="background:var(--accent); color:var(--accent-text); padding:10px 16px; border-radius:9px; text-decoration:none; font-size:12px; font-weight:700;">
                    Lihat Pengingat Tagihan →
                </a>
            </div>
        @endif

        <h3 class="section-title" id="my-room">
            My Room Information
        </h3>

        @if($occupancy && $occupancy->room)

            <div class="grid">

                <div class="card property-card">
                    <small>PROPERTY NAME</small>

                    <h2>
                        {{ $occupancy->room->property->name ?? 'Properti tidak tersedia' }}
                    </h2>

                    <p>
                        {{ $occupancy->room->property->address ?? 'Alamat belum tersedia' }}
                    </p>

                    <span class="status">● Active Occupancy</span>
                </div>

                <div class="card">
                    <small>ROOM NUMBER</small>

                    <h2>{{ $occupancy->room->room_number }}</h2>

                    <p>
                        Lantai {{ $occupancy->room->floor ?? '-' }}
                    </p>
                </div>

                <div class="card">
                    <small>MONTHLY RENT</small>

                    <h2 class="rent">
                        Rp {{ number_format((float) $occupancy->room->rent_price, 0, ',', '.') }}
                    </h2>

                    <p>Harga sewa per bulan</p>
                </div>

                <div class="card">
                    <small>CHECK-IN DATE</small>

                    <h2>
                        {{ $occupancy->check_in ? $occupancy->check_in->format('d M Y') : '-' }}
                    </h2>

                    <p>Tanggal mulai menghuni</p>
                </div>

            </div>

        @else

            <div class="empty">
                <strong>Belum ada kamar aktif.</strong><br>
                Informasi kamar akan muncul setelah akun kamu
                terhubung dengan penempatan kamar oleh Owner.
            </div>

        @endif


        <footer>
            © {{ date('Y') }} INNORA Smart Kost Management System.
            All Rights Reserved.
        </footer>

    </main>


</body>
</html>
