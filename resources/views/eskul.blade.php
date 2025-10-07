<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <title>Website SMKN4 Profil SMKN</title>
</head>
<body>
    <style>
    /* Warna utama biru */
    .bg-blue {
      background-color: #2b31f0;
    }
    .text-white {
      color: white;
    }
    /* Judul section dengan garis bawah biru */
    .judul {
      border-bottom: 3px solid #227ad8;
      padding-bottom: 8px;
      text-align: center;
      margin-top: 1.5rem;
      margin-bottom: 1.5rem;
    }
    /* Card margin */
    .card {
      margin-bottom: 1.5rem;
    }
    /* Hover untuk tombol nav */
    .nav-link:hover {
      text-decoration: underline;
    }
    /* Footer styling */
    .footer {
      margin-top: 3rem;
      padding: 2rem 1rem;
      border-radius: 8px;
    }
  </style>
  <div class="container-fluid px-3">

    <!-- NAVBAR -->
    <nav class="d-flex justify-content-between align-items-center mt-1 mb-3 bg-blue p-2 rounded sticky-top">
      <img src="Logo_SMK_Negeri_4_Tasikmalaya.png" alt="Logo SMKN 4" width="45" height="50" />
      <ul class="nav">
        <li class="nav-item">
          <a class="nav-link text-white" href="/home">Beranda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active text-white" href="/profil">Profil</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white" href="/galeri">Galeri</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white" href="/eskul">Ekstrakurikuler</a>
        </li>
      </ul>
    </nav>
    <!-- AKHIR NAVBAR -->

    <!-- JUDUL SECTION -->
    <h2 class="judul">Ekstrakurikuler</h2>

    <!-- KARTU EKSTRAKURIKULER -->
    <div class="row  justify-content-center">
      @foreach ($data as $d)
      <div class="col">
      <div class="card">

        <img class="img-fluid" src="{{ $d->gambar }}" alt=""/>
        <h3 class="card-title">{{ $d->nama_eskul }}</h3>
    </div>
        
      </div>
      @endforeach
    </div>
    <!-- FOOTER -->
    <footer
      class="text-white mt-5"
      style="background: #0d6efd;"
      data-aos="fade-up"
    >
      <div class="container py-4">
        <div class="row g-3">
          <div class="col-md-3">
            <h6 class="fw-semibold mb-1">Alamat Sekolah</h6>
            <small
              >Jl. Depok, Sukamenak, Kec. Purbaratu, Kab. Tasikmalaya<br />Jawa
              Barat 46196</small
            >
          </div>

          <div class="col-md-3">
            <h6 class="fw-semibold mb-1">Lokasi</h6>
            <iframe
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.2131636317513!2d108.25189907357232!3d-7.329939972086937!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f59eeb6bda36f%3A0xa9e724a275da6c2d!2sSMK%20Negeri%204%20Tasikmalaya!5e0!3m2!1sid!2sid!4v1755587900137!5m2!1sid!2sid"
              width="100%"
              height="110"
              style="border: 0"
              loading="lazy"
            ></iframe>
          </div>

          <div class="col-md-3">
            <h6 class="fw-semibold mb-1">Info Kontak</h6>
            <small
              >Email: info@smkn4-tsm.sch.id<br />Telepon: (0265) XXXX</small
            >
          </div>

          <div class="col-md-3">
            <h6 class="fw-semibold mb-1">Media Sosial</h6>
            <ul class="navbar-nav flex-row gap-2">
              <li class="nav-item">
                <a
                  href="https://www.youtube.com/@smkn4tasikmalayamediaoffic704"
                  class="nav-link p-0"
                >
                  <img
                    width="48"
                    height="48"
                    src="https://img.icons8.com/color/48/youtube-play.png"
                    alt="youtube"
                  />
                </a>
              </li>
              <li class="nav-item">
                <a href="https://www.instagram.com/" class="nav-link p-0">
                  <img
                    width="50"
                    height="50"
                    src="https://img.icons8.com/fluency/50/instagram-new.png"
                    alt="instagram"
                  />
                </a>
              </li>
            </ul>
          </div>
        </div>

        <hr class="border-light my-3" />
        <div class="text-center small">
          &copy; 2025 SMKN 4 Tasikmalaya • All rights reserved
        </div>
      </div>
    </footer>

  </div>

  <!-- Bootstrap JS -->
  <script src="./vendor/bs/bs.bundle.min.js"></script>
  <!-- AOS JS -->
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init({
      duration: 800,
      easing: 'ease-in-out',
      once: true, // Animasi cuma sekali saja saat scroll ke bawah
    });
  </script>
</body>
</html>
