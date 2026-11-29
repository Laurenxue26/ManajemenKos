
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Penghuni | INNORA</title>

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
            max-width: 850px;
        }

        .back {
            display: inline-block;
            color: #80576b;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .heading {
            margin-bottom: 25px;
        }

        h1 {
            font-size: 25px;
            font-weight: 800;
        }

        .subtitle {
            font-size: 12px;
            color: #998b93;
            margin-top: 7px;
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
            margin-bottom: 20px;
            color: #704457;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 19px;
        }

        .form-group {
            margin-bottom: 19px;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        input, select {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #e8dfe4;
            border-radius: 10px;
            outline: none;
            background: #fff;
            color: #30242c;
            font-size: 12px;
        }

        input:focus, select:focus {
            border-color: #a36d84;
            box-shadow: 0 0 0 3px #f5eaf0;
        }

        .hint {
            color: #a18f99;
            font-size: 10px;
            margin-top: 7px;
        }

        .error {
            color: #c45a5a;
            font-size: 11px;
            margin-top: 6px;
        }

        .alert {
            padding: 13px 16px;
            background: #fde9e9;
            color: #b84b4b;
            border-radius: 9px;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 12px;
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

        @media(max-width: 600px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 20px;
            }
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

    <div class="heading">
        <h1>Tambah Penghuni</h1>
        <p class="subtitle">
            Buat akun tenant dan hubungkan dengan kamar di properti INNORA.
        </p>
    </div>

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

        <form action="{{ route('owner.tenants.store') }}" method="POST">
            @csrf

            <div class="section-title">01. Informasi Penghuni</div>

            <div class="form-grid">

                <div class="form-group full">
                    <label>Nama Lengkap *</label>
                    <input type="text"
                           name="name"
                           value="{{ old('name') }}"
                           placeholder="Masukkan nama lengkap penghuni"
                           required>
                </div>

                <div class="form-group">
                    <label>Email *</label>
                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           placeholder="nama@email.com"
                           required>
                </div>

                <div class="form-group">
                    <label>Nomor Telepon</label>
                    <input type="text"
                           name="phone"
                           value="{{ old('phone') }}"
                           placeholder="08xxxxxxxxxx">
                </div>

                <div class="form-group full">
                    <label>Password Sementara *</label>
                    <input type="password"
                           name="password"
                           placeholder="Minimal 8 karakter"
                           minlength="8"
                           required>
                    <p class="hint">
                        Penghuni akan diminta mengganti password saat login pertama kali.
                    </p>
                </div>

            </div>

            <div class="section-title" style="margin-top:15px;">
                02. Informasi Hunian
            </div>

            <div class="form-grid">

                <div class="form-group full">
                    <label>Pilih Properti *</label>
                    <select name="property_id" id="property_id" required>
                        <option value="">-- Pilih Properti --</option>

                        @foreach($properties as $property)
                            <option value="{{ $property->id }}"
                                {{ old('property_id') == $property->id ? 'selected' : '' }}>
                                {{ $property->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group full">
                    <label>Pilih Kamar *</label>
                    <select name="room_id" id="room_id" required>
                        <option value="">-- Pilih Properti Terlebih Dahulu --</option>
                    </select>
                    <p class="hint">
                        Hanya kamar kosong yang tersedia untuk dipilih.
                    </p>
                </div>

                <div class="form-group full">
                    <label>Tanggal Masuk *</label>
                    <input type="date"
                           name="check_in"
                           value="{{ old('check_in', date('Y-m-d')) }}"
                           required>
                </div>

            </div>

            <div class="actions">
                <a href="{{ route('owner.tenants.index') }}"
                   class="btn btn-secondary">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary">
                    Simpan Penghuni
                </button>
            </div>

        </form>
    </div>

</div>
</main>

<script>
    const properties = @json($properties);
    const propertySelect = document.getElementById('property_id');
    const roomSelect = document.getElementById('room_id');

    const oldRoomId = @json(old('room_id'));

    function updateRooms() {
        const propertyId = propertySelect.value;

        roomSelect.innerHTML = '';

        if (!propertyId) {
            roomSelect.innerHTML =
                '<option value="">-- Pilih Properti Terlebih Dahulu --</option>';
            return;
        }

        const property = properties.find(
            item => String(item.id) === String(propertyId)
        );

        if (!property || !property.rooms || property.rooms.length === 0) {
            roomSelect.innerHTML =
                '<option value="">Tidak ada kamar kosong tersedia</option>';
            return;
        }

        const availableRooms = property.rooms.filter(
            room => room.status === 'vacant'
        );

        if (availableRooms.length === 0) {
            roomSelect.innerHTML =
                '<option value="">Tidak ada kamar kosong tersedia</option>';
            return;
        }

        roomSelect.innerHTML =
            '<option value="">-- Pilih Kamar --</option>';

        availableRooms.forEach(room => {
            const option = document.createElement('option');

            option.value = room.id;
            option.textContent =
                'Kamar ' + room.room_number +
                ' - Rp' + Number(room.rent_price).toLocaleString('id-ID');

            if (String(room.id) === String(oldRoomId)) {
                option.selected = true;
            }

            roomSelect.appendChild(option);
        });
    }

    propertySelect.addEventListener('change', updateRooms);

    updateRooms();
</script>

</body>
</html>
