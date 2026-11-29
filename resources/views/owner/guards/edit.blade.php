
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Penjaga | INNORA</title>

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
            max-width: 800px;
        }

        .back {
            display: inline-block;
            color: #704457;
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

        .property-box {
            background: #faf7f9;
            border: 1px solid #eee5e9;
            border-radius: 12px;
            padding: 17px;
        }

        .property-option {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 10px;
            border-bottom: 1px solid #eee5e9;
            cursor: pointer;
        }

        .property-option:last-child {
            border-bottom: none;
        }

        .property-option input {
            width: 17px;
            height: 17px;
            accent-color: #704457;
            cursor: pointer;
        }

        .property-info {
            flex: 1;
        }

        .property-name {
            font-size: 12px;
            font-weight: 700;
        }

        .property-address {
            font-size: 10px;
            color: #a18f99;
            margin-top: 4px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding-top: 22px;
            border-top: 1px solid #f1eaee;
            margin-top: 25px;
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

        @media(max-width: 600px) {
            .card {
                padding: 22px;
            }
        }
    </style>
    @include('owner.partials.sidebar-styles')
</head>

<body>
@include('owner.partials.sidebar')

<main class="main">
<div class="container">

    <a href="{{ route('owner.guards.index') }}" class="back">
        ← Kembali ke Manajemen Penjaga
    </a>

    <h1>Edit Penjaga</h1>

    <p class="subtitle">
        Perbarui informasi akun dan penempatan tugas penjaga.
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

        <form action="{{ route('owner.guards.update', $guard->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="section-title">
                Informasi Akun Penjaga
            </div>

            <div class="form-group">
                <label>Nama Lengkap *</label>

                <input type="text"
                       name="name"
                       value="{{ old('name', $guard->name) }}"
                       required>
            </div>

            <div class="form-group">
                <label>Email *</label>

                <input type="email"
                       name="email"
                       value="{{ old('email', $guard->email) }}"
                       required>
            </div>

            <div class="form-group">
                <label>Nomor Telepon</label>

                <input type="text"
                       name="phone"
                       value="{{ old('phone', $guard->phone) }}"
                       placeholder="08xxxxxxxxxx">
            </div>

            <div class="section-title" style="margin-top:30px;">
                Penempatan Properti
            </div>

            <div class="form-group">

                <label>Pilih Properti Penugasan *</label>

                <p class="hint" style="margin-bottom:12px;">
                    Centang properti tempat penjaga ini bertugas.
                    Kamu dapat memilih lebih dari satu.
                </p>

                <div class="property-box">

                    @forelse($properties as $property)

                        <label class="property-option">

                            <input type="checkbox"
                                   name="property_ids[]"
                                   value="{{ $property->id }}"
                                   {{ in_array(
                                       $property->id,
                                       old('property_ids', $assignedPropertyIds)
                                   ) ? 'checked' : '' }}>

                            <div class="property-info">

                                <div class="property-name">
                                    {{ $property->name }}
                                </div>

                                <div class="property-address">
                                    {{ $property->address }}
                                </div>

                            </div>

                        </label>

                    @empty

                        <p class="hint">
                            Belum ada properti yang tersedia.
                        </p>

                    @endforelse

                </div>

            </div>

            <div class="actions">

                <a href="{{ route('owner.guards.index') }}"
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
