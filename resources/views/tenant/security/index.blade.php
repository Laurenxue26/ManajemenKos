<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Security / SOS | INNORA</title>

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

        .top-actions {
            display: flex;
            align-items: center;
            gap: 12px;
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

        .grid {
            display: grid;
            grid-template-columns: 1.4fr 1fr;
            gap: 20px;
            margin-bottom: 25px;
        }

        .card {
            background: #ffffff;
            border: 1px solid #eee5ea;
            border-radius: 16px;
            padding: 25px;
        }

        .sos-card {
            border-top: 4px solid #c03950;
        }

        .card h3 {
            font-size: 17px;
            margin-bottom: 6px;
        }

        .card-sub {
            color: #8c7c86;
            font-size: 12px;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        select, textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #e8dfe4;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13px;
            color: #30242c;
            background: #ffffff;
            outline: none;
        }

        select:focus, textarea:focus {
            border-color: #c03950;
        }

        textarea {
            min-height: 85px;
            resize: vertical;
        }

        .sos-btn {
            width: 100%;
            background: #c03950;
            color: #ffffff;
            border: none;
            padding: 15px 20px;
            border-radius: 11px;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
        }

        .sos-btn:hover {
            background: #a32b40;
        }

        .contact-item {
            padding: 14px;
            border: 1px solid #f1eaee;
            border-radius: 12px;
            margin-bottom: 12px;
            background: #faf7f9;
        }

        .contact-role {
            font-size: 10px;
            font-weight: 800;
            color: #704456;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .contact-name {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .contact-phone {
            font-size: 12px;
            color: #6b5b64;
        }

        .history-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 14px 0;
            border-bottom: 1px solid #f2eaee;
        }

        .history-item:last-child {
            border-bottom: none;
        }

        .badge {
            padding: 5px 11px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge-active {
            background: #fde9ec;
            color: #a3364b;
        }

        .badge-resolved {
            background: #e8f5ec;
            color: #28633c;
        }

        .empty {
            color: #8c7c86;
            font-size: 12px;
            padding: 12px 0;
        }

        @media(max-width: 900px) {
            .grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 700px) {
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
                <h2>Security, SOS & Contact Center</h2>
                <p>Kirim sinyal darurat 1x klik atau hubungi Pemilik, Penjaga Kos, dan layanan darurat.</p>
            </div>

            <div class="top-actions">
                @include('tenant.partials.notification-bell')

                <div class="profile">
                    ♙ {{ $tenant->name }}
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid">
            <div class="card sos-card">
                <h3>🚨 Tombol Darurat SOS (1x Klik)</h3>
                <p class="card-sub">
                    Tekan tombol merah di bawah untuk langsung mengirim sinyal darurat tanpa perlu mengisi form.
                    Info kamar Anda
                    @if($occupancy && $occupancy->room)
                        (<strong>{{ $occupancy->room->property->name ?? 'Kos' }} - Kamar {{ $occupancy->room->room_number }}</strong>)
                    @endif
                    otomatis ikut terkirim.
                </p>

                <form action="{{ route('tenant.security.store') }}" method="POST" style="margin-bottom:20px;">
                    @csrf
                    <input type="hidden" name="category" value="darurat">
                    <button type="submit" class="sos-btn" style="padding:18px 20px; font-size:15px;">
                        🚨 DARURAT! KIRIM SOS SEKARANG
                    </button>
                </form>

                <details style="border-top:1px solid #f1eaee; padding-top:14px;">
                    <summary style="cursor:pointer; font-size:12px; font-weight:700; color:#704456;">
                        + Tambah keterangan detail (opsional)
                    </summary>

                    <form action="{{ route('tenant.security.store') }}" method="POST" style="margin-top:14px;">
                        @csrf

                        <div class="form-group">
                            <label>Jenis Keadaan Darurat</label>
                            <select name="category">
                                <option value="keamanan">Gangguan Keamanan / Orang Mencurigakan</option>
                                <option value="kebakaran">Kebakaran / Asap / Bau Gas</option>
                                <option value="listrik">Korsleting Listrik / Bahaya Air</option>
                                <option value="medis">Darurat Medis / Butuh Pertolongan</option>
                                <option value="lainnya">Keadaan Darurat Lainnya</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Catatan Singkat</label>
                            <textarea name="message" placeholder="Contoh: Ada asap di lantai 2 dekat kamar mandi..."></textarea>
                        </div>

                        <button type="submit" class="sos-btn" style="background:#35232d;">
                            Kirim SOS dengan Detail
                        </button>
                    </form>
                </details>
            </div>

            <div class="card">
                <h3>📞 Contact Center & Kontak Darurat</h3>
                <p class="card-sub">Hubungi langsung Pemilik Kos, Penjaga Kos, atau layanan darurat nasional.</p>

                @if($ownerContact)
                    <div class="contact-item">
                        <div class="contact-role">Pemilik Kos</div>
                        <div class="contact-name">{{ $ownerContact->name }}</div>
                        <div class="contact-phone">
                            @if($ownerContact->phone)
                                <a href="tel:{{ $ownerContact->phone }}" style="color:#704456; font-weight:700; text-decoration:none;">
                                    📞 {{ $ownerContact->phone }}
                                </a>
                            @else
                                <a href="mailto:{{ $ownerContact->email }}" style="color:#704456; font-weight:700; text-decoration:none;">
                                    ✉ {{ $ownerContact->email }}
                                </a>
                            @endif
                        </div>
                    </div>
                @endif

                @forelse($guardContacts as $guard)
                    <div class="contact-item">
                        <div class="contact-role">Penjaga Kos</div>
                        <div class="contact-name">{{ $guard->name }}</div>
                        <div class="contact-phone">
                            @if($guard->phone)
                                <a href="tel:{{ $guard->phone }}" style="color:#704456; font-weight:700; text-decoration:none;">
                                    📞 {{ $guard->phone }}
                                </a>
                            @else
                                <a href="mailto:{{ $guard->email }}" style="color:#704456; font-weight:700; text-decoration:none;">
                                    ✉ {{ $guard->email }}
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="contact-item">
                        <div class="contact-role">Penjaga Kos</div>
                        <div class="contact-phone">Belum ada penjaga kos terdaftar.</div>
                    </div>
                @endforelse

                <div class="contact-item">
                    <div class="contact-role">Layanan Darurat Nasional (Klik untuk Telepon)</div>
                    <div style="display:flex; flex-wrap:wrap; gap:8px; margin-top:8px;">
                        <a href="tel:110" style="background:#ffffff; border:1px solid #e3d6dd; color:#30242c; padding:7px 12px; border-radius:8px; font-size:12px; font-weight:700; text-decoration:none;">
                            📞 Polisi: 110
                        </a>
                        <a href="tel:118" style="background:#ffffff; border:1px solid #e3d6dd; color:#30242c; padding:7px 12px; border-radius:8px; font-size:12px; font-weight:700; text-decoration:none;">
                            📞 Ambulans: 118
                        </a>
                        <a href="tel:119" style="background:#ffffff; border:1px solid #e3d6dd; color:#30242c; padding:7px 12px; border-radius:8px; font-size:12px; font-weight:700; text-decoration:none;">
                            📞 Ambulans: 119
                        </a>
                        <a href="tel:113" style="background:#ffffff; border:1px solid #e3d6dd; color:#30242c; padding:7px 12px; border-radius:8px; font-size:12px; font-weight:700; text-decoration:none;">
                            📞 Damkar: 113
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <h3>Riwayat Sinyal SOS Saya</h3>
            <p class="card-sub">Daftar peringatan darurat yang pernah Anda kirim.</p>

            @php
                $categoryLabels = [
                    'darurat' => 'Darurat Cepat (1x Klik)',
                    'keamanan' => 'Gangguan Keamanan',
                    'kebakaran' => 'Kebakaran / Asap / Gas',
                    'listrik' => 'Korsleting / Bahaya Air',
                    'medis' => 'Darurat Medis',
                    'lainnya' => 'Darurat Lainnya',
                ];
            @endphp

            @forelse($alerts as $alert)
                <div class="history-item">
                    <div>
                        <strong style="font-size:13px;">
                            {{ $categoryLabels[$alert->category] ?? ucfirst($alert->category) }}
                        </strong>
                        @if($alert->message)
                            <p style="font-size:12px; color:#6b5b64; margin-top:4px;">{{ $alert->message }}</p>
                        @endif
                        <small style="font-size:11px; color:#9b8993;">
                            {{ $alert->created_at->format('d M Y, H:i') }}
                            @if($alert->room)
                                &middot; Kamar {{ $alert->room->room_number }}
                            @endif
                        </small>
                    </div>
                    <span class="badge {{ $alert->status === 'active' ? 'badge-active' : 'badge-resolved' }}">
                        {{ $alert->status === 'active' ? 'Aktif / Terkirim' : 'Sudah Ditangani' }}
                    </span>
                </div>
            @empty
                <div class="empty">Belum ada riwayat sinyal SOS.</div>
            @endforelse
        </div>
    </main>

</body>
</html>

