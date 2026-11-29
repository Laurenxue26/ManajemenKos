<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paket Langganan | Super Admin INNORA</title>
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
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 22px; }
        .card { background: #ffffff; border: 1px solid #eee5ea; border-radius: 16px; padding: 24px; margin-bottom: 20px; }
        .card h3 { font-size: 16px; margin-bottom: 16px; }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-size: 11px; font-weight: 700; margin-bottom: 6px; }
        input, select { width: 100%; padding: 11px 12px; border: 1px solid #e8dfe4; border-radius: 9px; font-size: 12px; background: #ffffff; }
        .btn { background: #704456; color: #ffffff; border: none; padding: 11px 16px; border-radius: 9px; font-size: 12px; font-weight: 700; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 10px; text-transform: uppercase; color: #9b8991; padding: 12px 10px; border-bottom: 1px solid #eee7eb; }
        td { padding: 13px 10px; border-bottom: 1px solid #f2edf0; font-size: 12px; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 10px; font-weight: 700; }
        .badge-ok { background: #e8f5ec; color: #28633c; }
        .badge-off { background: #f3e8ed; color: #704456; }
        @media(max-width: 950px) { .grid-2 { grid-template-columns: 1fr; } }
        @media(max-width: 700px) { .main { margin-left: 70px; padding: 22px 15px; } }
    </style>
    @include('admin.partials.sidebar-styles')
</head>
<body>
    @include('admin.partials.sidebar')

    <main class="main">
        <div class="topbar">
            <div>
                <h2>💳 Paket Langganan & Pembayaran</h2>
                <p>Atur paket langganan INNORA dan aktifkan langganan untuk setiap Owner.</p>
            </div>
            <div class="profile">★ {{ auth()->user()->name }}</div>
        </div>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="grid-2">
            <div class="card">
                <h3>Aktifkan Langganan Owner</h3>
                <form action="{{ route('admin.subscriptions.assign') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Pilih Owner *</label>
                        <select name="owner_id" required>
                            @foreach($owners as $owner)
                                <option value="{{ $owner->id }}">{{ $owner->name }} ({{ $owner->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Pilih Paket *</label>
                        <select name="plan_id" required>
                            @foreach($plans as $plan)
                                <option value="{{ $plan->id }}">
                                    {{ $plan->name }} - Rp {{ number_format((float)$plan->price, 0, ',', '.') }} / {{ $plan->duration_days }} hari
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn" style="width:100%;">Aktifkan Langganan</button>
                </form>
            </div>

            <div class="card">
                <h3>+ Tambah Paket Baru</h3>
                <form action="{{ route('admin.subscriptions.plan.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Nama Paket *</label>
                        <input type="text" name="name" placeholder="Contoh: Bisnis" required>
                    </div>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                        <div class="form-group">
                            <label>Harga (Rp) *</label>
                            <input type="number" name="price" min="0" required>
                        </div>
                        <div class="form-group">
                            <label>Durasi (Hari) *</label>
                            <input type="number" name="duration_days" min="1" value="30" required>
                        </div>
                    </div>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                        <div class="form-group">
                            <label>Maks. Properti *</label>
                            <input type="number" name="max_properties" min="1" value="3" required>
                        </div>
                        <div class="form-group">
                            <label>Maks. Kamar *</label>
                            <input type="number" name="max_rooms" min="1" value="50" required>
                        </div>
                    </div>
                    <button type="submit" class="btn" style="width:100%;">Simpan Paket</button>
                </form>
            </div>
        </div>

        <div class="card">
            <h3>Riwayat Langganan Owner</h3>
            <table>
                <thead>
                    <tr>
                        <th>Owner</th>
                        <th>Paket</th>
                        <th>Periode</th>
                        <th>Nominal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subscriptions as $sub)
                        <tr>
                            <td><strong>{{ $sub->owner->name ?? '-' }}</strong></td>
                            <td>{{ $sub->plan->name ?? '-' }}</td>
                            <td>{{ $sub->starts_at->format('d M Y') }} - {{ $sub->ends_at->format('d M Y') }}</td>
                            <td>Rp {{ number_format((float)$sub->amount_paid, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge {{ $sub->status === 'active' ? 'badge-ok' : 'badge-off' }}">
                                    {{ strtoupper($sub->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="text-align:center; padding:20px; color:#8c7c86;">Belum ada transaksi langganan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>

