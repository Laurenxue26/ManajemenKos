
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Properti | INNORA</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f6f2f4;
            color: #35232D;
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

        .menu a.active,
        .menu a:hover {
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
            margin-bottom: 25px;
            gap: 15px;
        }

        .topbar h1 {
            font-size: 23px;
            margin-bottom: 6px;
        }

        .topbar p {
            color: #8b7b83;
            font-size: 12px;
        }

        .profile {
            background: white;
            padding: 11px 17px;
            border-radius: 12px;
            font-size: 12px;
            border: 1px solid #eee5ea;
        }

        .summary {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
        }

        .stat {
            background: white;
            padding: 20px 25px;
            border-radius: 14px;
            min-width: 190px;
            box-shadow: 0 4px 15px #35232D08;
        }

        .stat small {
            color: #96868e;
        }

        .stat h2 {
            font-size: 27px;
            margin-top: 8px;
        }

        .panel {
            background: white;
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 4px 20px #35232D08;
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        .panel-header h3 {
            font-size: 17px;
        }

        .btn {
            display: inline-block;
            background: #35232D;
            color: white;
            padding: 12px 18px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #684454;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            text-align: left;
            color: #9b8991;
            font-size: 11px;
            text-transform: uppercase;
            padding: 15px 12px;
            border-bottom: 1px solid #eee7eb;
        }

        td {
            padding: 18px 12px;
            border-bottom: 1px solid #f2edf0;
            font-size: 13px;
        }

        .status {
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .active {
            background: #e8f5ec;
            color: #378052;
        }

        .inactive {
            background: #f8e9eb;
            color: #a34d5b;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .edit {
            background: #f3e8ed;
            color: #75485b;
        }

        .delete {
            background: #faeeee;
            color: #a34d5b;
        }

        .empty {
            text-align: center;
            padding: 50px 15px;
            color: #96868e;
        }

        .success {
            background: #e8f5ec;
            color: #378052;
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 13px;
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
            .topbar { align-items: flex-start; flex-direction: column; }
            .panel { padding: 15px; }
            .summary { flex-wrap: wrap; }
            .stat { flex: 1; }
            .panel-header { align-items: flex-start; flex-direction: column; }
        }
    </style>
    @include('owner.partials.sidebar-styles')
</head>

<body>
@include('owner.partials.sidebar')

<main class="main">

    <div class="topbar">
        <div>
            <h1>Manajemen Properti</h1>
            <p>Kelola seluruh cabang kos yang kamu miliki melalui INNORA.</p>
        </div>

        <div class="profile">
            ♙ {{ auth()->user()->name }}
        </div>
    </div>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <div class="summary">
        <div class="stat">
            <small>Total Properti</small>
            <h2>{{ $properties->count() }}</h2>
        </div>

        <div class="stat">
            <small>Properti Aktif</small>
            <h2>{{ $properties->where('is_active', true)->count() }}</h2>
        </div>
    </div>

    <div class="panel">

        <div class="panel-header">
            <h3>Daftar Cabang Kos</h3>

            <a href="{{ route('owner.properties.create') }}" class="btn">
                + Tambah Properti
            </a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Properti</th>
                        <th>Alamat</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($properties as $index => $property)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $property->name }}</strong></td>
                            <td>{{ $property->address }}</td>
                            <td>
                                @if($property->is_active)
                                    <span class="status active">Aktif</span>
                                @else
                                    <span class="status inactive">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('owner.properties.edit', $property->id) }}"
                                       class="btn edit">Edit</a>

                                    <form action="{{ route('owner.properties.destroy', $property->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus properti ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn delete">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">
                                Belum ada properti yang ditambahkan.
                                <br><br>
                                Klik tombol Tambah Properti untuk memulai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</main>
</body>
</html>
