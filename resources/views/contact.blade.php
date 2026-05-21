<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Lanmak Patung - Contact</title>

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

    <div class="home pt-5 mt-5" id="contact1">
        <div class="container text-dark">
            <div class="row align-items-center justify-content-center">
                <h1 style="font-weight: bold;"><br>Kontak Perusahaan Jasa Patung<br></h1>
                <h3 style="font-weight: bold;">LANMAK STUDIO<br><br></h3>

            </div>
        </div>
    </div>

    <div class="kontak py-5 bg-light" id="kontakid">
        <div class="container">
            <div class="row g-5">
                <div class="col-md-6">
                    <h5 style="font-weight: bold;" class="mb-4 text-dark text-center">Tinggalkan Pesan</h5>
                    <p style="text-align: justify; line-height: 1.6">
                        <br>Sampaikan pada kami detail patung yang anda inginkan. Kami akan menghubungi anda secepatnya.
                    </p>
                    <div id="notif-sukses" class="alert d-none text-center fw-bold mb-3 shadow-sm rounded"
                        style="background-color: rgba(231, 111, 81, 0.1); color: #E76F51; border: 1px solid #E76F51;">
                        ✓ Terimakasih Atas Pesan Yang Anda Kirim
                    </div>

                    <form id="form-saran" action="/api/kirim-pesan" method="POST"
                        class="p-4 bg-white rounded shadow-sm">
                        @csrf
                        <div class="mb-3 text-start">
                            <label for="nama" class="form-label fw-semibold text-secondary">Nama</label>
                            <input type="text" class="form-control" id="nama" name="nama"
                                placeholder="Masukkan Nama Anda" required>
                        </div>
                        <div class="mb-3 text-start">
                            <label for="email" class="form-label fw-semibold text-secondary">Alamat Email</label>
                            <input type="email" class="form-control" id="email" name="email"
                                placeholder="nama@email.com" required>
                        </div>
                        <div class="mb-3 text-start">
                            <label for="pesan" class="form-label fw-semibold text-secondary">Pesan</label>
                            <textarea class="form-control" id="pesan" name="pesan" rows="8"
                                placeholder="Tuliskan Pesan Anda Disini..." required></textarea>
                        </div>
                        <button type="submit" class="btn text-white w-100 fw-bold"
                            style="background-color: #E76F51;">Kirim Pesan</button>
                    </form>
                </div>

                <div class="col-md-6 text-start d-flex flex-column justify-content-center">
                    <h5 style="font-weight: bold;" class="mb-4 text-dark text-center">Kontak Resmi</h5>
                    <ul class="list-group list-group-flush rounded shadow-sm bg-white p-3">
                        <li class="list-group-item py-3">
                            <strong class="text-dark">Telp / WhatsApp:</strong> <br>
                            <span class="text-secondary">0818 0415 6857</span>
                        </li>
                        <li class="list-group-item py-3">
                            <strong class="text-dark">Email:</strong> <br>
                            <span class="text-secondary">lanmakstudio@gmail.com</span>
                        </li>
                        <li class="list-group-item py-3">
                            <strong class="text-dark">Alamat Studio:</strong> <br>
                            <span class="text-secondary">Jalan Donotirto, RT 07, Donotirto, Bangunjiwo, Kasihan, Bantul,
                                Yogyakarta 55184</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="lokasi-about py-4 bg-white">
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

    <script>
        document.getElementById('form-saran').addEventListener('submit', function (e) {
            e.preventDefault();
            const form = this;
            const formData = new FormData(form);
            const notif = document.getElementById('notif-sukses');

            fetch('/api/kirim-pesan', {
                method: 'POST',
                body: formData,
                headers: {
                    // Mengirimkan token keamanan CSRF agar tidak di-block Laravel
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
                .then(response => response.text())
                .then(data => {
                    if (data.trim() === 'success') {
                        notif.classList.remove('d-none');
                        form.reset();
                        setTimeout(() => { notif.classList.add('d-none'); }, 2000);
                    } else {
                        alert('Terjadi kesalahan sistem.');
                    }
                });
        });
    </script>
</body>
</html>