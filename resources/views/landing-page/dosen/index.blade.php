@extends('landing-page.app')

@section('content')
<!-- Page Title -->
<div class="page-title" data-aos="fade">
    <div class="container">
        <nav class="breadcrumbs">
            <ol>
                <li><a href="/">Home</a></li>
                <li class="current">Dosen</li>
            </ol>
        </nav>

        <h1>Dosen</h1>
    </div>
</div><!-- End Page Title -->

<section id="portfolio" class="portfolio section">
    <div class="container">
        <div class="container section-title" data-aos="fade-up">
            <h2>Dosen</h2>
        </div><!-- End Section Title -->
        <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">
            <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">
                @foreach($dosen as $data)
                <div class="col-lg-3 col-md-6 portfolio-item isotope-item filter-app">
                    <div class="card custom-card shadow-sm border-0 h-100 text-center">
                        <a href="{{ asset('gambar_pegawai/' . $data->gambar_pegawai) }}" data-gallery="portfolio-gallery-app" class="glightbox preview-link">
                            <div class="image-square rounded-top overflow-hidden">
                                <img src="{{ asset('gambar_pegawai/' . $data->gambar_pegawai) }}" alt="{{ $data->nama_pegawai }}">
                            </div>
                            <div class="card-body">
                                <h5 class="card-title mb-1 text-dark">{{ $data->nama_pegawai }}</h5>
                            </div>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>


@endsection