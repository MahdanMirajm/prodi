<div class="topbar d-flex align-items-center dark-background">
    <div class="container d-flex justify-content-center justify-content-md-between">
        <div class="contact-info d-flex align-items-center">
            <i class="bi bi-envelope d-flex align-items-center"><a href="mailto:prodipl@politanisamarinda.ac.id">prodipl@politanisamarinda.ac.id</a></i>
            <!-- <i class="bi bi-phone d-flex align-items-center ms-4"><span>+1 234 567 890</span></i> -->
        </div>
        <div class="social-links d-none d-md-flex align-items-center">
            <!-- <a href="#" class="twitter"><i class="bi bi-twitter-x"></i></a>
            <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
            <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
            <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a> -->
        </div>
    </div>
</div><!-- End Top Bar -->

<div class="branding">
    <div class="container position-relative d-flex align-items-center justify-content-between">
        <a href="/" class="logo d-flex align-items-center">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <img src="{{ asset('asset/img/LogoPL.png')}}" alt="Logo Penglolaan Lingkungan">
        <h1 class="sitename">Pengelolaan Lingkungan<br></h1>
        </a>

        <nav id="navmenu" class="navmenu">
            <ul>
                <li class="dropdown"><a href="#"><span>Profil</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                <ul>
                    <li><a href="{{ route('profil.index') }}">Profil</a></li>
                    <li><a href="{{ route('visi-misi.index') }}">Visi & Misi</a></li>
                    <li><a href="{{ route('struktur-organisasi.index') }}">Struktur Organisasi</a></li>
                    <li><a href="{{ route('dosen.index') }}">Dosen</a></li>
                    <li><a href="{{ route('admin-dan-plp.index') }}">Admin & PLP</a></li>
                    <li><a href="https://geomatika.politanisamarinda.ac.id/wp-content/uploads/2021/07/Sertifikat-Akreditasi-Politani.pdf">Akreditasi</a></li>
                    <li class="dropdown"><a href="#"><span>Fasilitas</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                        <ul>
                            <li><a href="#">Lab K3 dan Kesehatan Lingkungan</a></li>
                            <li><a href="#">Lab Kualitas Udara dan Cuaca</a></li>
                            <li><a href="#">Lab Tanah dan Air</a></li>
                            <li><a href="#">Lab Konservasi Hutan</a></li>
                            <li><a href="#">Lab Kimia Analitik</a></li>
                            <li><a href="#">Lab Komputer</a></li>
                            <li><a href="#">Arboretum</a></li>
                        </ul>
                    </li>
                </ul>
                </li>
                <li class="dropdown"><a href="#"><span>Akademik</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                <ul>
                    <li><a href="https://politanisamarinda.ac.id/files-download/akademik" target="_blank">Unduhan Akademik</a></li>
                    <li><a href="{{ route('tracer-studi.index') }}">Tracer Studi</a></li>
                    <li class="dropdown"><a href="#"><span>Informasi Beasiswa</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                        <ul>
                            <li><a href="https://beasiswa.kaltimprov.go.id/">Beasiswa Kaltim</a></li>
                            <li><a href="https://pendidikan.gratispol.kaltimprov.go.id/">Beasiswa Kaltim Gratispol</a></li>
                        </ul>
                    </li>
                </ul>
                </li>
                <li class="dropdown"><a href="#"><span>Aktivitas</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                    <ul>
                        <li><a href="#">Publikasi Dosen</a></li>
                        <li><a href="#">Praktek Mahasiswa</a></li>
                    </ul>
                </li>
                @if (Route::has('login'))
                    @auth
                    <li><a href="{{ url('/home') }}">Dashboard</a></li>
                    @else
                    <li><a href="{{ route('login') }}">Login</a></li>
                    @endauth
                @endif
            </ul>

            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>
    </div>
</div>