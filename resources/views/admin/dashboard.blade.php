<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Dashboard | INNORA</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: #f6f2f4; color: #30242c; min-height: 100vh; }
        .main { margin-left: 250px; padding: 35px 40px; min-height: 100vh; }
        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px; gap: 15px; }
        .topbar h2 { font-size: 23px; }
        .topbar p { color: #8c7c86; font-size: 12px; margin-top: 6px; }
        .profile { height: 40px; background: #ffffff; border: 1px solid #eee5ea; padding: 0 16px; border-radius: 12px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; }
        .welcome { background: linear-gradient(110deg, #35232d, #805064); color: #ffffff; padding: 28px 32px; border-radius: 15px; margin-bottom: 25px; }
        .welcome h2 { font-size: 22px; margin-bottom: 8px; }
        .welcome p { color: #ead9e0; font-size: 13px; }
        .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; margin-bottom: 25px; }
        .stat-card { background: #ffffff; border: 1px solid #eee5ea; border-radius: 14px; padding: 20px 22px; }
        .stat-card small { color: #8c7c86; font-size: 10px; font-weight: 800; letter-spacing: 1px; text-transform: uppercase; }
        .stat-card h2 { font-size: 24px; margin: 8px 0 4px; }
        .stat-card p { color: #8c7c86; font-size: 11px; }
        .card { background: #ffffff; border: 1px solid #eee5ea; border-radius: 16px; padding: 24px; }
        .card h3 { font-size: 16px; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 10px; text-transform: uppercase; color: #9b8991; padding: 12px 10px; border-bottom: 1px solid #eee7eb; }
        td { padding: 13px 10px; border-bottom: 1px solid #f2edf0; font-size: 13px; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; }
        .badge-ok { background: #e8f5ec; color: #28633c; }
        .badge-off { background: #fde9ec; color: #a3364b; }
        @media(max-width: 1050px) { .stats { grid-template-columns: repeat(2, 1fr); } }
        @media(max-width: 700px) { .main { margin-left: 70px; padding: 22px 15px; } .stats { grid-template-columns: 1fr; } }
    </style>
    @include('admin.partials.sidebar-styles')
</head>
<body>
    @include('admin.partials.sidebar')

    <main class="main">
        <div class="topbar">
            <div>
                <h2>Overview Platform INNORA</h2>
                <p>Pusat kendali seluruh Owner, langganan, properti, dan device platform.</p>
            </div>
            <div class="profile">★ {{ auth()->user()->name }}</div>
        </div>

        <section class="welcome">
            <h2>Selamat Datang, Super Admin!</h2>
            <p>Pantau seluruh bisnis kos pelanggan INNORA, paket langganan, perangkat IoT, dan tautan pendek dari satu pusat kendali.</p>
        </section>

        <section class="stats">
            <div class="stat-card">
                <small>Total Owner</small>
                <h2>{{ $totalOwners }}</h2>
                <p>{{ $activeOwners }} akun aktif</p>
            </div>
            <div class="stat-card">
                <small>Properti Terdaftar</small>
                <h2>{{ $totalProperties }}</h2>
                <p>{{ $totalRooms }} total kamar</p>
            </div>
            <div class="stat-card">
                <small>Langganan Aktif</small>
                <h2>{{ $activeSubscriptions }}</h2>
                <p>Total device: {{ $totalDevices }}</p>
            </div>
            <div class="stat-card">
                <small>Pendapatan Langganan</small>
                <h2 style="color:#28633c;">Rp {{ number_format($subscriptionRevenue, 0, ',', '.') }}</h2>
                <p>{{ $totalTenants }} penyewa di platform</p>
            </div>
        </section>

        <div class="card">
            <h3>Owner Terbaru</h3>
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOwners as $owner)
                        <tr>
                            <td><strong>{{ $owner->name }}</strong></td>
                            <td>{{ $owner->email }}</td>
                            <td>{{ $owner->phone ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $owner->is_active ? 'badge-ok' : 'badge-off' }}">
                                    {{ $owner->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" style="text-align:center; color:#8c7c86; padding:20px;">Belum ada Owner terdaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>

