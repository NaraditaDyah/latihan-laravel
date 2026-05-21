<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Lanmak Patung - About</title>

    <link rel="stylesheet" href="{{ asset('asset/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('style.css') }}" />

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="{{ asset('asset/js/bootstrap.bundle.min.js') }}"></script>
</head>

<body>
    <header>
        <nav class="navbar navbar-expand-lg fixed-top bg-white shadow-sm">
            <a class="navbar-brand" href="#" style="padding-left: 10%">
                <img class="logo" src="{{ asset('asset/img/lanmak-logo.png') }}" />
            </a>

            <button style="margin-right: 10%" class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav"
                style="align-items: right; padding-right: 10%">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="/home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="/about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="/service">Service</a></li>
                    <li class="nav-item"><a class="nav-link" href="/contact">Contact</a></li>
                    <li class="nav-item"><a class="nav-link" href="/proses_pembuatan_patung">Proses Pembuatan Patung</a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>
    <hr />

    <div class="home pt-5 mt-5" id="homeid">
        <div class="teks-tangan">
            <div>
                <h1 style="font-weight: bold">Tentang Kami<br /></h1>
            </div>
        </div>
    </div>

    <div class="about pt-5 mt-5" id="about1">
        <div class="container text-dark">
            <div class="row align-items-center justify-content-center">

                <div class="col-md-6 px-4">
                    <h3 style="font-weight: bold;">Tempat Pembuatan Patung Terpercaya</h3>
                    <p style="text-align: justify; line-height: 1.6">
                        Lanmak Studio adalah perusahaan jasa pembuatan patung di Jogja sejak
                        1998. Tempat pembuatan patung dan elemen estetis menggunakan bahan fiberglass resin, aluminium,
                        kuningan, tembaga dan perunggu. <br><br>
                        Diinisiasi dan dijalankan oleh beberapa pematung profesional lulusan sekolah seni di Jogja, saat
                        ini, Lanmak telah dipercaya by banyak klien dari berbagai kawasan di Indonesia, bahkan oleh
                        buyer dari manca negara.
                    </p>
                </div>

                <div class="col-md-6 text-center">
                    <img class="patung_about1 img-fluid rounded shadow-sm" src="{{ asset('asset/img/about1.png') }}"
                        style="max-width: 85%; height: auto;" />
                </div>

            </div>
        </div>
    </div>

    <div class="about pt-5 mt-5" id="about2">
        <div class="container text-dark">
            <div class="row align-items-center justify-content-center">
                <div class="col-md-4 text-md-end text-center mb-4 mb-md-0">
                    <img class="patung_about1 img-fluid rounded shadow-sm" src="{{ asset('asset/img/about2.png') }}"
                        style="max-width: 90%; height: auto;" />
                </div>

                <div class="col-md-6 ps-md-4 text-start">
                    <p style="text-align: justify; line-height: 1.6">
                        Rekam jejak membuktikan bahwa kami adalah perusahaan berintegritas yang memiliki kualifikasi
                        serta keahlian untuk mengerjakan semua jenis patung. Bekerja dengan penuh tanggungjawab, kami
                        menempatkan kepentingan dan kepuasan klien sebagai prioritas yang utama.<br><br>
                        Patung dan elemen estetik karya kami sudah banyak terpasang di berbagai tempat di hampir semua
                        wilayah Indonesia.
                    </p>
                </div>

            </div>
        </div>
    </div>

    <div class="klien-section py-5 bg-white" id="klienid">
        <div class="container text-center">
            <h2 class="mb-5" style="font-weight: bold; font-family: sans-serif; color: #333; font-size: 2.5rem;">Klien
            </h2>
            <div class="row g-5 align-items-center justify-content-center">

                <div class="col-6 col-md-4">
                    <div class="klien-item">
                        <img src="{{ asset('asset/img/logo-museum.png') }}" alt="Museum Nasional"
                            class="img-fluid logo-klien mb-3">
                        <p class="text-muted small">Museum Nasional</p>
                    </div>
                </div>

                <div class="col-6 col-md-4">
                    <div class="klien-item">
                        <img src="{{ asset('asset/img/logo-adaro.png') }}" alt="PT Adaro Energy Indonesia"
                            class="img-fluid logo-klien mb-3">
                        <p class="text-muted small">PT. Adaro Energy Indonesia</p>
                    </div>
                </div>

                <div class="col-6 col-md-4">
                    <div class="klien-item">
                        <img src="{{ asset('asset/img/logo-toa.png') }}" alt="TOA Galva Indonesia"
                            class="img-fluid logo-klien mb-3">
                        <p class="text-muted small">TOA Galva Indonesia</p>
                    </div>
                </div>

                <div class="col-6 col-md-4">
                    <div class="klien-item">
                        <img src="{{ asset('asset/img/logo-komatsu.png') }}" alt="PT Komatsu Indonesia"
                            class="img-fluid logo-klien mb-3">
                        <p class="text-muted small">PT. Komatsu Indonesia</p>
                    </div>
                </div>

                <div class="col-6 col-md-4">
                    <div class="klien-item">
                        <img src="{{ asset('asset/img/logo-rri.png') }}" alt="Radio Republik Indonesia"
                            class="img-fluid logo-klien mb-3">
                        <p class="text-muted small">Radio Republik Indonesia</p>
                    </div>
                </div>

                <div class="col-6 col-md-4">
                    <div class="klien-item">
                        <img src="{{ asset('asset/img/logo-pp.png') }}" alt="PT Pembangunan Perumahan"
                            class="img-fluid logo-klien mb-3">
                        <p class="text-muted small">PT. Pembangunan Perumahan</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="nilai-section py-5 bg-white" id="nilaiid">
        <div class="container text-center">
            <h2 class="mb-2" style="font-weight: bold; font-family: sans-serif; color: #333; font-size: 2.5rem;">
                Nilai-Nilai</h2>
            <p class="text-muted mb-5" style="font-size: 1.1rem;">Nilai-nilai yang kami kembangkan di internal
                perusahaan.</p>
            <div class="row justify-content-center g-4 mt-2">

                <div class="col-md-4 px-4 mb-4 mb-md-0">
                    <div class="nilai-item">
                        <h4 class="nilai-title mb-4">Standar Kualitas<br>Tertinggi</h4>
                        <p class="nilai-text">
                            Kami memaksimalkan semua sumberdaya untuk menciptakan hasil akhir patung dengan kualitas
                            tertinggi.
                        </p>
                    </div>
                </div>

                <div class="col-md-4 px-4 mb-4 mb-md-0">
                    <div class="nilai-item">
                        <h4 class="nilai-title mb-4">Personal dan<br>Unik</h4>
                        <p class="nilai-text">
                            Setiap patung custom yang kami buat adalah karya personal yang memiliki ciri khas dan
                            representasi keunikan dari pemesan.
                        </p>
                    </div>
                </div>

                <div class="col-md-4 px-4">
                    <div class="nilai-item">
                        <h4 class="nilai-title mb-4">Kepuasan<br>Pelanggan</h4>
                        <p class="nilai-text">
                            Review 5 bintang adalah pencapaian yang harus kami dapatkan sebagai representasi kepuasan
                            pelanggan.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="lokasi-about">
        <div class="d-flex gap-3 justify-content-center mt-3">
            <a href="https://maps.google.com/?q=Lanmak+Studio+Yogyakarta" target="_blank" class="btn-lokasi"
                style="color: rgb(255, 255, 255)">
                Kunjungi Lokasi Kami
            </a>

            <a href="https://wa.me/6281804156857?text=Halo%20Lanmak%20Studio,%20saya%20ingin%20konsultasi%20mengenai%20pembuatan%20patung."
                target="_blank" class="btn-lokasi" style="color: rgb(255, 255, 255)">
                Konsultasi Patung
            </a>
        </div>
    </div>

    <footer>
        <div>Copyright © 2026 Pengrajin Patung Lanmak Studio
            |<br />
            Powered by Patung Jogja
        </div>
    </footer>
</body>
</html>