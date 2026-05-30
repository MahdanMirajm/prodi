@extends('landing-page.app')

@section('content')

<!-- Hero Section -->
<section id="hero" class="hero section">

  <div id="hero-carousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">

    <div class="carousel-item active">
      <img src="{{ asset('asset/img/slider-1.png')}}" alt="">
    </div><!-- End Carousel Item -->

    <div class="carousel-item">
      <img src="{{ asset('asset/img/slider-2.png')}}" alt="">
    </div><!-- End Carousel Item -->

    <div class="carousel-item">
      <img src="{{ asset('asset/img/slider-3.png')}}" alt="">
    </div><!-- End Carousel Item -->

    <a class="carousel-control-prev" href="#hero-carousel" role="button" data-bs-slide="prev">
      <span class="carousel-control-prev-icon bi bi-chevron-left" aria-hidden="true"></span>
    </a>

    <a class="carousel-control-next" href="#hero-carousel" role="button" data-bs-slide="next">
      <span class="carousel-control-next-icon bi bi-chevron-right" aria-hidden="true"></span>
    </a>

  </div>

  <div class="featured container">

    <div class="row gy-4">

      <div class="col-lg-4 d-flex" data-aos="fade-up" data-aos-delay="100">
        <div class="featured-item position-relative">
          <div class="icon"><i class="bi bi-bounding-box-circles icon"></i></div>
          <h4><a href="#" class="stretched-link">Akreditasi</a></h4>
          <p>Pelajari lebih lanjut tentang pencapaian akreditasi Program Studi Pengelolaan Lingkungan</p>
        </div>
      </div><!-- End Featured Item -->

      <div class="col-lg-4 d-flex" data-aos="fade-up" data-aos-delay="200">
        <div class="featured-item position-relative">
          <div class="icon"><i class="bi bi-box icon"></i></div>
          <h4><a href="{{ route('tracer-studi.index') }}" class="stretched-link">Tracer Studi</a></h4>
          <p>Dapatkan informasi tentang tracer studi untuk menunjang aktivitas akademikmu</p>
        </div>
      </div><!-- End Featured Item -->

      <div class="col-lg-4 d-flex" data-aos="fade-up" data-aos-delay="300">
        <div class="featured-item position-relative">
          <div class="icon"><i class="bi bi-broadcast icon"></i></div>
          <h4><a href="#" class="stretched-link">Informasi Beasiswa</a></h4>
          <p>Temukan peluang beasiswa menarik untuk Tahun Ajaran 2025/2026 dan raih impianmu!</p>
        </div>
      </div><!-- End Featured Item -->

    </div>

  </div>

</section><!-- /Hero Section -->

