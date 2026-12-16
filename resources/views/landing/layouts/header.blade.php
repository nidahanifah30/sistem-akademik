<header class="header-area header-one">
    <!--====  Header Navigation  ===-->
    <div class="header-navigation">
        <div class="container-fluid">
            <!--====  Primary Menu  ===-->
            <div class="primary-menu">
                <!--====  Site Branding  ===-->
                <div class="site-branding">
                    <a href="{{ route('home') }}" class="brand-logo d-flex align-items-center" aria-label="Beranda SMA PGRI Semarang">
                        <img
                            src="{{ asset('landing/images/home-one/logo/logo-sistem.png') }}"
                            alt="Lambang SMA PGRI Semarang"
                            style="width: 72px; height: 72px; object-fit: contain;">
                        <span class="d-flex flex-column ms-2">
                            <strong>SMA PGRI SEMARANG</strong>
                            <small>Sistem Informasi Akademik</small>
                        </span>
                    </a>
                </div>
                <!--=== Main Menu ===-->
                <div class="theme-nav-menu">
                    <!--=== Menu Top ===-->
                    <div class="theme-menu-top d-block d-xl-none">
                        <div class="site-branding">
                            <a href="{{ route('home') }}" class="brand-logo d-flex align-items-center" aria-label="Beranda SMA PGRI Semarang">
                                <img src="{{ asset('landing/images/home-one/logo/logo-sistem.png') }}" alt="Lambang SMA PGRI Semarang" style="width: 72px; height: 72px; object-fit: contain;">
                                <span class="d-flex flex-column ms-2">
                                    <strong>SMA PGRI SEMARANG</strong>
                                    <small>Sistem Informasi Akademik</small>
                                </span>
                            </a>
                        </div>
                    </div>
                    <!--=== Main Menu ===-->
                    <nav class="main-menu">
                        <ul>
                            <li class="menu-item"><a href="{{ route('home') }}">Beranda</a>
                            </li>
                            <li class="menu-item"><a href="{{ route('about') }}">Profil SMA</a></li>
                            <li class="menu-item"><a href="{{ route('academic') }}">Program Akademik</a>
                            </li>
                            <li class="menu-item"><a href="{{ route('teacher') }}">Guru &amp; Tenaga Pendidik</a>
                            </li>
                            <li class="menu-item"><a href="{{ route('contact') }}">Hubungi Sekolah</a></li>
                        </ul>
                    </nav>
                    <!--=== Nav Button ===-->
                    <div class="theme-nav-button mt-20 d-block d-md-none">
                        <a href="{{ route('login') }}" class="theme-btn style-one">
                            Masuk Portal Akademik <i class="far fa-arrow-right"></i>
                        </a>
                    </div>
                    <!--===  Menu Bottom ===-->
                    <div class="theme-menu-bottom mt-50 d-block d-xl-none">
                        <h5>Media Sosial Sekolah</h5>
                        <ul class="social-link">
                            <li><a href="#" aria-label="Instagram SMA PGRI Semarang"><i class="fab fa-instagram"></i></a></li>
                            <li><a href="#" aria-label="Facebook SMA PGRI Semarang"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="#" aria-label="YouTube SMA PGRI Semarang"><i class="fab fa-youtube"></i></a></li>
                        </ul>
                    </div>
                </div>
                <!--=== Header Nav Right ===-->
                <div class="nav-right-item">
                    <div class="nav-button d-none d-md-block">
                        <a href="{{ route('login') }}" class="theme-btn style-one">
                            Login <i class="far fa-arrow-right"></i>
                        </a>
                    </div>
                    <div class="navbar-toggler">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
            </div>
        </div>
    </div>    
</header>