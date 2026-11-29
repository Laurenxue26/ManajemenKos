<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>House Rules & Facilities | INNORA</title>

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

        .grid-2 {
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            gap: 20px;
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
            margin-bottom: 20px;
        }

        .rule-item {
            display: flex;
            gap: 14px;
            padding: 14px 0;
            border-bottom: 1px solid #f2eaee;
        }

        .rule-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .rule-num {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: #f3e8ed;
            color: #704456;
            font-size: 12px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .rule-title {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .rule-desc {
            font-size: 12px;
            color: #6b5b64;
            line-height: 1.6;
        }

        .facility-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .facility-box {
            background: #faf7f9;
            border: 1px solid #f1eaee;
            border-radius: 12px;
            padding: 15px;
        }

        .facility-icon {
            font-size: 20px;
            margin-bottom: 8px;
        }

        .facility-name {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .facility-desc {
            font-size: 11px;
            color: #7d6d76;
            line-height: 1.5;
        }

        @media(max-width: 950px) {
            .grid-2 {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 700px) {
            .main {
                margin-left: 70px;
                padding: 22px 15px;
            }

            .facility-grid {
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
                <h2>House Rules & Facilities</h2>
                <p>Peraturan tata tertib dan daftar fasilitas yang tersedia di kos.</p>
            </div>

            <div class="top-actions">
                @include('tenant.partials.notification-bell')

                <div class="profile">
                    ♙ {{ $tenant->name }}
                </div>
            </div>
        </div>

        @if($occupancy && $occupancy->room && $occupancy->room->property)
            <section class="banner">
                <h3>{{ $occupancy->room->property->name }}</h3>
                <p>
                    {{ $occupancy->room->property->description ?: $occupancy->room->property->address }}
                </p>
            </section>
        @endif

        <div class="grid-2">
            <div class="card">
                <h3>📜 Peraturan Kos (House Rules)</h3>
                <p class="card-sub">Harap dipatuhi demi kenyamanan dan keamanan bersama.</p>

                <div class="rule-item">
                    <div class="rule-num">1</div>
                    <div>
                        <div class="rule-title">Jam Bertamu & Izin Tamu</div>
                        <div class="rule-desc">
                            Tamu wajib melapor kepada Penjaga Kos. Batas waktu bertamu hingga pukul 22.00 WIB dan tamu tidak diperkenankan menginap tanpa izin Pemilik/Penjaga Kos.
                        </div>
                    </div>
                </div>

                <div class="rule-item">
                    <div class="rule-num">2</div>
                    <div>
                        <div class="rule-title">Ketertiban & Jam Tenang</div>
                        <div class="rule-desc">
                            Jaga ketenangan di area kos terutama mulai pukul 22.00 WIB agar tidak mengganggu waktu istirahat penghuni lain.
                        </div>
                    </div>
                </div>

                <div class="rule-item">
                    <div class="rule-num">3</div>
                    <div>
                        <div class="rule-title">Kebersihan Kamar & Area Bersama</div>
                        <div class="rule-desc">
                            Buang sampah pada tempatnya dan bersihkan kembali peralatan dapur atau area bersama setelah digunakan.
                        </div>
                    </div>
                </div>

                <div class="rule-item">
                    <div class="rule-num">4</div>
                    <div>
                        <div class="rule-title">Keamanan & Hemat Energi</div>
                        <div class="rule-desc">
                            Pastikan pintu kamar dan gerbang terkunci dengan baik. Matikan lampu, AC, dan keran air saat meninggalkan kamar.
                        </div>
                    </div>
                </div>

                <div class="rule-item">
                    <div class="rule-num">5</div>
                    <div>
                        <div class="rule-title">Larangan Umum</div>
                        <div class="rule-desc">
                            Dilarang merokok di dalam kamar, membawa barang terlarang/berbahaya, atau memelihara hewan tanpa persetujuan Pemilik Kos.
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <h3>🏠 Fasilitas Kos (Facilities)</h3>
                <p class="card-sub">Fasilitas yang dapat digunakan oleh seluruh penghuni kos.</p>

                <div class="facility-grid">
                    <div class="facility-box">
                        <div class="facility-icon">📶</div>
                        <div class="facility-name">WiFi Kecepatan Tinggi</div>
                        <div class="facility-desc">Akses internet 24 jam di seluruh area kamar dan ruang bersama.</div>
                    </div>

                    <div class="facility-box">
                        <div class="facility-icon">🛡</div>
                        <div class="facility-name">Keamanan & CCTV</div>
                        <div class="facility-desc">Pemantauan CCTV 24 jam dan penjagaan oleh Penjaga Kos.</div>
                    </div>

                    <div class="facility-box">
                        <div class="facility-icon">🍳</div>
                        <div class="facility-name">Dapur Bersama</div>
                        <div class="facility-desc">Tersedia kompor, kulkas bersama, dan area makan yang bersih.</div>
                    </div>

                    <div class="facility-box">
                        <div class="facility-icon">🛵</div>
                        <div class="facility-name">Area Parkir</div>
                        <div class="facility-desc">Parkir kendaraan tertata rapi dan aman untuk penghuni.</div>
                    </div>

                    <div class="facility-box">
                        <div class="facility-icon">🧺</div>
                        <div class="facility-name">Area Cuci & Jemur</div>
                        <div class="facility-desc">Fasilitas mesin cuci dan area jemuran bersama yang teduh.</div>
                    </div>

                    <div class="facility-box">
                        <div class="facility-icon">💧</div>
                        <div class="facility-name">Air Bersih 24 Jam</div>
                        <div class="facility-desc">Suplai air bersih lancar dan terawat setiap hari.</div>
                    </div>
                </div>
            </div>
        </div>
    </main>

</body>
</html>

