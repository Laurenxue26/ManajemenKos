
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kamar | INNORA</title>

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
            overflow-y: auto;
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
            transition: 0.2s;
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

        .profile {
            background: white;
            padding: 11px 17px;
            border-radius: 12px;
            font-size: 12px;
            border: 1px solid #eee5ea;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        .page-heading h3 {
            font-size: 19px;
            margin-bottom: 7px;
        }

        .page-heading p {
            font-size: 12px;
            color: #95848e;
        }

        .btn {
            display: inline-block;
            padding: 10px 13px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 11px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-primary {
            background: #704456;
            color: white;
            padding: 12px 18px;
            font-size: 12px;
        }

        .btn-primary:hover,
        .btn-qr:hover {
            background: #563344;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 17px;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 13px;
            border: 1px solid #eee5ea;
        }

        .stat-label {
            color: #95848e;
            font-size: 11px;
        }

        .stat-number {
            font-size: 28px;
            font-weight: 800;
            margin-top: 13px;
        }

        .stat-note {
            color: #9e788a;
            font-size: 10px;
            margin-top: 5px;
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 15px;
            flex-wrap: wrap;
        }

        .toolbar h3 {
            font-size: 15px;
        }

        .filter {
            padding: 11px 14px;
            border: 1px solid #eee5ea;
            border-radius: 9px;
            background: white;
            color: #5c4a54;
            font-size: 12px;
            outline: none;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        th {
            background: #faf7f9;
            color: #8c7c86;
            font-size: 10px;
            text-align: left;
            padding: 16px;
            letter-spacing: .5px;
        }

        td {
            padding: 16px;
            border-bottom: 1px solid #f0e9ed;
            font-size: 12px;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .room-number {
            font-weight: 700;
            color: #35232d;
        }

        .property-name {
            color: #806b77;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .vacant {
            background: #e5f4ea;
            color: #398452;
        }

        .occupied {
            background: #f5e8ed;
            color: #965b73;
        }

        .maintenance {
            background: #fff0d9;
            color: #a16b20;
        }

        .action {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .btn-qr {
            background: #704456;
            color: white;
        }

        .btn-edit {
            background: #f5e8ed;
            color: #965b73;
        }

        .btn-delete {
            background: #fdeaea;
            color: #c04d4d;
        }

        .btn-delete:hover {
            background: #f5d5d5;
        }

        .empty {
            text-align: center;
            padding: 45px 15px;
            color: #95848e;
            font-size: 12px;
        }

        .alert {
            padding: 13px 17px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 12px;
        }

        .success {
            background: #e5f4ea;
            color: #398452;
        }

        .error {
            background: #fdeaea;
            color: #c04d4d;
        }

        @media(max-width: 1000px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 700px) {
            .sidebar {
                width: 70px;
                padding: 25px 8px;
            }

            .logo {
                font-size: 12px;
                padding: 10px 0 30px;
                text-align: center;
            }

            .menu-title {
                display: none;
            }

            .menu a {
                font-size: 0;
                text-align: center;
                padding: 15px 5px;
            }

            .main {
                margin-left: 70px;
                padding: 22px 15px;
            }

            .stats {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .card {
                padding: 15px;
            }

            .stat-number {
                font-size: 23px;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .topbar h2 {
                font-size: 18px;
            }

            .profile {
                font-size: 10px;
                padding: 9px;
            }
        }
    </style>
    @include('owner.partials.sidebar-styles')
</head>

<body>

@include('owner.partials.sidebar')


<main class="main">

    <header class="topbar">
        <div>
            <h2>Room Management</h2>
            <p>Manage all rooms across your properties.</p>
        </div>

        <div class="profile">
            ♙ &nbsp; {{ auth()->user()?->name ?? 'Owner' }}
        </div>
    </header>


    <section class="page-heading">
        <div>
            <h3>Manajemen Kamar</h3>
            <p>Kelola data kamar, harga sewa, status hunian, dan QR Code kamar.</p>
        </div>

        <a href="{{ route('owner.rooms.create') }}" class="btn btn-primary">
            + Tambah Kamar
        </a>
    </section>


    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif


    <section class="stats">

        <div class="card">
            <div class="stat-label">TOTAL KAMAR</div>
            <div class="stat-number">{{ $rooms->count() }}</div>
            <div class="stat-note">Seluruh kamar terdaftar</div>
        </div>

        <div class="card">
            <div class="stat-label">KAMAR KOSONG</div>
            <div class="stat-number">
                {{ $rooms->where('status', 'vacant')->count() }}
            </div>
            <div class="stat-note">Siap untuk dihuni</div>
        </div>

        <div class="card">
            <div class="stat-label">KAMAR TERISI</div>
            <div class="stat-number">
                {{ $rooms->where('status', 'occupied')->count() }}
            </div>
            <div class="stat-note">Sedang ditempati</div>
        </div>

        <div class="card">
            <div class="stat-label">MAINTENANCE</div>
            <div class="stat-number">
                {{ $rooms->where('status', 'maintenance')->count() }}
            </div>
            <div class="stat-note">Dalam perbaikan</div>
        </div>

    </section>


    <section class="card">

        <div class="toolbar">
            <h3>Daftar Seluruh Kamar</h3>

            <select class="filter" id="propertyFilter">
                <option value="">Semua Properti</option>

                @foreach($properties as $property)
                    <option value="{{ $property->id }}">
                        {{ $property->name }}
                    </option>
                @endforeach
            </select>
        </div>


        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>NO.</th>
                        <th>NOMOR KAMAR</th>
                        <th>PROPERTI</th>
                        <th>LANTAI</th>
                        <th>HARGA SEWA</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>


                <tbody>

                    @forelse($rooms as $index => $room)

                        <tr data-property="{{ $room->property_id }}">

                            <td>{{ $index + 1 }}</td>

                            <td>
                                <span class="room-number">
                                    {{ $room->room_number }}
                                </span>
                            </td>

                            <td>
                                <span class="property-name">
                                    {{ $room->property->name }}
                                </span>
                            </td>

                            <td>{{ $room->floor ?? '-' }}</td>

                            <td>
                                Rp {{ number_format((float) $room->rent_price, 0, ',', '.') }}
                            </td>

                            <td>
                                @if($room->status === 'vacant')
                                    <span class="status vacant">Kosong</span>
                                @elseif($room->status === 'occupied')
                                    <span class="status occupied">Terisi</span>
                                @else
                                    <span class="status maintenance">Maintenance</span>
                                @endif
                            </td>

                            <td>

                                <div class="action">

                                    <a href="{{ route('owner.rooms.qr', $room->id) }}"
                                       class="btn btn-qr">
                                        QR Code
                                    </a>

                                    <a href="{{ route('owner.rooms.edit', $room->id) }}"
                                       class="btn btn-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('owner.rooms.destroy', $room->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus kamar ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-delete">
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="empty">
                                Belum ada data kamar.
                                <br><br>
                                Silakan tambahkan kamar pertama kamu.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div id="filterEmpty" class="empty" style="display:none;">
            Tidak ada kamar pada properti yang dipilih.
        </div>

    </section>

</main>


<script>
    const propertyFilter = document.getElementById('propertyFilter');
    const roomRows = document.querySelectorAll('tbody tr[data-property]');
    const filterEmpty = document.getElementById('filterEmpty');

    propertyFilter.addEventListener('change', function () {

        let visibleCount = 0;

        roomRows.forEach(function (row) {

            const match = !this.value || row.dataset.property === this.value;

            row.style.display = match ? '' : 'none';

            if (match) {
                visibleCount++;
            }

        }, this);

        filterEmpty.style.display = visibleCount === 0 ? 'block' : 'none';

    });
</script>

</body>
</html>
