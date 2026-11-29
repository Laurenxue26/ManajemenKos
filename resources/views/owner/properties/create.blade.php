
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Properti | INNORA</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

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

        .container { max-width: 700px; }

        .back {
            display: inline-block;
            color: #765965;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .panel {
            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 4px 20px #35232D08;
        }

        h1 { font-size: 25px; margin-bottom: 10px; }

        .subtitle {
            color: #96868e;
            font-size: 13px;
            margin-bottom: 30px;
        }

        .form-group { margin-bottom: 22px; }

        label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        input, textarea {
            width: 100%;
            padding: 14px;
            border: 1px solid #e9dfe4;
            border-radius: 9px;
            font-family: inherit;
            font-size: 13px;
            outline: none;
        }

        input:focus, textarea:focus {
            border-color: #B77C8E;
        }

        textarea { min-height: 110px; resize: vertical; }

        .error {
            color: #c03950;
            font-size: 11px;
            margin-top: 6px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 30px;
        }

        .btn {
            padding: 13px 20px;
            border-radius: 9px;
            border: none;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .cancel { background: #f3edf0; color: #765965; }
        .submit { background: #35232D; color: white; }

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
            .panel { padding: 22px; }
        }
    </style>
    @include('owner.partials.sidebar-styles')
</head>

<body>
@include('owner.partials.sidebar')

<main class="main">
<div class="container">

    <a href="{{ route('owner.properties.index') }}" class="back">
        ← Kembali ke Daftar Properti
    </a>

    <div class="panel">
        <h1>Tambah Properti</h1>
        <p class="subtitle">
            Masukkan informasi cabang kos yang ingin kamu kelola.
        </p>

        <form action="{{ route('owner.properties.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Properti *</label>
                <input type="text" name="name"
                    value="{{ old('name') }}"
                    placeholder="Contoh: INNORA Kost Semarang"
                    required>
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Alamat Properti *</label>
                <textarea name="address"
                    placeholder="Masukkan alamat lengkap kos"
                    required>{{ old('address') }}</textarea>
                @error('address')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Deskripsi (Opsional)</label>
                <textarea name="description"
                    placeholder="Informasi tambahan mengenai kos">{{ old('description') }}</textarea>
                @error('description')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="actions">
                <a href="{{ route('owner.properties.index') }}"
                    class="btn cancel">Batal</a>

                <button type="submit" class="btn submit">
                    Simpan Properti
                </button>
            </div>
        </form>
    </div>

</div>
</main>
</body>
</html>
