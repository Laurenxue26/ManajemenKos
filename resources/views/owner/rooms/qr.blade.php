
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room QR Code | INNORA</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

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

        .back-link {
            display: inline-block;
            color: #704456;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 22px;
        }

        .qr-card {
            max-width: 750px;
            margin: 0 auto;
            background: white;
            border: 1px solid #eee5ea;
            border-radius: 18px;
            padding: 35px;
            text-align: center;
        }

        .qr-card h3 {
            font-size: 21px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #95848e;
            font-size: 12px;
            line-height: 1.7;
        }

        .room-info {
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
            margin: 25px 0;
        }

        .info-item {
            background: #f8f3f6;
            border-radius: 10px;
            padding: 12px 18px;
            min-width: 140px;
        }

        .info-label {
            font-size: 10px;
            color: #95848e;
            margin-bottom: 6px;
        }

        .info-value {
            font-size: 13px;
            font-weight: 700;
            color: #493541;
        }

        .qr-frame {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            border: 1px solid #eee5ea;
            border-radius: 15px;
            background: white;
            margin: 10px auto 20px;
            min-width: 250px;
            min-height: 250px;
        }

        #qrcode {
            display: flex;
            justify-content: center;
            align-items: center;
            min-width: 210px;
            min-height: 210px;
        }

        #qrcode img,
        #qrcode canvas {
            max-width: 100%;
            height: auto;
        }

        .instruction {
            background: #f8f3f6;
            padding: 17px;
            border-radius: 11px;
            font-size: 11px;
            color: #806b77;
            line-height: 1.8;
            margin: 10px 0 22px;
        }

        .url-box {
            background: #faf7f9;
            border: 1px solid #eee5ea;
            border-radius: 9px;
            padding: 12px;
            font-size: 11px;
            color: #704456;
            word-break: break-all;
            margin-bottom: 20px;
        }

        .actions {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            border: none;
            border-radius: 9px;
            padding: 12px 20px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-primary {
            background: #704456;
            color: white;
        }

        .btn-secondary {
            background: #f5e8ed;
            color: #704456;
        }

        .btn:hover {
            opacity: 0.85;
        }

        .error-message {
            color: #c04d4d;
            font-size: 12px;
            padding: 20px;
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

            .topbar h2 {
                font-size: 18px;
            }

            .profile {
                font-size: 10px;
                padding: 9px;
            }

            .qr-card {
                padding: 22px 14px;
            }
        }

        @media print {
            body {
                background: white;
            }

            .sidebar,
            .topbar,
            .back-link,
            .actions,
            .instruction,
            .url-box {
                display: none !important;
            }

            .main {
                margin: 0;
                padding: 20px;
            }

            .qr-card {
                border: none;
                box-shadow: none;
                max-width: 100%;
            }

            .qr-frame {
                border: none;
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
            <h2>Room QR Code</h2>
            <p>Manage your room registration QR code.</p>
        </div>

        <div class="profile">
            ♙ &nbsp; {{ auth()->user()->name }}
        </div>
    </header>

    <a href="{{ route('owner.rooms.index') }}" class="back-link">
        ← Kembali ke Manajemen Kamar
    </a>

    <section class="qr-card">

        <h3>INNORA Room Registration</h3>

        <p class="subtitle">
            Scan QR Code below to start your tenant registration.
        </p>

        <div class="room-info">

            <div class="info-item">
                <div class="info-label">PROPERTY</div>
                <div class="info-value">
                    {{ $room->property->name }}
                </div>
            </div>

            <div class="info-item">
                <div class="info-label">ROOM NUMBER</div>
                <div class="info-value">
                    {{ $room->room_number }}
                </div>
            </div>

        </div>

        <div class="qr-frame">
            <div id="qrcode"></div>
        </div>

        <p class="subtitle">
            Scan menggunakan kamera smartphone untuk membuka halaman pendaftaran.
        </p>

        <div class="instruction">
            <strong>Petunjuk:</strong><br>
            1. Buka kamera smartphone.<br>
            2. Arahkan kamera ke QR Code.<br>
            3. Buka tautan pendaftaran yang muncul.<br>
            4. Isi formulir pendaftaran sebagai calon penghuni.<br>
            5. Tunggu persetujuan dari Owner.
        </div>

        <div class="url-box">
            {{ $registrationUrl }}
        </div>

        <div class="actions">
            <button onclick="window.print()" class="btn btn-primary">
                Print QR Code
            </button>

            <button onclick="downloadQR()" class="btn btn-secondary">
                Download QR Code
            </button>

            <a href="{{ route('owner.rooms.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>

        <div id="qrError" class="error-message" style="display:none;">
            QR Code gagal dibuat. Periksa koneksi internet dan coba muat ulang halaman.
        </div>

    </section>

</main>


<script>
    const registrationUrl = @json($registrationUrl);
    const qrContainer = document.getElementById('qrcode');

    if (typeof QRCode !== 'undefined') {

        new QRCode(qrContainer, {
            text: registrationUrl,
            width: 210,
            height: 210,
            colorDark: '#241b22',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.H
        });

    } else {

        document.getElementById('qrError').style.display = 'block';

    }

    function downloadQR() {
        const canvas = qrContainer.querySelector('canvas');
        const image = qrContainer.querySelector('img');

        let imageUrl = null;

        if (canvas) {
            imageUrl = canvas.toDataURL('image/png');
        } else if (image) {
            imageUrl = image.src;
        }

        if (!imageUrl) {
            alert('QR Code belum berhasil dibuat.');
            return;
        }

        const link = document.createElement('a');
        link.href = imageUrl;
        link.download = 'INNORA-QR-Kamar-{{ $room->room_number }}.png';
        link.click();
    }
</script>

</body>
</html>
