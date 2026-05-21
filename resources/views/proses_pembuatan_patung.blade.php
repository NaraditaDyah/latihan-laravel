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

    <div class="home pt-5 mt-5" id="service1">
        <div class="container text-dark">
            <div class="row align-items-center justify-content-center">
                <h1 style="font-weight: bold;">Proses Pembuatan Patung Perunggu</h1>
                <p style="text-align: justify; line-height: 1.6">
                    <br>Pembuatan patung perunggu adalah proses yang menggabungkan kerja seniman dengan ahli pengecoran
                    logam yang membutuhkan fasilitas khusus dan keahlian tinggi.<br><br>
                    Satu-satunya cara untuk membuat patung dari bahan perunggu adalah menggunakan metode cor atau cetak
                    tuang yang dilakukan melalui beberapa tahapan proses. Berikut adalah langkah-langkah yang kami
                    lakukan di workshop kami:
                </p>
            </div>
        </div>
    </div>

    <div class="about pt-5 mt-5" id="tahap1">
        <div class="container text-dark">
            <div class="row align-items-center justify-content-center">

                <div class="col-md-6 px-4">
                    <h3 style="font-weight: bold;">Tahap 1 : Desain Patung</h3>
                    <p style="text-align: justify; line-height: 1.6">
                        Gambar rancangan patung yang akan menjadi acuan pembuatan model. Desain bisa langsung dari klien
                        atau hasil yang kami buat setelah diskusi dengan klien.
                    </p>
                </div>
                <div class="col-md-6 text-center">
                    <img class="patung_about1 img-fluid rounded shadow-sm" src="{{ asset('asset/img/tahap1.png') }}"
                        style="max-width: 85%; height: auto;" />
                </div>
            </div>
        </div>
    </div>

    <div class="about pt-5 mt-5" id="tahap2">
        <div class="container text-dark">
            <div class="row align-items-center justify-content-center">

                <div class="col-md-6 px-4">
                    <h3 style="font-weight: bold;">Tahap 2 : Pembuatan Model</h3>
                    <p style="text-align: justify; line-height: 1.6">
                        Kami membuat model patung dari bahan tanah liat, atau bahan lain yang lunak. Untuk patung besar,
                        biasanya menggunakan bahan gypsum.<br><br>
                        Pemahatan semua detail seperti tekstur, ukuran, dan ekspresi harus dilakukan pada tahapan ini,
                        karena menjadi reprentasi hasil akhir
                    </p>
                </div>
                <div class="col-md-6 text-center">
                    <img class="patung_about1 img-fluid rounded shadow-sm" src="{{ asset('asset/img/tahap2.png') }}"
                        style="max-width: 85%; height: auto;" />
                </div>
            </div>
        </div>
    </div>

    <div class="about pt-5 mt-5" id="tahap3">
        <div class="container text-dark">
            <div class="row align-items-center justify-content-center">

                <div class="col-md-6 px-4">
                    <h3 style="font-weight: bold;">Tahap 3 : Pembuatan Cetakan</h3>
                    <p style="text-align: justify; line-height: 1.6">
                        Setelah model selesai, langkah berikutnya adalah membuat cetakan.<br><br>
                        Kami menggunakan bahan cetakan pasir silica yang dikeaskan dengan cara menyuntikkan CO2.<br><br>
                        Kami tidak melalui proses lilin, jadi kami membuat cetakan pertama untuk mentransfer tanah liat
                        ke fiberglass resin, yang selanjutnya menjadi acuan untuk membuat cetakan pasir silika.
                    </p>
                </div>
                <div class="col-md-6 text-center">
                    <img class="patung_about1 img-fluid rounded shadow-sm" src="{{ asset('asset/img/tahap3.png') }}"
                        style="max-width: 85%; height: auto;" />
                </div>
            </div>
        </div>
    </div>

    <div class="about pt-5 mt-5" id="tahap4">
        <div class="container text-dark">
            <div class="row align-items-center justify-content-center">

                <div class="col-md-6 px-4">
                    <h3 style="font-weight: bold;">Tahap 4: Peleburan dan Penuangan / Cor Logam</h3>
                    <p style="text-align: justify; line-height: 1.6">
                        Logam Perunggu terbuat dari campuran tembaga dan timah melalui proses peleburan dalam tungku
                        pada suhu tinggi (sekitar 1.200 °C).<br><br>
                        Selanjutnya, logam cair dituangkan ke dalam cetakan pasir silika yang sudah dipersiapkan.
                    </p>
                </div>
                <div class="col-md-6 text-center">
                    <img class="patung_about1 img-fluid rounded shadow-sm" src="{{ asset('asset/img/tahap4.png') }}"
                        style="max-width: 85%; height: auto;" />
                </div>
            </div>
        </div>
    </div>

    <div class="about pt-5 mt-5" id="tahap5">
        <div class="container text-dark">
            <div class="row align-items-center justify-content-center">

                <div class="col-md-6 px-4">
                    <h3 style="font-weight: bold;">Tahap 5 : Pendinginan dan Pelepasan Cetakan</h3>
                    <p style="text-align: justify; line-height: 1.6">
                        Setelah logam mengeras, cetakan pasir dipecah untuk mengeluarkan patung perunggu yang masih
                        dalam bentuk kasar.<br><br>
                        Hasil dari proses ini potongan patung yang masih harus dirakit (apabila ukuran besar), dan
                        patung setengah jadi yang masih membutuhkan finishing (patung kecil)
                    </p>
                </div>
                <div class="col-md-6 text-center">
                    <img class="patung_about1 img-fluid rounded shadow-sm" src="{{ asset('asset/img/tahap5.png') }}"
                        style="max-width: 85%; height: auto;" />
                </div>
            </div>
        </div>
    </div>

    <div class="about pt-5 mt-5" id="tahap6">
        <div class="container text-dark">
            <div class="row align-items-center justify-content-center">

                <div class="col-md-6 px-4">
                    <h3 style="font-weight: bold;">Tahap 6 : Penyelesaian (Finishing)</h3>
                    <p style="text-align: justify; line-height: 1.6">
                        Jenis pekerjaan pada tahap ini meliputi:<br><br>
                        - Pemotongan dan Penghalusan: Sisa-sisa logam yang berlebih dipotong.<br>
                        - Penyambungan potongan bagian patung menjadi patung utuh menggunakan las.<br>
                        - Detailing : Detail patung yang masih kurang sempurna direvisi atau ditegaskan dengan alat
                        khusus.<br>
                        - Pemberian lapisan patina (oksidasi kimia) untuk pewarnaan dan melindungi permukaan.
                    </p>
                </div>
                <div class="col-md-6 text-center">
                    <img class="patung_about1 img-fluid rounded shadow-sm" src="{{ asset('asset/img/tahap6.png') }}"
                        style="max-width: 85%; height: auto;" />
                </div>
            </div>
        </div>
    </div>

    <div class="about pt-5 mt-5" id="tahap7">
        <div class="container text-dark">
            <div class="row align-items-center justify-content-center">

                <div class="col-md-6 px-4">
                    <h3 style="font-weight: bold;">Tahap 7 : Hasil Akhir, Pengiriman, Pemasangan</h3>
                    <p style="text-align: justify; line-height: 1.6">
                        Setelah melalui semua proses di atas, patung pun selesai dan siap dikirimkan, selanjutnya
                        dipasang di tempat sesuai perencanaan
                    </p>
                </div>
                <div class="col-md-6 text-center">
                    <img class="patung_about1 img-fluid rounded shadow-sm" src="{{ asset('asset/img/tahap7.png') }}"
                        style="max-width: 85%; height: auto;" />
                </div>
            </div>
        </div>
    </div>

    <div class="home pt-5 mt-5" id="proses">
        <div class="teks-tangan">
            <p style="text-align: justify; line-height: 1.6">
                Demikianlah gambaran proses pembuatan patung yang kami lakukan. Sedangkan waktu penyelesaian untuk
                membuat 1 buah patung seukuran manusia adalah sekitar 3 bulan.
            </p>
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