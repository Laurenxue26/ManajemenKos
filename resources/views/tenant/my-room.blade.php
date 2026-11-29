<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Room | INNORA</title>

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
            min-height: 100vh;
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
            margin-bottom: 30px;
            gap: 15px;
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
            background: #ffffff;
            border: 1px solid #eee5ea;
            padding: 0 16px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .card {
            background: #ffffff;
            border: 1px solid #eee5ea;
            border-radius: 15px;
            padding: 25px;
        }

        .property-card {
            grid-column: span 2;
        }

        .card small {
            color: #8c7c86;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .card h2 {
            font-size: 22px;
            margin: 10px 0;
        }

        .card p {
            color: #8c7c86;
            font-size: 13px;
            line-height: 1.6;
        }

        .rent {
            color: #704456;
        }

        .status {
            display: inline-block;
            margin-top: 12px;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            background: #e8f5ec;
            color: #378052;
        }

        .empty {
            background: #ffffff;
            border: 1px dashed #d8c8d1;
            border-radius: 15px;
            padding: 40px 25px;
            text-align: center;
            color: #8c7c86;
            font-size: 13px;
            line-height: 1.8;
        }

        @media(max-width: 850px) {
            .grid {
                grid-template-columns: 1fr;
            }

            .property-card {
                grid-column: span 1;
            }
        }

        @media(max-width: 700px) {
            .sidebar {
                width: 70px;
                padding: 25px 8px;
            }

            .logo {
                font-size: 12px;
                text-align: center;
            }

            .tagline, .menu-title {
                display: none;
            }

            .menu a {
                font-size: 0;
                justify-content: center;
                padding: 14px 5px;
            }

            .main {
                margin-left: 70px;
                padding: 22px 15px;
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
                <h2>My Room</h2>
                <p>Informasi detail kamar dan properti kos yang sedang Anda huni.</p>
            </div>

            <div style="display:flex; align-items:center; gap:12px;">
                @include('tenant.partials.notification-bell')

                <div class="profile">
                    ♙ {{ $tenant->name }}
                </div>
            </div>
        </div>

        @if($occupancy && $occupancy->room)
            <div class="grid">
                <div class="card property-card">
                    <small>NAMA PROPERTI</small>
                    <h2>{{ $occupancy->room->property->name ?? 'Properti tidak tersedia' }}</h2>
                    <p>{{ $occupancy->room->property->address ?? 'Alamat belum tersedia' }}</p>
                    <span class="status">● Hunian Aktif</span>
                </div>

                <div class="card">
                    <small>NOMOR KAMAR</small>
                    <h2>{{ $occupancy->room->room_number }}</h2>
                    <p>Lantai {{ $occupancy->room->floor ?? '-' }}</p>
                </div>

                <div class="card">
                    <small>SEWA PER BULAN</small>
                    <h2 class="rent">Rp {{ number_format((float) $occupancy->room->rent_price, 0, ',', '.') }}</h2>
                    <p>Harga sewa bulanan</p>
                </div>

                <div class="card">
                    <small>TANGGAL MASUK</small>
                    <h2>{{ $occupancy->check_in ? $occupancy->check_in->format('d M Y') : '-' }}</h2>
                    <p>Tanggal mulai menghuni</p>
                </div>

                <div class="card">
                    <small>STATUS KAMAR</small>
                    <h2>{{ ucfirst($occupancy->status) }}</h2>
                    <p>Status hunian saat ini</p>
                </div>
            </div>
        @else
            <div class="empty">
                <strong>Belum ada kamar aktif.</strong><br>
                Informasi kamar akan muncul setelah akun Anda terhubung dengan penempatan kamar oleh Pemilik Kos.
            </div>
        @endif
    </main>

</body>
</html>

