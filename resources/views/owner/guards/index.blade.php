
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guard Management | INNORA</title>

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
            display: inline-block;
            color: #704457;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 14px;
        }

        .back-link:hover {
            color: #a36d84;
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
            padding: 11px 16px;
            border-radius: 9px;
            font-size: 11px;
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

        .guard-name {
            font-weight: 700;
        }

        .guard-email {
            color: #a18f99;
            font-size: 10px;
            margin-top: 4px;
        }

        .property-list {
            color: #705367;
            line-height: 1.7;
            max-width: 250px;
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

        .status-inactive {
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
        }

        .btn-disable {
            background: #fde9e9;
            color: #c45a5a;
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
            <h1>Manajemen Penjaga Kos</h1>
            <p class="subtitle">
                Kelola akun penjaga kos dan penempatan tugas properti.
            </p>
        </div>

        <div class="profile">
            ♙ {{ auth()->user()->name }}
        </div>
    </div>

    <div class="heading">
        <div>
            <h2>Manajemen Penjaga</h2>
            <p class="subtitle">
                Kelola akun penjaga dan penempatan tugas properti.
            </p>
        </div>

        <a href="{{ route('owner.guards.create') }}"
           class="btn btn-primary">
            + Tambah Penjaga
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

    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @php
        $activeCount = $guards->where('is_active', true)->count();
        $inactiveCount = $guards->where('is_active', false)->count();
        $totalCount = $guards->count();
    @endphp

    <div class="stats">

        <div class="stat-card">
            <div class="stat-label">Total Penjaga</div>
            <div class="stat-number">{{ $totalCount }}</div>
            <div class="stat-description">Seluruh akun penjaga terdaftar</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Penjaga Aktif</div>
            <div class="stat-number">{{ $activeCount }}</div>
            <div class="stat-description">Akun penjaga aktif</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Penjaga Nonaktif</div>
            <div class="stat-number">{{ $inactiveCount }}</div>
            <div class="stat-description">Akun penjaga dinonaktifkan</div>
        </div>

    </div>

    <div class="card">

        <div class="card-header">
            <h3>Daftar Penjaga dan Penempatan Properti</h3>
        </div>

        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Penjaga</th>
                        <th>Email</th>
                        <th>Nomor Telepon</th>
                        <th>Penempatan Properti</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($guards as $guard)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <div class="guard-name">
                                    {{ $guard->name }}
                                </div>
                            </td>

                            <td>{{ $guard->email }}</td>

                            <td>{{ $guard->phone ?? '-' }}</td>

                            <td>
                                <div class="property-list">
                                    {{ $guard->assigned_property_names ?: '-' }}
                                </div>
                            </td>

                            <td>
                                @if($guard->is_active)
                                    <span class="status status-active">
                                        Aktif
                                    </span>
                                @else
                                    <span class="status status-inactive">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="actions">

                                    <a href="{{ route('owner.guards.edit', $guard->id) }}"
                                       class="btn btn-edit">
                                        Edit
                                    </a>

                                    @if($guard->is_active)

                                        <form
                                            action="{{ route('owner.guards.destroy', $guard->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menonaktifkan akun penjaga ini?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-disable">
                                                Nonaktifkan
                                            </button>

                                        </form>

                                    @endif

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                <div class="empty">
                                    <strong>Belum Ada Penjaga</strong>
                                    Silakan tambahkan akun penjaga pertama INNORA.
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
