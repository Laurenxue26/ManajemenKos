<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Security / SOS | INNORA</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: #f6f2f4; color: #30242c; min-height: 100vh; }
        .main { margin-left: 250px; padding: 35px 40px; min-height: 100vh; transition: margin-left .25s ease, padding-left .25s ease; }
        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px; gap: 15px; }
        .topbar h2 { font-size: 23px; }
        .topbar p { color: #8c7c86; font-size: 12px; margin-top: 6px; }
        .profile { height: 40px; background: #ffffff; border: 1px solid #eee5ea; padding: 0 16px; border-radius: 12px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; }
        .alert-success { background: #e8f5ec; color: #28633c; border: 1px solid #cce7d4; padding: 14px 18px; border-radius: 12px; font-size: 13px; font-weight: 600; margin-bottom: 22px; }
        .banner { background: linear-gradient(110deg, #35232d, #805064); color: #ffffff; padding: 24px 28px; border-radius: 15px; margin-bottom: 22px; }
        .banner.danger { background: linear-gradient(110deg, #6d1f30, #a3364b); }
        .banner h3 { font-size: 18px; margin-bottom: 6px; }
        .banner p { font-size: 13px; color: #f2e4ea; }
        .card { background: #ffffff; border: 1px solid #eee5ea; border-radius: 16px; padding: 24px; }
        .list-item { display: flex; justify-content: space-between; align-items: center; gap: 14px; padding: 16px 0; border-bottom: 1px solid #f2eaee; flex-wrap: wrap; }
        .list-item:last-child { border-bottom: none; padding-bottom: 0; }
        .badge { display: inline-block; padding: 5px 11px; border-radius: 999px; font-size: 11px; font-weight: 700; }
        .badge-ok { background: #e8f5ec; color: #28633c; }
        .btn-resolve { background: #28633c; color: #ffffff; border: none; padding: 9px 14px; border-radius: 8px; font-size: 11px; font-weight: 700; cursor: pointer; }
        .empty { color: #8c7c86; font-size: 13px; padding: 24px 0; text-align: center; }
        @media(max-width: 700px) { .main { margin-left: 70px; padding: 22px 15px; } }
    </style>
    @include('owner.partials.sidebar-styles')
</head>
<body>
    @include('owner.partials.sidebar')

    <main class="main">
        <div class="topbar">
            <div>
                <h2>🛡 Smart Security / SOS</h2>
                <p>Pantau dan tangani sinyal darurat SOS dari penghuni properti kos Anda.</p>
            </div>
            <div class="profile">♙ {{ auth()->user()->name }}</div>
        </div>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <section class="banner {{ $activeCount > 0 ? 'danger' : '' }}">
            <h3>{{ $activeCount > 0 ? "⚠ Terdapat {$activeCount} Sinyal SOS Aktif!" : '✓ Kondisi Keamanan Kos Aman' }}</h3>
            <p>{{ $activeCount > 0 ? 'Segera koordinasikan dengan Penjaga Kos untuk menangani peringatan darurat di bawah ini.' : 'Tidak ada sinyal darurat SOS yang sedang aktif saat ini.' }}</p>
        </section>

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
                            {{ $alert->property->name ?? 'Properti' }} &middot; {{ $alert->created_at->format('d M Y, H:i') }}
                        </small>
                    </div>

                    @if($alert->status === 'active')
                        <form action="{{ route('owner.sos.resolve', $alert->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-resolve">✓ Tandai Ditangani</button>
                        </form>
                    @else
                        <span class="badge badge-ok">Sudah Ditangani</span>
                    @endif
                </div>
            @empty
                <div class="empty">Belum ada riwayat sinyal SOS.</div>
            @endforelse
        </div>
    </main>
</body>
</html>

