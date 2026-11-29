<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Kerusakan | INNORA</title>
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
        .list-item { display: flex; justify-content: space-between; align-items: center; gap: 14px; padding: 16px 0; border-bottom: 1px solid #f2eaee; flex-wrap: wrap; }
        .list-item:last-child { border-bottom: none; padding-bottom: 0; }
        .actions { display: flex; align-items: center; gap: 8px; }
        .badge { display: inline-block; padding: 5px 10px; border-radius: 999px; font-size: 10px; font-weight: 700; white-space: nowrap; }
        .badge-warn { background: #fff2d9; color: #a87622; }
        .badge-ok { background: #e8f5ec; color: #28633c; }
        .btn-action { border: none; padding: 8px 12px; border-radius: 8px; font-size: 11px; font-weight: 700; cursor: pointer; white-space: nowrap; }
        .btn-process { background: #704456; color: #ffffff; }
        .btn-done { background: #28633c; color: #ffffff; }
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
                <h2>🔧 Laporan Kerusakan</h2>
                <p>Tangani dan perbarui status laporan kerusakan dari penyewa kos.</p>
            </div>
            <div class="profile">♧ {{ $guard->name }}</div>
        </div>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            @forelse($reports as $report)
                <div class="list-item">
                    <div>
                        <strong style="font-size:14px;">{{ $report->title }}</strong>
                        <p style="font-size:12px; color:#6b5b64; margin-top:4px;">
                            {{ $report->property->name ?? 'Properti' }}
                            @if($report->room)
                                &middot; Kamar {{ $report->room->room_number }}
                            @endif
                            &middot; Urgensi: <strong>{{ ucfirst($report->urgency) }}</strong>
                        </p>
                        @if($report->description)
                            <p style="font-size:12px; color:#8c7c86; margin-top:4px;">{{ $report->description }}</p>
                        @endif
                        <small style="font-size:11px; color:#9b8993;">
                            Pelapor: {{ $report->reporter->name ?? '-' }} &middot; {{ $report->created_at->format('d M Y, H:i') }}
                        </small>
                    </div>

                    <div class="actions">
                        <span class="badge {{ $report->status === 'completed' ? 'badge-ok' : 'badge-warn' }}">
                            {{ ucfirst(str_replace('_', ' ', $report->status)) }}
                        </span>

                        @if($report->status !== 'completed' && $report->status !== 'in_progress')
                            <form action="{{ route('guard.reports.updateStatus', $report->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="in_progress">
                                <button type="submit" class="btn-action btn-process">Proses Perbaikan</button>
                            </form>
                        @endif

                        @if($report->status !== 'completed')
                            <form action="{{ route('guard.reports.updateStatus', $report->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="completed">
                                <button type="submit" class="btn-action btn-done">✓ Selesai</button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="empty">Belum ada laporan kerusakan yang masuk.</div>
            @endforelse
        </div>
    </main>
</body>
</html>

