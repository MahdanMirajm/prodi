<nav id="sidebar" class="sidebar js-sidebar">
    <div class="sidebar-content js-simplebar">
        <a class="sidebar-brand" href="/">
            <span class="align-middle">PL</span>
        </a>

        <ul class="sidebar-nav">
            <li class="sidebar-header">
                Menu
            </li>

            <li class="sidebar-item {{ request()->routeIs('home') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('home')}}">
                    <i class="align-middle" data-feather="sliders"></i> <span class="align-middle">Dashboard</span>
                </a>
            </li>

            <li class="sidebar-item {{ request()->routeIs('profil.*') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('profil.edit')}}">
                    <i class="align-middle" data-feather="user"></i> <span class="align-middle">Profil</span>
                </a>
            </li>

            <li class="sidebar-item">
                <!-- <a class="sidebar-link" href="#">
                    <i class="align-middle" data-feather="book"></i> <span class="align-middle">Data Postingan</span>
                </a> -->
            </li>

            <li class="sidebar-header">
                Master Data
            </li>

            <li class="sidebar-item {{ request()->routeIs('jabatan.*') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('jabatan.index')}}">
                    <i class="align-middle" data-feather="layers"></i> <span class="align-middle">Data Jabatan</span>
                </a>
            </li>

            <li class="sidebar-item {{ request()->routeIs('pegawai.*') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('pegawai.index')}}">
                    <i class="align-middle" data-feather="list"></i> <span class="align-middle">Data Pegawai</span>
                </a>
            </li>

            <li class="sidebar-item">
                <!-- <a class="sidebar-link" href="#">
                    <i class="align-middle" data-feather="grid"></i> <span class="align-middle">Data Publikasi Dosen</span>
                </a> -->
            </li>

            <li class="sidebar-header">
                Pengaturan
            </li>
            
            @role('admin')
            <li class="sidebar-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('users.index') }}">
                    <i class="align-middle" data-feather="users"></i> <span class="align-middle">Akun Pengguna</span>
                </a>
            </li>
            @endrole

        </ul>
    </div>
</nav>