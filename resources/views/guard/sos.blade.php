<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sinyal SOS | INNORA</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: #f6f2f4; color: #30242c; min-height: 100vh; }
        .main { margin-left: 250px; padding: 35px 40px; min-height: 100vh; }
        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px; gap: 15px; }
        .topbar h2 { font-size: 23px; }
        .topbar p { color: #8c7c86; font-size: 12px; margin-top: 6px; }
        .profile { height: 40px; background: #ffffff; border: 1px solid #eee5ea; padding: 0 16px; border-radius: 12px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; }
        .alert-success { background: #e8f5ec; color: #28633c; border: 1px solid #cce7d4; padding: 14px 18px; border-radius: 12px; font-size: 13px; font-weight: 600; margin-bottom: 22px; }
        .card { background: #ffffff; border: 1px solid #eee5ea; border-radius: 16px; padding: 24px; }
        .list-item { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 16px 0; border-bottom: 1px solid #f2eaee; }
        .list-item:last-child { border-bottom: none; padding-bottom: 0; }
        .badge { display: inline-block; padding: 5px 10px; border-radius: 999px; font-size: 10px; font-weight: 700; white-space: nowrap; }
        .badge-danger { background: #fde9ec; color: #a3364b; }
        .badge-ok { background: #e8f5ec; color: #28633c; }
        .btn-resolve { background: #28633c; color: #ffffff; border: none; padding: 9px 14px; border-radius: 8px; font-size: 11px; font-weight: 700; cursor: pointer; white-space: nowrap; }
        .btn-resolve:hover { background: #1f4f2f; }
        .empty { color: #8c7c86; font-size: 13px; padding: 20px 0; text-align: center; }
        @media(max-width: 700px) { .main { margin-left: 70px; padding: 22px 15px; } }
    </style>
    @include('guard.partials.sidebar-styles')
</head>
<body>
    @include('guard.partials.sidebar')

    <main class="main">
        <div class="topbar">
            <div>
                <h2>🚨 Sinyal SOS Darurat</h2>
                <p>Daftar sinyal darurat aktif dan riwayat penanganan.</p>
            </div>
            <div class="profile">♧ {{ $guard->name }}</div>
        </div>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            @forelse($alerts as $alert)
                <div class="list-item">
                    <div>
                        <strong style="font-size:14px; color:{{ $alert->status === 'active' ? '#a3364b' : '#30242c' }};">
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

                    @if($alert->status === 'active')
                        <form action="{{ route('guard.sos.resolve', $alert->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-resolve">✓ Tandai Ditangani</button>
                        </form>
                    @else
                        <span class="badge badge-ok">Sudah Ditangani</span>
                    @endif
                </div>
            @empty
                <div class="empty">Belum ada sinyal SOS darurat yang masuk.</div>
            @endforelse
        </div>
    </main>
</body>
</html>

