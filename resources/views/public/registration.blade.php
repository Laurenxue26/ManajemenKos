
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Penghuni | INNORA</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #1C171B;
            color: #F5EDF0;
            min-height: 100vh;
            padding: 40px 18px;
        }

        .container {
            width: 100%;
            max-width: 540px;
            margin: auto;
        }

        .brand {
            text-align: center;
            margin-bottom: 28px;
        }

        .brand h1 {
            font-size: 30px;
            letter-spacing: 3px;
            color: #D59BAD;
            font-weight: 800;
        }

        .brand p {
            color: #B9AAB1;
            font-size: 12px;
            margin-top: 7px;
        }

        .card {
            background: #2A2027;
            border: 1px solid #493640;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 15px 45px rgba(0,0,0,.2);
        }

        .card h2 {
            font-size: 22px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #B9AAB1;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 24px;
        }

        .room-info {
            background: #35232D;
            border: 1px solid #624354;
            border-radius: 13px;
            padding: 17px;
            margin-bottom: 25px;
        }

        .room-info small {
            color: #C79BAC;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .room-info h3 {
            font-size: 17px;
            margin: 7px 0;
        }

        .room-info p {
            color: #C8B7BF;
            font-size: 12px;
            line-height: 1.7;
        }

        .form-group {
            margin-bottom: 17px;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            background: #1C171B;
            border: 1px solid #51404A;
            border-radius: 10px;
            color: #F5EDF0;
            font-family: inherit;
            font-size: 13px;
            outline: none;
        }

        input:focus {
            border-color: #B77C8E;
        }

        input::placeholder {
            color: #81717A;
        }

        .hint {
            color: #9E8C95;
            font-size: 10px;
            margin-top: 6px;
        }

        .error {
            color: #F19A9A;
            font-size: 11px;
            margin-top: 6px;
        }

        .alert {
            padding: 13px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 12px;
            line-height: 1.6;
        }

        .alert-success {
            background: #203A30;
            border: 1px solid #47765F;
            color: #A9E1BF;
        }

        .alert-error {
            background: #47272D;
            border: 1px solid #8A4855;
            color: #FFC0C8;
        }

        .btn {
            width: 100%;
            border: none;
            border-radius: 10px;
            padding: 14px;
            margin-top: 8px;
            background: #B77C8E;
            color: #1C171B;
            font-family: inherit;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
        }

        .btn:hover {
            background: #D49BAB;
            transform: translateY(-1px);
        }

        .notice {
            text-align: center;
            color: #A998A1;
            font-size: 11px;
            line-height: 1.8;
            margin-top: 22px;
        }

        .footer {
            text-align: center;
            color: #796B73;
            font-size: 10px;
            margin-top: 25px;
        }

        @media(max-width: 480px) {
            body {
                padding: 25px 13px;
            }

            .card {
                padding: 23px 19px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="brand">
        <h1>INNORA</h1>
        <p>Manage Smarter. Live Better.</p>
    </div>

    <div class="card">

        <h2>Registrasi Penghuni</h2>

        <p class="subtitle">
            Lengkapi formulir berikut untuk mengajukan pendaftaran sebagai penghuni kost.
        </p>

        <div class="room-info">
            <small>Informasi Kamar</small>

            <h3>{{ $property->name }}</h3>

            <p>
                Nomor Kamar: <strong>{{ $room->room_number }}</strong><br>
                Lantai: {{ $room->floor ?: 'Tidak ditentukan' }}<br>
                Harga Sewa: Rp {{ number_format($room->rent_price, 0, ',', '.') }}
            </p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                Terdapat kesalahan pada formulir. Silakan periksa kembali data kamu.
            </div>
        @endif

        @if(!session('success'))

            <form action="{{ route('register.store', ['token' => $token]) }}" method="POST">

                @csrf

                <div class="form-group">
                    <label>Nama Lengkap *</label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        maxlength="255"
                        autocomplete="name"
                        required
                    >
                    @error('name')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Email *</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        maxlength="255"
                        autocomplete="email"
                        required
                    >
                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Nomor HP</label>
                    <input
                        type="tel"
                        name="phone"
                        value="{{ old('phone') }}"
                        placeholder="08xxxxxxxxxx"
                        maxlength="20"
                        autocomplete="tel"
                    >
                    @error('phone')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Tanggal Rencana Masuk</label>
                    <input
                        type="date"
                        name="requested_check_in"
                        value="{{ old('requested_check_in') }}"
                        min="{{ now()->toDateString() }}"
                    >
                    @error('requested_check_in')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Password *</label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >
                    @error('password')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Konfirmasi Password *</label>
                    <input
                        type="password"
                        name="password_confirmation"
                        placeholder="Masukkan ulang password"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <button type="submit" class="btn">
                    Kirim Permintaan Pendaftaran
                </button>

            </form>

        @endif

        <div class="notice">
            Pendaftaran akan diperiksa terlebih dahulu oleh Pemilik Kos.
            Akun penghuni hanya dibuat setelah permintaan disetujui.
        </div>

    </div>

    <div class="footer">
        © {{ date('Y') }} INNORA Smart Kost Management System
    </div>

</div>

</body>
</html>
