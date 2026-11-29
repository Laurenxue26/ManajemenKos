<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Device Owner | Super Admin INNORA</title>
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
        .alert-error { background: #fde9ec; color: #a3364b; padding: 14px 18px; border-radius: 12px; font-size: 12px; margin-bottom: 22px; }
        .grid { display: grid; grid-template-columns: 1fr 1.7fr; gap: 20px; align-items: start; }
        .card { background: #ffffff; border: 1px solid #eee5ea; border-radius: 16px; padding: 24px; }
        .card h3 { font-size: 16px; margin-bottom: 16px; }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-size: 11px; font-weight: 700; margin-bottom: 6px; }
        input, select { width: 100%; padding: 11px 12px; border: 1px solid #e8dfe4; border-radius: 9px; font-size: 12px; background: #ffffff; }
        .btn { background: #704456; color: #ffffff; border: none; padding: 11px 16px; border-radius: 9px; font-size: 12px; font-weight: 700; cursor: pointer; }
        .btn-del { background: #fde9ec; color: #a3364b; padding: 6px 10px; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 10px; text-transform: uppercase; color: #9b8991; padding: 12px 10px; border-bottom: 1px solid #eee7eb; }
        td { padding: 13px 10px; border-bottom: 1px solid #f2edf0; font-size: 12px; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 10px; font-weight: 700; }
        .st-online { background: #e8f5ec; color: #28633c; }
        .st-offline { background: #fde9ec; color: #a3364b; }
        .st-maintenance { background: #fff2d9; color: #a87622; }
        @media(max-width: 1000px) { .grid { grid-template-columns: 1fr; } }
        @media(max-width: 700px) { .main { margin-left: 70px; padding: 22px 15px; } }
    </style>
    @include('admin.partials.sidebar-styles')
</head>
<body>
    @include('admin.partials.sidebar')

    <main class="main">
        <div class="topbar">
            <div>
                <h2>📡 Pengaturan Device Owner</h2>
                <p>Daftarkan dan pantau perangkat IoT, CCTV, Smart Lock, atau QR Scanner milik setiap Owner.</p>
            </div>
            <div class="profile">★ {{ auth()->user()->name }}</div>
        </div>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <div class="grid">
            <div class="card">
                <h3>+ Daftarkan Device Baru</h3>
                <form action="{{ route('admin.devices.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Owner *</label>
                        <select name="owner_id" required>
                            @foreach($owners as $owner)
                                <option value="{{ $owner->id }}">{{ $owner->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Properti (Opsional)</label>
                        <select name="property_id">
                            <option value="">Umum / Belum ditentukan</option>
                            @foreach($properties as $prop)
                                <option value="{{ $prop->id }}">{{ $prop->name }} ({{ $prop->owner->name ?? '-' }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Nama Device *</label>
                        <input type="text" name="device_name" placeholder="Contoh: Smart Lock Gerbang Utama" required>
                    </div>
                    <div class="form-group">
                        <label>Tipe Device *</label>
                        <select name="device_type" required>
                            <option value="cctv">CCTV</option>
                            <option value="smart_lock">Smart Lock</option>
                            <option value="qr_scanner">QR Scanner</option>
                            <option value="meter_iot">Meter IoT (Listrik/Air)</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Serial Number *</label>
                        <input type="text" name="serial_number" placeholder="Contoh: INN-DEV-001" required>
                    </div>
                    <button type="submit" class="btn" style="width:100%;">Simpan Device</button>
                </form>
            </div>

            <div class="card">
                <h3>Daftar Device Terpasang</h3>
                <div style="overflow-x:auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Device</th>
                                <th>Owner / Kos</th>
                                <th>Serial</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($devices as $device)
                                <tr>
                                    <td>
                                        <strong>{{ $device->device_name }}</strong>
                                        <div style="font-size:10px; color:#8c7c86;">{{ strtoupper(str_replace('_', ' ', $device->device_type)) }}</div>
                                    </td>
                                    <td>
                                        {{ $device->owner->name ?? '-' }}
                                        <div style="font-size:10px; color:#8c7c86;">{{ $device->property->name ?? 'Umum' }}</div>
                                    </td>
                                    <td>{{ $device->serial_number }}</td>
                                    <td>
                                        <span class="badge st-{{ $device->status }}">{{ strtoupper($device->status) }}</span>
                                    </td>
                                    <td style="display:flex; gap:6px;">
                                        <form action="{{ route('admin.devices.toggle', $device->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn" style="padding:6px 10px; font-size:10px;">Ganti Status</button>
                                        </form>
                                        <form action="{{ route('admin.devices.destroy', $device->id) }}" method="POST" onsubmit="return confirm('Hapus device ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-del">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" style="text-align:center; padding:20px; color:#8c7c86;">Belum ada device terdaftar.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</body>
</html>

