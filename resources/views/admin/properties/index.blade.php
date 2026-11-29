<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Properti | Super Admin INNORA</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: #f6f2f4; color: #30242c; min-height: 100vh; }
        .main { margin-left: 250px; padding: 35px 40px; min-height: 100vh; }
        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px; gap: 15px; }
        .topbar h2 { font-size: 23px; }
        .topbar p { color: #8c7c86; font-size: 12px; margin-top: 6px; }
        .profile { height: 40px; background: #ffffff; border: 1px solid #eee5ea; padding: 0 16px; border-radius: 12px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; }
        .card { background: #ffffff; border: 1px solid #eee5ea; border-radius: 16px; padding: 24px; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 10px; text-transform: uppercase; color: #9b8991; padding: 12px 10px; border-bottom: 1px solid #eee7eb; }
        td { padding: 13px 10px; border-bottom: 1px solid #f2edf0; font-size: 13px; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 10px; font-weight: 700; }
        .badge-ok { background: #e8f5ec; color: #28633c; }
        .badge-off { background: #fde9ec; color: #a3364b; }
        @media(max-width: 700px) { .main { margin-left: 70px; padding: 22px 15px; } }
    </style>
    @include('admin.partials.sidebar-styles')
</head>
<body>
    @include('admin.partials.sidebar')

    <main class="main">
        <div class="topbar">
            <div>
                <h2>⌂ Semua Properti Terdaftar</h2>
                <p>Pantau seluruh cabang kos milik para Owner di platform INNORA.</p>
            </div>
            <div class="profile">★ {{ auth()->user()->name }}</div>
        </div>

        <div class="card">
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Kos</th>
                            <th>Owner</th>
                            <th>Alamat</th>
                            <th>Kamar Terisi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($properties as $property)
                            <tr>
                                <td><strong>{{ $property->name }}</strong></td>
                                <td>{{ $property->owner->name ?? '-' }}</td>
                                <td>{{ $property->address }}</td>
                                <td>{{ $property->occupied_count }} / {{ $property->rooms_count }}</td>
                                <td>
                                    <span class="badge {{ $property->is_active ? 'badge-ok' : 'badge-off' }}">
                                        {{ $property->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" style="text-align:center; padding:24px; color:#8c7c86;">Belum ada properti terdaftar.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>

