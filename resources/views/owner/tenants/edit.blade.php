
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Penghuni | INNORA</title>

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
        }

        .container {
            max-width: 750px;
        }

        .back {
            display: inline-block;
            color: #80576b;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 25px;
        }

        h1 {
            font-size: 25px;
            font-weight: 800;
        }

        .subtitle {
            color: #998b93;
            font-size: 12px;
            margin-top: 7px;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            border: 1px solid #eee5e9;
            border-radius: 16px;
            padding: 30px;
        }

        .section-title {
            font-size: 14px;
            font-weight: 800;
            color: #704457;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #e8dfe4;
            border-radius: 10px;
            outline: none;
            font-size: 12px;
            color: #30242c;
        }

        input:focus {
            border-color: #a36d84;
            box-shadow: 0 0 0 3px #f5eaf0;
        }

        input:disabled {
            background: #f8f5f7;
            color: #998b93;
            cursor: not-allowed;
        }

        .hint {
            color: #a18f99;
            font-size: 10px;
            margin-top: 7px;
        }

        .alert {
            background: #fde9e9;
            color: #b84b4b;
            padding: 13px 16px;
            border-radius: 9px;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .info {
            background: #f8f2f5;
            border-radius: 11px;
            padding: 17px;
            margin-bottom: 25px;
        }

        .info p {
            font-size: 11px;
            margin-bottom: 8px;
        }

        .info p:last-child {
            margin-bottom: 0;
        }

        .info strong {
            color: #704457;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding-top: 22px;
            border-top: 1px solid #f1eaee;
        }

        .btn {
            padding: 13px 20px;
            border: none;
            border-radius: 9px;
            text-decoration: none;
            cursor: pointer;
            font-size: 12px;
            font-weight: 700;
        }

        .btn-primary {
            background: #704457;
            color: white;
        }

        .btn-secondary {
            background: #f3edf0;
            color: #806a77;
        }
    </style>
    @include('owner.partials.sidebar-styles')
</head>

<body>
@include('owner.partials.sidebar')

<main class="main">
<div class="container">

    <a href="{{ route('owner.tenants.index') }}" class="back">
        ← Kembali ke Manajemen Penghuni
    </a>

    <h1>Edit Penghuni</h1>

    <p class="subtitle">
        Perbarui informasi akun penghuni INNORA.
    </p>

    <div class="card">

        @if($errors->any())
            <div class="alert">
                <strong>Periksa kembali data berikut:</strong>
                <ul style="padding-left:18px; margin-top:8px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="section-title">Informasi Hunian</div>

        <div class="info">
            <p>
                Properti:
                <strong>{{ $occupancy->room->property->name }}</strong>
            </p>

            <p>
                Nomor Kamar:
                <strong>{{ $occupancy->room->room_number }}</strong>
            </p>

            <p>
                Tanggal Masuk:
                <strong>
                    {{ $occupancy->check_in
                        ? $occupancy->check_in->format('d/m/Y')
                        : '-' }}
                </strong>
            </p>

            <p>
                Status:
                <strong>
                    {{ $occupancy->status === 'active' ? 'Aktif' : 'Berakhir' }}
                </strong>
            </p>
        </div>

        <div class="section-title">Informasi Akun Penghuni</div>

        <form action="{{ route('owner.tenants.update', $occupancy->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Lengkap *</label>

                <input type="text"
                       name="name"
                       value="{{ old('name', $occupancy->tenant->name) }}"
                       required>
            </div>

            <div class="form-group">
                <label>Email *</label>

                <input type="email"
                       name="email"
                       value="{{ old('email', $occupancy->tenant->email) }}"
                       required>
            </div>

            <div class="form-group">
                <label>Nomor Telepon</label>

                <input type="text"
                       name="phone"
                       value="{{ old('phone', $occupancy->tenant->phone) }}"
                       placeholder="08xxxxxxxxxx">
            </div>

            <div class="form-group">
                <label>Password</label>

                <input type="password"
                       value="********"
                       disabled>

                <p class="hint">
                    Password tidak diubah melalui halaman ini.
                </p>
            </div>

            <div class="actions">

                <a href="{{ route('owner.tenants.index') }}"
                   class="btn btn-secondary">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>
</main>

</body>
</html>
