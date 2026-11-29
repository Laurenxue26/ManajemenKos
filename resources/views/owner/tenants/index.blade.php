
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tenant Management | INNORA</title>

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
            max-width: 1500px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 38px;
            gap: 15px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #704457;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 14px;
            transition: 0.2s;
        }

        .back-link:hover {
            color: #a36d84;
            transform: translateX(-3px);
        }

        h1 {
            font-size: 24px;
            font-weight: 800;
        }

        .subtitle {
            color: #998b93;
            font-size: 13px;
            margin-top: 5px;
        }

        .profile {
            background: white;
            padding: 13px 20px;
            border-radius: 13px;
            font-size: 12px;
            border: 1px solid #eee5e9;
        }

        .heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            gap: 15px;
        }

        .heading h2 {
            font-size: 19px;
        }

        .btn {
            display: inline-block;
            text-decoration: none;
            border: none;
            cursor: pointer;
            padding: 13px 20px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
        }

        .btn-primary {
            background: #704457;
            color: white;
        }

        .btn-primary:hover {
            background: #563346;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 24px;
            border: 1px solid #eee5e9;
            border-radius: 15px;
        }

        .stat-label {
            color: #a18f99;
            font-size: 11px;
            text-transform: uppercase;
        }

        .stat-number {
            font-size: 29px;
            font-weight: 800;
            margin-top: 10px;
        }

        .stat-description {
            color: #aa969f;
            font-size: 11px;
            margin-top: 5px;
        }

        .alert {
            padding: 14px 17px;
            border-radius: 10px;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #e5f4e9;
            color: #43865b;
        }

        .alert-error {
            background: #fde8e8;
            color: #b84b4b;
        }

        .card {
            background: white;
            border: 1px solid #eee5e9;
            border-radius: 15px;
            padding: 22px;
            overflow: hidden;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 23px;
        }

        .card-header h3 {
            font-size: 15px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            background: #faf7f9;
            color: #9b8993;
            text-align: left;
            padding: 15px;
            font-size: 10px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        td {
            padding: 17px 15px;
            border-bottom: 1px solid #f1eaee;
            font-size: 12px;
            vertical-align: middle;
        }

        .tenant-name {
            font-weight: 700;
        }

        .tenant-email {
            color: #a18f99;
            font-size: 10px;
            margin-top: 4px;
        }

        .status {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .status-active {
            background: #e5f4e9;
            color: #43865b;
        }

        .status-ended {
            background: #f0e9ed;
            color: #806a77;
        }

        .actions {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .btn-edit {
            background: #f5e8ed;
            color: #a15e78;
            padding: 9px 12px;
        }

        .btn-end {
            background: #fde9e9;
            color: #c45a5a;
            padding: 9px 12px;
        }

        .empty {
            text-align: center;
            padding: 45px 15px;
            color: #a18f99;
            font-size: 12px;
        }

        .empty strong {
            display: block;
            color: #493541;
            font-size: 15px;
            margin-bottom: 7px;
        }

        @media(max-width: 700px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
            }

            .heading {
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
<div class="container">

    <div class="topbar">
        <div>
            <h1>Manajemen Penyewa</h1>
            <p class="subtitle">Kelola seluruh penyewa dan riwayat hunian kos.</p>
        </div>

        <div class="profile">
            ♙ {{ auth()->user()->name }}
        </div>
    </div>

    <div class="heading">
        <div>
            <h2>Manajemen Penghuni</h2>
            <p class="subtitle">
                Kelola akun penghuni dan riwayat hunian kos.
            </p>
        </div>

        <a href="{{ route('owner.tenants.create') }}"
           class="btn btn-primary">
            + Tambah Penghuni
        </a>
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

    @php
        $activeCount = $occupancies->where('status', 'active')->count();
        $endedCount = $occupancies->where('status', 'ended')->count();
        $totalCount = $occupancies->count();
    @endphp

    <div class="stats">
        <div class="stat-card">
            <div class="stat-label">Total Riwayat Hunian</div>
            <div class="stat-number">{{ $totalCount }}</div>
            <div class="stat-description">Seluruh catatan penghuni</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Penghuni Aktif</div>
            <div class="stat-number">{{ $activeCount }}</div>
            <div class="stat-description">Sedang menempati kamar</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Riwayat Berakhir</div>
            <div class="stat-number">{{ $endedCount }}</div>
            <div class="stat-description">Penghuni yang sudah keluar</div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Daftar Penghuni dan Riwayat Hunian</h3>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Penghuni</th>
                        <th>Email</th>
                        <th>Properti</th>
                        <th>Kamar</th>
                        <th>Tanggal Masuk</th>
                        <th>Tanggal Keluar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($occupancies as $occupancy)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <div class="tenant-name">
                                    {{ $occupancy->tenant->name }}
                                </div>
                            </td>

                            <td>{{ $occupancy->tenant->email }}</td>

                            <td>
                                {{ $occupancy->room->property->name }}
                            </td>

                            <td>
                                <strong>
                                    {{ $occupancy->room->room_number }}
                                </strong>
                            </td>

                            <td>
                                {{ $occupancy->check_in
                                    ? $occupancy->check_in->format('d/m/Y')
                                    : '-' }}
                            </td>

                            <td>
                                {{ $occupancy->check_out
                                    ? $occupancy->check_out->format('d/m/Y')
                                    : '-' }}
                            </td>

                            <td>
                                @if($occupancy->status === 'active')
                                    <span class="status status-active">
                                        Aktif
                                    </span>
                                @else
                                    <span class="status status-ended">
                                        Berakhir
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="actions">

                                    <a href="{{ route('owner.tenants.edit', $occupancy->id) }}"
                                       class="btn btn-edit">
                                        Edit
                                    </a>

                                    @if($occupancy->status === 'active')
                                        <form
                                            action="{{ route('owner.tenants.destroy', $occupancy->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin mengakhiri masa hunian penghuni ini? Riwayatnya tetap disimpan.');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-end">
                                                Akhiri
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="9">
                                <div class="empty">
                                    <strong>Belum Ada Penghuni</strong>
                                    Silakan tambahkan penghuni pertama INNORA.
                                </div>
                            </td>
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
