<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pemasaran | Super Admin INNORA</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: #f6f2f4; color: #30242c; min-height: 100vh; }
        .main { margin-left: 250px; padding: 35px 40px; min-height: 100vh; }
        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px; gap: 15px; }
        .topbar h2 { font-size: 23px; }
        .topbar p { color: #8c7c86; font-size: 12px; margin-top: 6px; }
        .profile { height: 40px; background: #ffffff; border: 1px solid #eee5ea; padding: 0 16px; border-radius: 12px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; }
        .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; margin-bottom: 24px; }
        .stat-card { background: #ffffff; border: 1px solid #eee5ea; border-radius: 14px; padding: 20px 22px; }
        .stat-card small { color: #8c7c86; font-size: 10px; font-weight: 800; letter-spacing: 1px; text-transform: uppercase; }
        .stat-card h2 { font-size: 24px; margin: 8px 0 4px; }
        .stat-card p { color: #8c7c86; font-size: 11px; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .card { background: #ffffff; border: 1px solid #eee5ea; border-radius: 16px; padding: 24px; }
        .card h3 { font-size: 16px; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 10px; text-transform: uppercase; color: #9b8991; padding: 12px 10px; border-bottom: 1px solid #eee7eb; }
        td { padding: 12px 10px; border-bottom: 1px solid #f2edf0; font-size: 12px; }
        @media(max-width: 1050px) { .stats { grid-template-columns: repeat(2, 1fr); } .grid-2 { grid-template-columns: 1fr; } }
        @media(max-width: 700px) { .main { margin-left: 70px; padding: 22px 15px; } .stats { grid-template-columns: 1fr; } }
    </style>
    @include('admin.partials.sidebar-styles')
</head>
<body>
    @include('admin.partials.sidebar')

    <main class="main">
        <div class="topbar">
            <div>
                <h2>📈 Laporan Pemasaran</h2>
                <p>Ringkasan performa kampanye short link dan pertumbuhan pengguna platform INNORA.</p>
            </div>
            <div class="profile">★ {{ auth()->user()->name }}</div>
        </div>

        <section class="stats">
            <div class="stat-card">
                <small>Total Klik Short Link</small>
                <h2>{{ $totalClicks }}</h2>
                <p>Dari {{ $totalLinks }} tautan aktif</p>
            </div>
            <div class="stat-card">
                <small>Pertumbuhan Owner</small>
                <h2>{{ $totalOwners }}</h2>
                <p>Admin kos terdaftar</p>
            </div>
            <div class="stat-card">
                <small>Total Penyewa</small>
                <h2>{{ $totalTenants }}</h2>
                <p>Akun penghuni kos</p>
            </div>
            <div class="stat-card">
                <small>Konversi Pendaftaran QR</small>
                <h2>{{ $approvedRegistrations }} / {{ $totalRegistrations }}</h2>
                <p>Permintaan disetujui</p>
            </div>
        </section>

        <div class="grid-2">
            <div class="card">
                <h3>Top Performa Short Link</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Slug</th>
                            <th>Judul Kampanye</th>
                            <th>Klik</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topLinks as $link)
                            <tr>
                                <td><strong>/s/{{ $link->slug }}</strong></td>
                                <td>{{ $link->title ?? '-' }}</td>
                                <td><strong>{{ $link->clicks }}</strong></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" style="text-align:center; padding:20px; color:#8c7c86;">Belum ada data short link.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card">
                <h3>Pendaftaran Penghuni Terbaru (QR)</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Properti</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentRegistrations as $reg)
                            <tr>
                                <td><strong>{{ $reg->name }}</strong></td>
                                <td>{{ $reg->property->name ?? '-' }}</td>
                                <td>{{ strtoupper($reg->status) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" style="text-align:center; padding:20px; color:#8c7c86;">Belum ada pendaftaran masuk.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>

