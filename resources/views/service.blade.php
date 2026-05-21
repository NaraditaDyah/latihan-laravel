<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Lanmak Patung - Service</title>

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
                <h1 style="font-weight: bold;">Jasa Pembuatan Patung Custom</h1>
                <img class="service1" src="{{ asset('asset/img/service1.png') }}" />
                <p style="text-align: justify; line-height: 1.6">
                    <br>Apakah Anda mencari jasa pembuatan patung ? tidak perlu kemana-mana, anda sudah menemukan
                    pengrajin patung terbaik! Tim pematung terampil kami dapat mengubah keinginan Anda menjadi
                    karya seni yang menakjubkan. Baca terus untuk mengetahui lebih lanjut tentang bagaimana kami dapat
                    mewujudkan impian Anda.
                </p>
            </div>
        </div>
    </div>

    <div class="about pt-2 mt-2" id="service2">
        <div class="container text-dark">
            <div class="row align-items-center justify-content-center">
                <h3 style="font-weight: bold;">Wujudkan patung Impian Anda: Dapatkan Patung Custom Hari Ini!</h3>
                <p style="text-align: justify; line-height: 1.6">
                    Apakah Anda seorang pemilik bisnis yang ingin memperkenalkan bisnis Anda atau individu yang
                    ingin menambahkan sentuhan pribadi ke rumah Anda, patung  custom kami adalah pilihan yang
                    sempurna. Patung kami terbuat dari bahan berkualitas tinggi dan dirancang untuk bertahan lama.
                    Plus, dengan tim pematung berpengalaman kami, tidak ada patung yang tidak dapat kami buat. <br><br>
                    Dari patung potret realis hingga desain abstrak, dapat kami tangani. Dan, dengan layanan
                    pembuatan patung custom kami, Anda dapat terlibat di setiap langkahnya. Kami akan bekerja sama
                    dengan Anda untuk membuat desain yang menangkap kepribadian dan gaya Anda dengan sempurna. Plus,
                    kami akan memastikan bahwa produk akhir melebihi harapan Anda.
                </p>
            </div>
        </div>
    </div>
    </div>

    <div class="about pt-2 mt-2" id="service2">
        <div class="container text-dark">
            <div class="row align-items-center justify-content-center">
                <h3 style="font-weight: bold;">Bebaskan Imajinasi Anda dengan Layanan jasa pembuatan Patung
                    Kami!</h3>
                <p style="text-align: justify; line-height: 1.6">
                    Di layanan patung kami, kami percaya bahwa setiap orang harus memiliki kesempatan untuk
                    mengekspresikan kreativitasnya. Itu sebabnya kami menawarkan berbagai opsi penyesuaian untuk
                    memenuhi selera apa pun. Apakah Anda sedang ingin membuat patung tokoh favorit Anda atau kreasi
                    abstrak yang unik, kami siap membantu Anda. <br><br>
                    Tim pematung kami memiliki pengalaman bertahun-tahun di industri ini dan bersemangat untuk
                    mewujudkan ide Anda. Kami hanya menggunakan bahan dan teknik berkualitas tinggi untuk memastikan
                    bahwa setiap patung yang kami buat adalah mahakarya sejati. Selain itu, dengan harga kompetitif
                    kami, Anda bisa mendapatkan patung custom yang menakjubkan tanpa menguras kantong.
                </p>
            </div>
        </div>
    </div>

    <div class="about pt-2 mt-2" id="service2">
        <div class="container text-dark">
            <div class="row align-items-center justify-content-center">
                <h3 style="font-weight: bold;">Harga Patung Custom</h3>
                <p style="text-align: justify; line-height: 1.6">
                    Untuk mengetahui harga patung custom, anda bisa mempelajarinya melalui panduan mengenai biaya
                    pembuatan patung.<br><br>
                    Jadi tunggu apa lagi? Jika Anda siap mewujudkan patung impian Anda, hubungi kami hari ini untuk
                    memulai pembuatan patung custom Anda. Dengan tim pengrajin terampil kami dan komitmen terhadap
                    kualitas, Anda dapat yakin bahwa Anda akan menerima karya seni yang akan Anda hargai selama
                    bertahun-tahun yang akan datang.</p>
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