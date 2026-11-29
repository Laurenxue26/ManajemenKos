<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem & Keamanan | Super Admin INNORA</title>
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
        .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; margin-bottom: 24px; }
        .stat-card { background: #ffffff; border: 1px solid #eee5ea; border-radius: 14px; padding: 20px 22px; }
        .stat-card small { color: #8c7c86; font-size: 10px; font-weight: 800; letter-spacing: 1px; text-transform: uppercase; }
        .stat-card h2 { font-size: 22px; margin: 8px 0 4px; }
        .stat-card p { color: #8c7c86; font-size: 11px; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1.4fr; gap: 20px; align-items: start; }
        .card { background: #ffffff; border: 1px solid #eee5ea; border-radius: 16px; padding: 24px; }
        .card h3 { font-size: 16px; margin-bottom: 16px; }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-size: 11px; font-weight: 700; margin-bottom: 6px; }
        input { width: 100%; padding: 11px 12px; border: 1px solid #e8dfe4; border-radius: 9px; font-size: 12px; }
        .btn { background: #704456; color: #ffffff; border: none; padding: 11px 16px; border-radius: 9px; font-size: 12px; font-weight: 700; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 10px; text-transform: uppercase; color: #9b8991; padding: 12px 10px; border-bottom: 1px solid #eee7eb; }
        td { padding: 12px 10px; border-bottom: 1px solid #f2edf0; font-size: 12px; }
        @media(max-width: 1050px) { .stats { grid-template-columns: repeat(2, 1fr); } .grid-2 { grid-template-columns: 1fr; } }
        @media(max-width: 700px) { .main { margin-left: 70px; padding: 22px 15px; } .stats { grid-template-columns: 1fr; } }
    </style>
    @include('admin.partials.sidebar-styles')
</head>
<body>
    @include('admin.partials.sidebar')

    <main class="main">
        <div class="topbar">
            <div>
                <h2>🛡 Sistem & Keamanan Platform</h2>
                <p>Pantau status sistem, aktivitas SOS lintas properti, dan keamanan akun Super Admin.</p>
            </div>
            <div class="profile">★ {{ auth()->user()->name }}</div>
        </div>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <section class="stats">
            <div class="stat-card">
                <small>Akun Aktif</small>
                <h2>{{ $activeUsers }}</h2>
                <p>{{ $inactiveUsers }} akun nonaktif</p>
            </div>
            <div class="stat-card">
                <small>SOS Aktif Platform</small>
                <h2 style="color:{{ $activeSosCount > 0 ? '#a3364b' : '#28633c' }};">{{ $activeSosCount }}</h2>
                <p>Sinyal darurat belum ditangani</p>
            </div>
            <div class="stat-card">
                <small>Versi PHP</small>
                <h2>{{ PHP_VERSION }}</h2>
                <p>Environment: {{ app()->environment() }}</p>
            </div>
            <div class="stat-card">
                <small>Versi Laravel</small>
                <h2>{{ app()->version() }}</h2>
                <p>Sistem berjalan normal</p>
            </div>
        </section>

        <div class="grid-2">
            <div class="card">
                <h3>Ubah Password Super Admin</h3>
                <form action="{{ route('admin.security.password') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label>Password Saat Ini *</label>
                        <input type="password" name="current_password" required>
                    </div>
                    <div class="form-group">
                        <label>Password Baru (min. 8 karakter) *</label>
                        <input type="password" name="password" minlength="8" required>
                    </div>
                    <div class="form-group">
                        <label>Konfirmasi Password Baru *</label>
                        <input type="password" name="password_confirmation" minlength="8" required>
                    </div>
                    <button type="submit" class="btn" style="width:100%;">Perbarui Password</button>
                </form>
            </div>

            <div class="card">
                <h3>Log Sinyal SOS Lintas Kos</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Penghuni</th>
                            <th>Properti</th>
                            <th>Kategori</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentSos as $sos)
                            <tr>
                                <td><strong>{{ $sos->tenant->name ?? '-' }}</strong></td>
                                <td>{{ $sos->property->name ?? 'Umum' }}</td>
                                <td>{{ ucfirst($sos->category) }}</td>
                                <td>{{ strtoupper($sos->status) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="text-align:center; padding:20px; color:#8c7c86;">Belum ada aktivitas SOS.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>

