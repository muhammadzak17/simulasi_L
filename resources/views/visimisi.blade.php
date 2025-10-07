<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <title>Visi & Misi SMKN 4 Tasikmalaya</title>
  <style>
    /* ====== BASE STYLES ====== */
    body {
      background-color: #f8f9fa;
      font-family: Arial, sans-serif;
    }

    .header-title {
      border-bottom: 3px solid #0d6efd;
      padding-bottom: 0.25rem;
    }

    .card {
      margin-bottom: 1.5rem;
    }

    .misi-list p {
      text-align: left;
      margin-bottom: 0.5rem;
    }

    /* ====== ANIMATION ====== */
    .fade-slide-up {
      opacity: 0;
      transform: translateY(20px);
      animation: fadeSlideUp 0.8s ease-out forwards;
    }

    .fade-delay-1 { animation-delay: 0.2s; }
    .fade-delay-2 { animation-delay: 0.4s; }

    @keyframes fadeSlideUp {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* ====== BUTTON ====== */
    .btn-outline-primary:hover {
      background-color: #0d6efd;
      color: #fff;
    }
  </style>
</head>
<body>
  <!-- HEADER / ALERT -->
  <div class="alert alert-dark fade-slide-up fade-delay-1" role="alert">
    <div class="row align-items-center">
      <div class="col-md-4 text-start">
  <a href="/profil" class="btn btn-outline-primary">← Kembali</a>
      </div>
      <div class="col-md-8 text-center">
        <h3 class="fw-bold text-primary header-title">VISI & MISI SMKN 4 Tasikmalaya</h3>
      </div>
    </div>
  </div>

  <!-- MAIN CONTENT -->
  <div class="container fade-slide-up fade-delay-2">
    <!-- VISI -->
    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0">VISI :</h5>
      </div>
      <div class="card-body text-center">
        <h6 class="card-title fw-bold">
          Terwujudnya Lulusan yang Cerdas, Aktif, Kompetitif, Adaptif, dan Produktif Berlandaskan Iman dan Takwa
        </h6>
        <p class="card-text fst-italic">(CAKAP BERIMTAK)</p>
      </div>
    </div>

    <!-- MISI -->
    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0">MISI :</h5>
      </div>
      <div class="card-body misi-list">
        <p>1. Menyiapkan Sumber Daya Manusia yang cerdas dan kompeten baik hardskill maupun softskill.</p>
        <p>2. Meningkatkan dan mengembangkan aktivitas serta kreativitas seluruh warga sekolah dalam berbagai kegiatan positif.</p>
        <p>3. Mewujudkan manajemen pengelolaan yang efektif, efisien, transparan, akuntabel dan layanan prima.</p>
        <p>4. Menumbuhkan dan mengembangkan potensi dan kemampuan Sumber Daya Manusia yang berdaya saing tinggi melalui berbagai kegiatan akademik maupun non-akademik.</p>
        <p>5. Menyelenggarakan berbagai program kegiatan dalam upaya meningkatkan Sumber Daya Manusia yang mampu menyesuaikan dengan perkembangan.</p>
        <p>6. Mengembangkan sarana prasarana dan lingkungan sekolah yang menyenangkan sebagai wadah menumbuhkembangkan daya kreasi dan inovasi untuk menghasilkan produk teknologi tepat guna.</p>
        <p>7. Membangun jiwa wirausaha yang handal melalui pembelajaran Teaching Factory (TEFA) dan Kelas Industri.</p>
        <p>8. Menjalin dan mengembangkan kemitraan dengan Industri dan Dunia Kerja (IDUKA) serta lembaga lainnya yang relevan.</p>
        <p>9. Menanamkan dan membudayakan sikap dan perilaku yang baik pada aktivitas di sekolah maupun dalam kehidupan sehari-hari.</p>
      </div>
    </div>
  </div>

  <script src="./vendor/bs/bs.bundle.min.js"></script>
</body>
</html>
