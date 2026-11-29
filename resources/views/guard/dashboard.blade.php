<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penjaga Kos | INNORA</title>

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

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #241b22;
            color: #f5edf0;
            padding: 26px 16px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            z-index: 30;
            transition: transform .25s ease;
        }

        body.sidebar-collapsed .sidebar {
            transform: translateX(-100%);
        }

        body.sidebar-collapsed .main {
            margin-left: 0 !important;
            padding-left: 80px !important;
        }

        .sidebar-open-btn {
            display: none;
            position: fixed;
            top: 28px;
            left: 22px;
            z-index: 25;
            width: 40px;
            height: 40px;
            border-radius: 11px;
            background: #ffffff;
            border: 1px solid #eee5ea;
            color: #30242c;
            font-size: 18px;
            cursor: pointer;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(36, 27, 34, 0.08);
        }

        body.sidebar-collapsed .sidebar-open-btn {
            display: inline-flex;
        }

        .brand {
            padding: 0 12px 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            margin-bottom: 4px;
        }

        .brand-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .logo {
            font-size: 24px;
            font-weight: 800;
            letter-spacing: 3px;
            color: #f5edf0;
        }

        .logo span {
            color: #d99baf;
        }

        .tagline {
            color: #9f8995;
            font-size: 9px;
            letter-spacing: 0.8px;
            margin-top: 4px;
        }

        .sidebar-toggle-btn {
            background: rgba(255, 255, 255, 0.08);
            border: none;
            color: #f5edf0;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar-toggle-btn:hover {
            background: #704456;
        }

        .menu-title {
            color: #9f8995;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin: 20px 12px 8px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            margin-bottom: 4px;
            color: #c8b8c1;
            text-decoration: none;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 500;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #704456;
            color: #ffffff;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 25px;
        }

        .logout button {
            width: 100%;
            background: transparent;
            border: 1px solid #44343f;
            color: #c8b8c1;
            padding: 12px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 700;
            font-size: 12px;
        }

        .logout button:hover {
            background: #704456;
            color: #ffffff;
        }

        .main {
            margin-left: 250px;
            padding: 35px 40px;
            min-height: 100vh;
            transition: margin-left .25s ease, padding-left .25s ease;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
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

        .alert-success {
            background: #e8f5ec;
            color: #28633c;
            border: 1px solid #cce7d4;
            padding: 14px 18px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 22px;
        }

        .welcome {
            background: linear-gradient(110deg, #35232d, #805064);
            color: #ffffff;
            padding: 28px 32px;
            border-radius: 15px;
            margin-bottom: 25px;
        }

        .welcome h2 {
            font-size: 22px;
            margin-bottom: 8px;
        }

        .welcome p {
            color: #ead9e0;
            font-size: 13px;
            line-height: 1.6;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: #ffffff;
            border: 1px solid #eee5ea;
            border-radius: 14px;
            padding: 20px 22px;
        }

        .stat-card small {
            color: #8c7c86;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .stat-card h2 {
            font-size: 28px;
            margin: 8px 0 4px;
        }

        .stat-card p {
            color: #8c7c86;
            font-size: 11px;
        }

        .stat-danger h2 {
            color: #c03950;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 25px;
        }

        .card {
            background: #ffffff;
            border: 1px solid #eee5ea;
            border-radius: 16px;
            padding: 24px;
        }

        .card h3 {
            font-size: 16px;
            margin-bottom: 6px;
        }

        .card-sub {
            color: #8c7c86;
            font-size: 12px;
            margin-bottom: 18px;
        }

        .list-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 14px 0;
            border-bottom: 1px solid #f2eaee;
        }

        .list-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge-danger {
            background: #fde9ec;
            color: #a3364b;
        }

        .badge-warn {
            background: #fff2d9;
            color: #a87622;
        }

        .btn-resolve {
            background: #28633c;
            color: #ffffff;
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-resolve:hover {
            background: #1f4f2f;
        }

        .empty {
            color: #8c7c86;
            font-size: 12px;
            padding: 12px 0;
        }

        @media(max-width: 1050px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .grid-2 {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 700px) {
            .main {
                margin-left: 70px;
                padding: 22px 15px;
            }

            .stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
    @include('guard.partials.sidebar-styles')
</head>
<body>

    @include('guard.partials.sidebar')

    <main class="main">
        <div class="topbar">
            <div>
                <h2>Dashboard Penjaga Kos</h2>
                <p>Pantau keamanan, sinyal SOS darurat, dan laporan kerusakan kos.</p>
            </div>

            <div class="profile">
                ♧ {{ $guard->name }}
            </div>
        </div>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <section class="welcome">
            <h2>Halo, {{ $guard->name }}!</h2>
            <p>
                Selamat bertugas menjaga keamanan dan kenyamanan penghuni kos INNORA.
            </p>
        </section>

        <section class="stats">
            <div class="stat-card {{ $activeSosAlerts->count() > 0 ? 'stat-danger' : '' }}">
                <small>Sinyal SOS Aktif</small>
                <h2>{{ $activeSosAlerts->count() }}</h2>
                <p>Perlu respon segera</p>
            </div>

            <div class="stat-card">
                <small>Laporan Kerusakan</small>
                <h2>{{ $pendingReports->count() }}</h2>
                <p>Belum selesai ditangani</p>
            </div>

            <div class="stat-card">
                <small>Properti Dijaga</small>
                <h2>{{ $properties->count() }}</h2>
                <p>Cabang kos tugas Anda</p>
            </div>

            <div class="stat-card">
                <small>Kamar Terisi</small>
                <h2>{{ $occupiedRooms }} / {{ $totalRooms }}</h2>
                <p>Total hunian saat ini</p>
            </div>
        </section>

        <div class="grid-2">
            <div class="card" id="sos-section">
                <h3>🚨 Sinyal SOS Darurat Masuk</h3>
                <p class="card-sub">Peringatan darurat aktif yang dikirim oleh penyewa.</p>

                @forelse($activeSosAlerts as $alert)
                    <div class="list-item">
                        <div>
                            <strong style="font-size:13px; color:#a3364b;">
                                {{ $alert->tenant->name ?? 'Penyewa' }}
                                @if($alert->room)
                                    &middot; Kamar {{ $alert->room->room_number }}
                                @endif
                            </strong>
                            <p style="font-size:12px; color:#6b5b64; margin-top:4px;">
                                Kategori: <strong>{{ ucfirst($alert->category) }}</strong>
                                @if($alert->message)
                                    — {{ $alert->message }}
                                @endif
                            </p>
                            <small style="font-size:11px; color:#9b8993;">
                                {{ $alert->property->name ?? 'Kos' }} &middot; {{ $alert->created_at->format('d M Y, H:i') }}
                            </small>
                        </div>

                        <form action="{{ route('guard.sos.resolve', $alert->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-resolve">✓ Ditangani</button>
                        </form>
                    </div>
                @empty
                    <div class="empty">Tidak ada sinyal SOS aktif saat ini. Kondisi aman.</div>
                @endforelse
            </div>

            <div class="card" id="reports-section">
                <h3>🔧 Laporan Kerusakan Terbaru</h3>
                <p class="card-sub">Keluhan fasilitas dari penghuni yang sedang aktif.</p>

                @forelse($pendingReports as $report)
                    <div class="list-item">
                        <div>
                            <strong style="font-size:13px;">{{ $report->title }}</strong>
                            <p style="font-size:12px; color:#6b5b64; margin-top:4px;">
                                {{ $report->property->name ?? 'Properti' }}
                                @if($report->room)
                                    &middot; Kamar {{ $report->room->room_number }}
                                @endif
                            </p>
                            <small style="font-size:11px; color:#9b8993;">
                                Pelapor: {{ $report->reporter->name ?? '-' }} &middot; {{ $report->created_at->format('d M Y') }}
                            </small>
                        </div>

                        <span class="badge badge-warn">{{ ucfirst(str_replace('_', ' ', $report->status)) }}</span>
                    </div>
                @empty
                    <div class="empty">Belum ada laporan kerusakan yang aktif.</div>
                @endforelse
            </div>
        </div>

        <div class="card" id="properties-section">
            <h3>⌂ Daftar Properti Tugas Anda</h3>
            <p class="card-sub">Cabang kos yang ditugaskan kepada Anda oleh Pemilik Kos.</p>

            @forelse($properties as $property)
                <div class="list-item">
                    <div>
                        <strong style="font-size:14px;">{{ $property->name }}</strong>
                        <p style="font-size:12px; color:#6b5b64; margin-top:4px;">{{ $property->address }}</p>
                    </div>
                    <span class="badge badge-danger" style="background:#f3e8ed; color:#704456;">
                        {{ $property->occupied_rooms_count }}/{{ $property->rooms_count }} Kamar Terisi
                    </span>
                </div>
            @empty
                <div class="empty">Belum ada properti yang ditugaskan kepada Anda. Hubungi Pemilik Kos untuk penugasan.</div>
            @endforelse
        </div>
    </main>

</body>
</html>
