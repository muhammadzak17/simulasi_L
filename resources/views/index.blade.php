<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <title>Website Resmi SMKN 4 Tasikmalaya</title>
     </head>
  <body>
    <body>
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
 
    <div class="container-fluid">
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
      <!-- END NAVBAR -->

      <!-- BERITA -->
      <div class="row fade-in fade-in-delay-1">
        <div class="col-12">
          <div class="text-center mb-4">
            <h2>BERITA</h2>
          </div>
          <div class="row justify-content-center">
            <div class="col-md-4 mb-3 d-flex justify-content-center">
              <div class="card shadow" style="width: 18rem;">
            <img width="100" height="100" src="https://img.icons8.com/ios-filled/100/literature.png" alt="literature"/>
                <div class="card-body">
                  <p class="card-text">
                    Some quick example text to build on the card title and make
                    up the bulk of the card’s content.
                  </p>
                </div>
              </div>
            </div>
            <div class="col-md-4 mb-3 d-flex justify-content-center">
              <div class="card shadow" style="width: 18rem;">
                <img
                  width="100"
                  height="100"
                  src="https://img.icons8.com/emoji/100/graduation-cap-emoji.png"
                  alt="graduation-cap-emoji"
                  class="mx-auto mt-3"
                />
                <div class="card-body">
                  <p class="card-text">
                    Some quick example text to build on the card title and make
                    up the bulk of the card’s content.
                  </p>
                </div>
              </div>
            </div>
            <div class="col-md-4 mb-3 d-flex justify-content-center">
              <div class="card shadow" style="width: 18rem;">
                <img width="100" height="100" src="https://img.icons8.com/ios-filled/100/task-completed.png" alt="task-completed"/>
                <div class="card-body">
                  <p class="card-text">
                    Some quick example text to build on the card title and make
                    up the bulk of the card’s content.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- END BERITA -->

      <!-- GALERI -->
      <div class="row mt-5 fade-in fade-in-delay-2">
        <div class="col-12 text-center mb-4">
          <h2>Galeri</h2>
        </div>
        <div class="row">
          <div class="col-md-3 mb-3">
            <div class="card h-100 shadow">
              <img
                src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSYw1x2DS8oly5buquP-_npiNkfvVpKSCH9vQ&s"
                class="card-img-top"
                alt="Galeri 1"
              />
            </div>
          </div>
          <div class="col-md-3 mb-3">
            <div class="card h-100 shadow">
              <img
                src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRm_70eHMEI5Qh1bbVGhBAWhEK_ohfHcGFyIQ&s"
                class="card-img-top"
                alt="Galeri 2"
              />
            </div>
          </div>
          <div class="col-md-3 mb-3">
            <div class="card h-100 shadow">
              <img
                src="https://static.promediateknologi.id/crop/0x0:0x0/750x500/webp/photo/p1/742/2024/10/10/sean-oulashin-KMn4VEeEPR8-unsplash-150843143.jpg"
                class="card-img-top"
                alt="Galeri 3"
              />
            </div>
          </div>
          <div class="col-md-3 mb-3">
            <div class="card h-100 shadow">
              <img
                src="https://png.pngtree.com/thumb_back/fh260/background/20241114/pngtree-tranquil-sunset-scene-at-the-beach-with-waves-surging-over-sand-image_16594911.jpg"
                class="card-img-top"
                alt="Galeri 4"
              />
            </div>
          </div>
          <div class="col-12 text-center">
            <a href="galeri.html" class="btn btn-primary mt-3">Lihat lebih banyak</a>
          </div>
        </div>
      </div>
      <!-- END GALERI -->

      <!-- STATISTIK -->
      <div class="row mt-5 fade-in fade-in-delay-3">
        <div class="col-12 text-center mb-4">
          <h2>Data Statistik</h2>
        </div>
        <div class="col-md-3 mb-3">
          <div class="card text-center shadow">
            <div class="card-body">
              <p>Siswa</p>
              <h1>100</h1>
            </div>
          </div>
        </div>
        <div class="col-md-3 mb-3">
          <div class="card text-center shadow">
            <div class="card-body">
              <p>Guru</p>
              <h1>10</h1>
            </div>
          </div>
        </div>
        <div class="col-md-3 mb-3">
          <div class="card text-center shadow">
            <div class="card-body">
              <p>Rombel</p>
              <h1>100</h1>
            </div>
          </div>
        </div>
        <div class="col-md-3 mb-3">
          <div class="card text-center shadow">
            <div class="card-body">
              <p>Link Eksternal</p>
              <h1>100</h1>
            </div>
          </div>
        </div>
      </div>
      <!-- END STATISTIK -->
<div class="col-12 text-center mb-4">
          <h2 class="judul">Kompetensi Keahlian</h2>
        </div>
      <div class="row text-center">
        
        <div class="col-6 col-md-4" data-aos="fade-up" data-aos-delay="500">     
        <div class="p-3 mb-2 bg-success text-white">
          <div class="card-body">
            <h5>PPLG</h5>
            </div>
          </div>
      </div>
      <div class="col-6 col-md-4" data-aos="fade-up" data-aos-delay="500">     
        <div class="p-3 mb-2 bg-primary text-white">
          <div class="card-body">
            <h5>TJKT</h5>
            </div>
          </div>
      </div>
      <div class="col-6 col-md-4" data-aos="fade-up" data-aos-delay="500">     
        <div class="p-3 mb-2 bg-danger text-white">
          <div class="card-body">
            <h5>TBSM</h5>
            </div>
          </div>
      </div>
      
     
      <div class="row text-center">
    <div class="col-6 col-md-6" data-aos="fade-up" data-aos-delay="500">     
        <div class="p-3 mb-2 bg-warning text-white">
          <div class="card-body">
            <h5>DKV</h5>
            </div>
          </div>
      </div>
      <div class="col-6 col-md-6" data-aos="fade-up" data-aos-delay="500">     
        <div class="p-3 mb-2 bg-secondary text-white">
          <div class="card-body">
            <h5>TOI</h5>
            </div>
          </div>
      </div>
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
      <!-- END FOOTER -->
    </div>

    <script src="./vendor/bs/bs.bundle.min.js"></script>
  </body>
</html>
