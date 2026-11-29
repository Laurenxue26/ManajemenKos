
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kamar Tidak Tersedia | INNORA</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: #1C171B;
            color: #F5EDF0;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .card {
            width: 100%;
            max-width: 440px;
            padding: 38px 28px;
            text-align: center;
            background: #2A2027;
            border: 1px solid #493640;
            border-radius: 20px;
        }

        .icon {
            width: 75px;
            height: 75px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 22px;
            border-radius: 50%;
            background: #47272D;
            color: #F19A9A;
            font-size: 32px;
        }

        h1 {
            color: #D59BAD;
            font-size: 27px;
            letter-spacing: 2px;
            margin-bottom: 25px;
        }

        h2 {
            font-size: 20px;
            margin-bottom: 12px;
        }

        p {
            color: #B9AAB1;
            font-size: 13px;
            line-height: 1.8;
        }

        .room {
            margin-top: 22px;
            padding: 15px;
            border-radius: 12px;
            background: #35232D;
            color: #E7C8D3;
            font-size: 13px;
        }

        .footer {
            margin-top: 25px;
            color: #796B73;
            font-size: 10px;
        }
    </style>
</head>

<body>

    <div class="card">

        <div class="icon">!</div>

        <h1>INNORA</h1>

        <h2>Kamar Tidak Tersedia</h2>

        <p>
            Mohon maaf, kamar yang kamu pilih saat ini
            sudah tidak tersedia untuk pendaftaran.
        </p>

        <div class="room">
            <strong>{{ $property->name }}</strong><br>
            Kamar {{ $room->room_number }}
        </div>

        <p style="margin-top: 20px;">
            Silakan hubungi pihak pengelola kost
            untuk mendapatkan informasi kamar lainnya.
        </p>

        <div class="footer">
            © {{ date('Y') }} INNORA Smart Kost Management System
        </div>

    </div>

</body>
</html>
