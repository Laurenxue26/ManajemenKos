<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | INNORA</title>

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

        .alert-error {
            background: #fde9ec;
            color: #a3364b;
            border: 1px solid #f4c6ce;
            padding: 14px 18px;
            border-radius: 12px;
            font-size: 12px;
            margin-bottom: 22px;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .card {
            background: #ffffff;
            border: 1px solid #eee5ea;
            border-radius: 16px;
            padding: 25px;
        }

        .card h3 {
            font-size: 17px;
            margin-bottom: 6px;
        }

        .card-sub {
            color: #8c7c86;
            font-size: 12px;
            margin-bottom: 20px;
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

        input {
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

        input:focus {
            border-color: #704456;
        }

        .btn {
            background: #704456;
            color: #ffffff;
            border: none;
            padding: 13px 20px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .btn:hover {
            background: #563346;
        }

        @media(max-width: 900px) {
            .grid-2 {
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
                <h2>My Profile</h2>
                <p>Kelola informasi data diri dan keamanan password akun Anda.</p>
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

        @if($errors->any())
            <div class="alert-error">
                <strong>Periksa kembali data berikut:</strong>
                <ul style="padding-left:18px; margin-top:6px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid-2">
            <div class="card">
                <h3>Informasi Akun</h3>
                <p class="card-sub">Perbarui nama, email, dan nomor telepon Anda.</p>

                <form action="{{ route('tenant.profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $tenant->name) }}" required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="{{ old('email', $tenant->email) }}" required>
                    </div>

                    <div class="form-group">
                        <label>Nomor Telepon / WhatsApp</label>
                        <input type="text" name="phone" value="{{ old('phone', $tenant->phone) }}" placeholder="Contoh: 081234567890">
                    </div>

                    <button type="submit" class="btn">Simpan Profil</button>
                </form>
            </div>

            <div class="card">
                <h3>Ubah Password</h3>
                <p class="card-sub">Gunakan password minimal 8 karakter untuk keamanan akun.</p>

                <form action="{{ route('tenant.profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Password Saat Ini</label>
                        <input type="password" name="current_password" required>
                    </div>

                    <div class="form-group">
                        <label>Password Baru</label>
                        <input type="password" name="password" minlength="8" required>
                    </div>

                    <div class="form-group">
                        <label>Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" minlength="8" required>
                    </div>

                    <button type="submit" class="btn">Simpan Password</button>
                </form>
            </div>
        </div>
    </main>

</body>
</html>

