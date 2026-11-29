
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kamar | INNORA</title>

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

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            background: #241b22;
            color: #f5edf0;
            padding: 30px 18px;
        }

        .logo {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: 3px;
            padding: 0 15px 40px;
        }

        .menu-title {
            color: #9f8995;
            font-size: 10px;
            letter-spacing: 2px;
            padding: 15px;
        }

        .menu a {
            display: block;
            text-decoration: none;
            color: #c8b8c1;
            padding: 14px 16px;
            border-radius: 9px;
            margin-bottom: 7px;
            font-size: 13px;
        }

        .menu a:hover,
        .menu a.active {
            background: #704456;
            color: white;
        }

        .main {
            margin-left: 250px;
            padding: 35px 40px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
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

        .profile {
            background: white;
            padding: 11px 17px;
            border-radius: 12px;
            font-size: 12px;
            border: 1px solid #eee5ea;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h3 {
            font-size: 20px;
            margin-bottom: 8px;
        }

        .page-heading p {
            font-size: 12px;
            color: #95848e;
        }

        .form-card {
            background: white;
            border: 1px solid #eee5ea;
            border-radius: 15px;
            padding: 30px;
            max-width: 850px;
        }

        .form-title {
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .form-description {
            color: #95848e;
            font-size: 11px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 9px;
            color: #493641;
        }

        .form-control {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #e9dfe5;
            border-radius: 9px;
            background: white;
            color: #35232d;
            font-size: 12px;
            outline: none;
        }

        .form-control:focus {
            border-color: #704456;
            box-shadow: 0 0 0 3px rgba(112,68,86,.08);
        }

        .form-hint {
            display: block;
            color: #95848e;
            font-size: 10px;
            margin-top: 7px;
        }

        .error-box {
            background: #fff0f1;
            border: 1px solid #f2cbd0;
            color: #a52e43;
            padding: 15px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 12px;
        }

        .error-box ul {
            padding-left: 18px;
            margin-top: 8px;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 13px 20px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: #704456;
            color: white;
        }

        .btn-primary:hover {
            background: #563344;
        }

        .btn-secondary {
            background: #f5eff2;
            color: #705766;
        }

        .btn-secondary:hover {
            background: #eee3e9;
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 18px;
            }

            .logo {
                padding: 0 10px 15px;
            }

            .menu-title {
                display: none;
            }

            .menu {
                display: flex;
                gap: 5px;
                overflow-x: auto;
            }

            .menu a {
                white-space: nowrap;
                padding: 10px;
            }

            .main {
                margin-left: 0;
                padding: 25px 18px;
            }

            .form-card {
                padding: 22px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
    @include('owner.partials.sidebar-styles')
</head>

<body>

    @include('owner.partials.sidebar')

    <main class="main">

        <div class="topbar">
            <div>
                <h2>Edit Kamar</h2>
                <p>Perbarui informasi kamar properti INNORA.</p>
            </div>

            <div class="profile">
                {{ auth()->user()->name }}
                <span style="color:#a77c8e;"> | Owner</span>
            </div>
        </div>

        <div class="page-heading">
            <h3>Edit Data Kamar</h3>
            <p>Perbarui informasi kamar {{ $room->room_number }}.</p>
        </div>

        @if ($errors->any())
            <div class="error-box">
                <strong>Ada data yang perlu diperbaiki:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="form-card">

            <div class="form-title">Informasi Kamar</div>
            <p class="form-description">
                Pastikan data kamar sudah sesuai sebelum disimpan.
            </p>

            <form action="{{ route('owner.rooms.update', $room->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="property_id">Properti</label>

                    <select name="property_id" id="property_id" class="form-control" required>
                        @foreach ($properties as $property)
                            <option value="{{ $property->id }}"
                                {{ old('property_id', $room->property_id) == $property->id ? 'selected' : '' }}>
                                {{ $property->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="room_number">Nomor Kamar</label>

                    <input
                        type="text"
                        name="room_number"
                        id="room_number"
                        class="form-control"
                        value="{{ old('room_number', $room->room_number) }}"
                        maxlength="20"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="floor">Lantai</label>

                    <input
                        type="text"
                        name="floor"
                        id="floor"
                        class="form-control"
                        value="{{ old('floor', $room->floor) }}"
                        maxlength="20"
                        placeholder="Contoh: Lantai 1"
                    >
                </div>

                <div class="form-group">
                    <label for="rent_price">Harga Sewa per Bulan (Rp)</label>

                    <input
                        type="number"
                        name="rent_price"
                        id="rent_price"
                        class="form-control"
                        value="{{ old('rent_price', $room->rent_price) }}"
                        min="0"
                        step="1000"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="status">Status Kamar</label>

                    <select name="status" id="status" class="form-control" required>
                        <option value="vacant"
                            {{ old('status', $room->status) == 'vacant' ? 'selected' : '' }}>
                            Kosong
                        </option>

                        <option value="occupied"
                            {{ old('status', $room->status) == 'occupied' ? 'selected' : '' }}>
                            Terisi
                        </option>

                        <option value="maintenance"
                            {{ old('status', $room->status) == 'maintenance' ? 'selected' : '' }}>
                            Dalam Perbaikan
                        </option>
                    </select>

                    <span class="form-hint">
                        Status terisi hanya dapat digunakan jika kamar memiliki penghuni aktif.
                    </span>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('owner.rooms.index') }}" class="btn btn-secondary">
                        Batal
                    </a>
                </div>

            </form>
        </section>

    </main>

</body>
</html>
