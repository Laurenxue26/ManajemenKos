<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Help Center | INNORA</title>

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
            min-height: 100vh;
        }

        .main {
            margin-left: 250px;
            padding: 35px 40px;
            min-height: 100vh;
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

        .top-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .profile {
            height: 40px;
            background: #ffffff;
            border: 1px solid #eee5ea;
            padding: 0 16px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .banner {
            background: linear-gradient(110deg, #35232d, #805064);
            color: #ffffff;
            padding: 26px 30px;
            border-radius: 15px;
            margin-bottom: 25px;
        }

        .banner h3 {
            font-size: 19px;
            margin-bottom: 6px;
        }

        .banner p {
            color: #ead9e0;
            font-size: 13px;
            line-height: 1.6;
        }

        .guide-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 25px;
        }

        .guide-card {
            background: #ffffff;
            border: 1px solid #eee5ea;
            border-radius: 14px;
            padding: 20px;
            text-decoration: none;
            color: #30242c;
            transition: .2s;
        }

        .guide-card:hover {
            border-color: #d3b8c5;
            transform: translateY(-2px);
        }

        .guide-icon {
            font-size: 22px;
            margin-bottom: 10px;
        }

        .guide-title {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .guide-desc {
            font-size: 11px;
            color: #8c7c86;
            line-height: 1.5;
        }

        .card {
            background: #ffffff;
            border: 1px solid #eee5ea;
            border-radius: 16px;
            padding: 25px;
        }

        .card h3 {
            font-size: 17px;
            margin-bottom: 6px;
        }

        .card-sub {
            color: #8c7c86;
            font-size: 12px;
            margin-bottom: 18px;
        }

        .faq-item {
            border: 1px solid #f1eaee;
            border-radius: 12px;
            padding: 15px 18px;
            margin-bottom: 12px;
            background: #faf7f9;
        }

        .faq-item:last-child {
            margin-bottom: 0;
        }

        .faq-item summary {
            cursor: pointer;
            font-size: 13px;
            font-weight: 700;
            color: #30242c;
            list-style: none;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .faq-item summary::after {
            content: "+";
            font-size: 16px;
            color: #704456;
            font-weight: 800;
        }

        .faq-item[open] summary::after {
            content: "−";
        }

        .faq-answer {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #eee5ea;
            font-size: 12px;
            color: #6b5b64;
            line-height: 1.7;
        }

        @media(max-width: 1000px) {
            .guide-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 700px) {
            .main {
                margin-left: 70px;
                padding: 22px 15px;
            }

            .guide-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
    @include('tenant.partials.sidebar-styles')
</head>
<body>

    @include('tenant.partials.sidebar')

    <main class="main">
        <div class="topbar">
            <div>
                <h2>Help Center</h2>
                <p>Panduan penggunaan aplikasi dan jawaban untuk pertanyaan yang sering diajukan.</p>
            </div>

            <div class="top-actions">
                @include('tenant.partials.notification-bell')

                <div class="profile">
                    ♙ {{ auth()->user()->name }}
                </div>
            </div>
        </div>

        <section class="banner">
            <h3>Butuh Bantuan Menggunakan INNORA?</h3>
            <p>
                Temukan panduan singkat tiap fitur di bawah ini. Jika ada kendala mendesak, Anda dapat langsung menghubungi Pemilik atau Penjaga Kos melalui menu <strong>Security, SOS & Contact</strong>.
            </p>
        </section>

        <div class="guide-grid">
            <a href="{{ route('tenant.my-room') }}" class="guide-card">
                <div class="guide-icon">▣</div>
                <div class="guide-title">Cek Info Kamar</div>
                <div class="guide-desc">Lihat detail properti, nomor kamar, harga sewa, dan tanggal masuk Anda.</div>
            </a>

            <a href="{{ route('tenant.invoices.index') }}" class="guide-card">
                <div class="guide-icon">💳</div>
                <div class="guide-title">Pengingat Tagihan</div>
                <div class="guide-desc">Pantau tanggal jatuh tempo dan besaran nominal sewa bulanan Anda.</div>
            </a>

            <a href="{{ route('tenant.reports.create') }}" class="guide-card">
                <div class="guide-icon">🔧</div>
                <div class="guide-title">Lapor Kerusakan</div>
                <div class="guide-desc">Kirim laporan keluhan atau perbaikan fasilitas kamar langsung ke pengelola.</div>
            </a>

            <a href="{{ route('tenant.security.index') }}" class="guide-card">
                <div class="guide-icon">🛡</div>
                <div class="guide-title">SOS & Kontak Kos</div>
                <div class="guide-desc">Kirim sinyal darurat 1x klik atau hubungi Pemilik & Penjaga Kos.</div>
            </a>
        </div>

        <div class="card">
            <h3>❓ Pertanyaan Umum (FAQ)</h3>
            <p class="card-sub">Klik pertanyaan di bawah untuk melihat penjelasannya.</p>

            <details class="faq-item" open>
                <summary>Bagaimana cara melihat tagihan sewa dan tanggal jatuh tempo?</summary>
                <div class="faq-answer">
                    Buka menu <strong>Rent & Payment</strong> di sidebar kiri. Di halaman tersebut tersedia ringkasan pengingat tagihan terdekat beserta tanggal jatuh tempo dan besaran nominal yang harus dibayar. Pengingat juga muncul di tombol lonceng <strong>🔔</strong> di kanan atas.
                </div>
            </details>

            <details class="faq-item">
                <summary>Bagaimana cara melapor jika ada kerusakan di kamar?</summary>
                <div class="faq-answer">
                    Pilih menu <strong>Maintenance Reports</strong>, isi kategori kerusakan, judul, deskripsi, dan tingkat urgensi, lalu kirim laporan. Status penanganannya dapat dipantau melalui tombol notifikasi <strong>🔔</strong>.
                </div>
            </details>

            <details class="faq-item">
                <summary>Kapan saya harus menggunakan tombol SOS?</summary>
                <div class="faq-answer">
                    Gunakan tombol merah di menu <strong>Security, SOS & Contact</strong> hanya pada kondisi darurat (seperti gangguan keamanan, kebakaran, korsleting listrik, atau keadaan darurat medis). Cukup 1x klik untuk mengirim peringatan beserta info kamar Anda.
                </div>
            </details>

            <details class="faq-item">
                <summary>Mengapa informasi kamar di My Room masih kosong?</summary>
                <div class="faq-answer">
                    Informasi kamar akan muncul otomatis setelah akun Anda dihubungkan ke kamar oleh Pemilik Kos. Jika sudah menempati kamar namun belum muncul, silakan hubungi Pemilik atau Penjaga Kos melalui menu <strong>Security, SOS & Contact</strong>.
                </div>
            </details>

            <details class="faq-item">
                <summary>Bagaimana jika lupa password atau ingin mengubah data akun?</summary>
                <div class="faq-answer">
                    Silakan hubungi Pemilik Kos melalui kontak yang tersedia di menu <strong>Security, SOS & Contact</strong> untuk bantuan reset password atau pembaruan data akun penghuni.
                </div>
            </details>
        </div>
    </main>

</body>
</html>