<!-- About Section -->
<section id="about" class="section about">

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row gy-4">
      <div class="col-lg-6 order-1 order-lg-2">
        <img src="asset/img/about.jpg" class="img-fluid" alt="">
      </div>
      <div class="col-lg-6 order-2 order-lg-1 content">
        <h3>10 Alasan Mengapa Masuk <br> Pengelolaan Lingkungan</h3>
        <div class="underline"></div>
        <!-- <p class="fst-italic">
          Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore
          magna aliqua.
        </p> -->
        <ul>
          <li><i class="bi bi-check2-all"></i> <span><b>Kombinasi Ilmu Teori dan Praktik.</b><br> <p class="fs-6">Kurikulum dirancang seimbang antara kelas teori, praktik lapangan, dan penelitian.</p></span></li>
          <li><i class="bi bi-check2-all"></i> <span><b>Kesempatan Riset Lapangan yang Luas.</b><br> <p class="fs-6">Anda akan melakukan studi langsung di berbagai ekosistem seperti sungai, hutan, pesisir, dan kawasan industri.</p></span></li>
          <li><i class="bi bi-check2-all"></i> <span><b>Dosen Profesional dan Berpengalaman.</b><br> <p class="fs-6">Belajar langsung dari akademisi dan praktisi yang aktif dalam proyek lingkungan tingkat nasional maupun internasional.</p></span></li>
          <li><i class="bi bi-check2-all"></i> <span><b>Fasilitas Laboratorium dan Peralatan Modern.</b><br> <p class="fs-6">Didukung laboratorium lingkungan, laboratorium biologi, serta peralatan pemantauan kualitas air dan udara.</p></span></li>
          <li><i class="bi bi-check2-all"></i> <span><b>Jejaring Kerja Sama yang Luas.</b><br> <p class="fs-6">Program studi memiliki kemitraan dengan berbagai instansi, termasuk lembaga pemerintahan dan perusahaan swasta.</p></span></li>
          <li><i class="bi bi-check2-all"></i> <span><b>Peluang Karir Beragam dan Menjanjikan.</b><br> <p class="fs-6">Lulusan bekerja sebagai environmental officer, konsultan lingkungan, analis AMDAL, peneliti, atau melanjutkan studi S2.</p></span></li>
          <li><i class="bi bi-check2-all"></i> <span><b>Lulusan Dibutuhkan di Banyak Sektor.</b><br> <p class="fs-6">Pemerintah, industri, LSM, hingga lembaga internasional membutuhkan ahli lingkungan.</p></span></li>
          <li><i class="bi bi-check2-all"></i> <span><b>Relevan dengan Isu Global.</b><br> <p class="fs-6">Krisis iklim, polusi, dan degradasi lingkungan adalah tantangan dunia. Program ini membekali Anda untuk menjadi bagian dari solusi.</p></span></li>
          <li><i class="bi bi-check2-all"></i> <span><b>Menumbuhkan Kepedulian dan Jiwa Kepemimpinan Hijau.</b><br> <p class="fs-6">Tidak hanya menjadi ahli, Anda juga dilatih untuk menjadi pemimpin yang peduli dan bertanggung jawab terhadap lingkungan.</p></span></li>
          <li><i class="bi bi-check2-all"></i> <span><b>Kontribusi Nyata untuk Pembangunan Berkelanjutan.</b><br> <p class="fs-6">Setiap ilmu yang Anda pelajari akan langsung berdampak pada keberlangsungan lingkungan hidup dan generasi mendatang.</p></span></li>
        </ul>
        <!-- <p>
          Ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate
          velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident
        </p> -->
      </div>
    </div>

  </div>

</section><!-- /About Section -->

<!-- Clients Section -->
<section id="clients" class="section clients">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Kerjasama</h2>
    <!-- <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit. Quisquam quos quisquam cupiditate. Et nemo qui impedit suscipit alias ea. Quia fugiat sit in iste officiis commodi quidem hic quas</p> -->
  </div><!-- End Section Title -->

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="swiper init-swiper">
      <script type="application/json" class="swiper-config">
        {
          "loop": true,
          "speed": 600,
          "autoplay": {
            "delay": 5000
          },
          "slidesPerView": "auto",
          "pagination": {
            "el": ".swiper-pagination",
            "type": "bullets",
            "clickable": true
          },
          "breakpoints": {
            "320": {
              "slidesPerView": 2,
              "spaceBetween": 40
            },
            "480": {
              "slidesPerView": 3,
              "spaceBetween": 60
            },
            "640": {
              "slidesPerView": 4,
              "spaceBetween": 80
            },
            "992": {
              "slidesPerView": 6,
              "spaceBetween": 120
            }
          }
        }
      </script>
      <div class="swiper-wrapper align-items-center">
        <div class="swiper-slide"><img src="asset/img/clients/client-1.png" class="img-fluid" alt=""></div>
        <div class="swiper-slide"><img src="asset/img/clients/client-2.png" class="img-fluid" alt=""></div>
        <div class="swiper-slide"><img src="asset/img/clients/client-3.png" class="img-fluid" alt=""></div>
        <div class="swiper-slide"><img src="asset/img/clients/client-4.png" class="img-fluid" alt=""></div>
        <div class="swiper-slide"><img src="asset/img/clients/client-5.png" class="img-fluid" alt=""></div>
        <div class="swiper-slide"><img src="asset/img/clients/client-6.png" class="img-fluid" alt=""></div>
        <div class="swiper-slide"><img src="asset/img/clients/client-7.png" class="img-fluid" alt=""></div>
        <div class="swiper-slide"><img src="asset/img/clients/client-8.png" class="img-fluid" alt=""></div>
      </div>
      <div class="swiper-pagination"></div>
    </div>

  </div>

</section><!-- /Clients Section -->

@endsection