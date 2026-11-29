<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Short Link | Super Admin INNORA</title>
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
        .grid { display: grid; grid-template-columns: 1fr 1.6fr; gap: 20px; align-items: start; }
        .card { background: #ffffff; border: 1px solid #eee5ea; border-radius: 16px; padding: 24px; }
        .card h3 { font-size: 16px; margin-bottom: 16px; }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-size: 11px; font-weight: 700; margin-bottom: 6px; }
        input { width: 100%; padding: 11px 12px; border: 1px solid #e8dfe4; border-radius: 9px; font-size: 12px; }
        .btn { background: #704456; color: #ffffff; border: none; padding: 11px 16px; border-radius: 9px; font-size: 12px; font-weight: 700; cursor: pointer; }
        .btn-del { background: #fde9ec; color: #a3364b; padding: 6px 10px; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 10px; text-transform: uppercase; color: #9b8991; padding: 12px 10px; border-bottom: 1px solid #eee7eb; }
        td { padding: 13px 10px; border-bottom: 1px solid #f2edf0; font-size: 12px; }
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
                <h2>🔗 Manajemen Short Link</h2>
                <p>Buat tautan pendek pemasaran INNORA dan pantau jumlah kliknya.</p>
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
                <h3>+ Buat Short Link</h3>
                <form action="{{ route('admin.short-links.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Judul (Opsional)</label>
                        <input type="text" name="title" placeholder="Contoh: Promo Kos Semester Baru">
                    </div>
                    <div class="form-group">
                        <label>Slug Pendek *</label>
                        <input type="text" name="slug" placeholder="Contoh: promo-kos" required>
                    </div>
                    <div class="form-group">
                        <label>URL Tujuan *</label>
                        <input type="url" name="target_url" placeholder="https://..." required>
                    </div>
                    <button type="submit" class="btn" style="width:100%;">Simpan Short Link</button>
                </form>
            </div>

            <div class="card">
                <h3>Daftar Short Link</h3>
                <div style="overflow-x:auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Link Pendek</th>
                                <th>Tujuan</th>
                                <th>Klik</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($links as $link)
                                <tr>
                                    <td>
                                        <strong>/s/{{ $link->slug }}</strong>
                                        @if($link->title)
                                            <div style="font-size:10px; color:#8c7c86;">{{ $link->title }}</div>
                                        @endif
                                    </td>
                                    <td style="max-width:240px; word-break:break-all;">{{ $link->target_url }}</td>
                                    <td><strong>{{ $link->clicks }}</strong></td>
                                    <td>
                                        <form action="{{ route('admin.short-links.destroy', $link->id) }}" method="POST" onsubmit="return confirm('Hapus short link ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-del">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" style="text-align:center; padding:20px; color:#8c7c86;">Belum ada short link.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</body>
</html>

