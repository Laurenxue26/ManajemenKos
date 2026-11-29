<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Kos | INNORA</title>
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
        .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; margin-bottom: 24px; }
        .stat-card { background: #ffffff; border: 1px solid #eee5ea; border-radius: 14px; padding: 20px 22px; }
        .stat-card small { color: #8c7c86; font-size: 10px; font-weight: 800; letter-spacing: 1px; text-transform: uppercase; }
        .stat-card h2 { font-size: 25px; margin-top: 8px; }
        .grid { display: grid; grid-template-columns: 1fr 1.6fr; gap: 20px; align-items: start; }
        .card { background: #ffffff; border: 1px solid #eee5ea; border-radius: 16px; padding: 24px; }
        .card h3 { font-size: 16px; margin-bottom: 16px; }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-size: 11px; font-weight: 700; margin-bottom: 6px; }
        input, select, textarea { width: 100%; padding: 11px 12px; border: 1px solid #e8dfe4; border-radius: 9px; font-family: inherit; font-size: 12px; color: #30242c; background: #ffffff; outline: none; }
        .btn { background: #704456; color: #ffffff; border: none; padding: 11px 16px; border-radius: 9px; font-size: 12px; font-weight: 700; cursor: pointer; }
        .btn:hover { background: #563346; }
        .btn-del { background: #fde9ec; color: #a3364b; padding: 7px 11px; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 10px; text-transform: uppercase; color: #9b8991; padding: 12px 10px; border-bottom: 1px solid #eee7eb; }
        td { padding: 13px 10px; border-bottom: 1px solid #f2edf0; font-size: 12px; vertical-align: middle; }
        .qty-form { display: inline-flex; gap: 6px; align-items: center; }
        .qty-input { width: 64px; padding: 6px 8px; text-align: center; }
        .empty { text-align: center; color: #8c7c86; padding: 28px 0; font-size: 12px; }
        @media(max-width: 1000px) { .grid { grid-template-columns: 1fr; } .stats { grid-template-columns: 1fr; } }
        @media(max-width: 700px) { .main { margin-left: 70px; padding: 22px 15px; } }
    </style>
    @include('owner.partials.sidebar-styles')
</head>
<body>
    @include('owner.partials.sidebar')

    <main class="main">
        <div class="topbar">
            <div>
                <h2>📦 Inventory & Pembelian</h2>
                <p>Kelola stok perlengkapan, perabot, dan catatan pembelian barang kos.</p>
            </div>
            <div class="profile">♙ {{ auth()->user()->name }}</div>
        </div>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <section class="stats">
            <div class="stat-card">
                <small>Jenis Barang</small>
                <h2>{{ $totalTypes }}</h2>
            </div>
            <div class="stat-card">
                <small>Total Stok Unit</small>
                <h2>{{ $totalStock }}</h2>
            </div>
            <div class="stat-card">
                <small>Total Nilai Aset / Belanja</small>
                <h2>Rp {{ number_format($totalValue, 0, ',', '.') }}</h2>
            </div>
        </section>

        <div class="grid">
            <div class="card">
                <h3>+ Tambah Barang / Pembelian</h3>
                <form action="{{ route('owner.inventory.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Nama Barang *</label>
                        <input type="text" name="name" placeholder="Contoh: Kasur Busa / Lampu LED" required>
                    </div>
                    <div class="form-group">
                        <label>Properti (Opsional)</label>
                        <select name="property_id">
                            <option value="">Semua / Umum</option>
                            @foreach($properties as $prop)
                                <option value="{{ $prop->id }}">{{ $prop->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="category" required>
                            <option value="perlengkapan">Perlengkapan</option>
                            <option value="furniture">Furniture</option>
                            <option value="elektronik">Elektronik</option>
                            <option value="kebersihan">Kebersihan</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                        <div class="form-group">
                            <label>Jumlah *</label>
                            <input type="number" name="quantity" min="0" value="1" required>
                        </div>
                        <div class="form-group">
                            <label>Satuan *</label>
                            <input type="text" name="unit" value="pcs" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Harga Satuan (Rp) *</label>
                        <input type="number" name="purchase_price" min="0" value="0" required>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Beli</label>
                        <input type="date" name="purchased_at">
                    </div>
                    <button type="submit" class="btn" style="width:100%;">Simpan ke Inventory</button>
                </form>
            </div>

            <div class="card">
                <h3>Daftar Stok Barang</h3>
                <div style="overflow-x:auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Barang</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($items as $item)
                                <tr>
                                    <td>
                                        <strong>{{ $item->name }}</strong>
                                        <div style="font-size:10px; color:#8c7c86;">
                                            {{ $item->property->name ?? 'Umum' }}
                                        </div>
                                    </td>
                                    <td>{{ ucfirst($item->category) }}</td>
                                    <td>Rp {{ number_format((float) $item->purchase_price, 0, ',', '.') }}</td>
                                    <td>
                                        <form action="{{ route('owner.inventory.update', $item->id) }}" method="POST" class="qty-form">
                                            @csrf
                                            @method('PATCH')
                                            <input type="number" name="quantity" min="0" value="{{ $item->quantity }}" class="qty-input">
                                            <span style="font-size:11px; color:#8c7c86;">{{ $item->unit }}</span>
                                            <button type="submit" class="btn" style="padding:6px 10px; font-size:10px;">Simpan</button>
                                        </form>
                                    </td>
                                    <td>
                                        <form action="{{ route('owner.inventory.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus barang ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-del">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="empty">Belum ada data inventaris barang.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</body>
</html>

