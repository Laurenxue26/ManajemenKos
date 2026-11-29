<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Properti Dijaga | INNORA</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: #f6f2f4; color: #30242c; min-height: 100vh; }
        .main { margin-left: 250px; padding: 35px 40px; min-height: 100vh; }
        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px; gap: 15px; }
        .topbar h2 { font-size: 23px; }
        .topbar p { color: #8c7c86; font-size: 12px; margin-top: 6px; }
        .profile { height: 40px; background: #ffffff; border: 1px solid #eee5ea; padding: 0 16px; border-radius: 12px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; }
        .card { background: #ffffff; border: 1px solid #eee5ea; border-radius: 16px; padding: 24px; margin-bottom: 20px; }
        .card h3 { font-size: 17px; margin-bottom: 4px; }
        .card-sub { color: #8c7c86; font-size: 12px; margin-bottom: 18px; }
        .room-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; }
        .room-box { border: 1px solid #f1eaee; border-radius: 12px; padding: 14px; background: #faf7f9; }
        .room-num { font-size: 15px; font-weight: 800; margin-bottom: 4px; }
        .room-status { display: inline-block; padding: 4px 8px; border-radius: 999px; font-size: 10px; font-weight: 700; margin-top: 6px; }
        .st-occupied { background: #e8f5ec; color: #28633c; }
        .st-vacant { background: #f3e8ed; color: #704456; }
        .st-maintenance { background: #fff2d9; color: #a87622; }
        .empty { color: #8c7c86; font-size: 13px; padding: 20px 0; text-align: center; }
        @media(max-width: 1000px) { .room-grid { grid-template-columns: repeat(2, 1fr); } }
        @media(max-width: 700px) { .main { margin-left: 70px; padding: 22px 15px; } .room-grid { grid-template-columns: 1fr; } }
    </style>
    @include('guard.partials.sidebar-styles')
</head>
<body>
    @include('guard.partials.sidebar')

    <main class="main">
        <div class="topbar">
            <div>
                <h2>⌂ Properti Dijaga</h2>
                <p>Daftar cabang kos dan status kamar yang menjadi tanggung jawab Anda.</p>
            </div>
            <div class="profile">♧ {{ $guard->name }}</div>
        </div>

        @forelse($properties as $property)
            <div class="card">
                <h3>{{ $property->name }}</h3>
                <p class="card-sub">{{ $property->address }}</p>

                @if($property->rooms->count() > 0)
                    <div class="room-grid">
                        @foreach($property->rooms as $room)
                            @php
                                $statusLabels = [
                                    'occupied' => 'Terisi',
                                    'vacant' => 'Kosong',
                                    'maintenance' => 'Perbaikan',
                                ];
                            @endphp
                            <div class="room-box">
                                <div class="room-num">Kamar {{ $room->room_number }}</div>
                                <div style="font-size:11px; color:#8c7c86;">Lantai {{ $room->floor ?? '-' }}</div>
                                <span class="room-status st-{{ $room->status }}">
                                    {{ $statusLabels[$room->status] ?? ucfirst($room->status) }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p style="font-size:12px; color:#8c7c86;">Belum ada kamar terdaftar di properti ini.</p>
                @endif
            </div>
        @empty
            <div class="card">
                <div class="empty">Belum ada properti yang ditugaskan kepada Anda. Hubungi Pemilik Kos untuk penugasan.</div>
            </div>
        @endforelse
    </main>
</body>
</html>

