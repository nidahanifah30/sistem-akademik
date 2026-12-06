<header class="header-area header-one">
    <!--====  Header Navigation  ===-->
    <div class="header-navigation">
        <div class="container-fluid">
            <!--====  Primary Menu  ===-->
            <div class="primary-menu">
                <!--====  Site Branding  ===-->
                <div class="site-branding">
                    <a href="{{ route('home') }}" class="brand-logo"><img src="{{ asset('landing/images/home-one/logo/logo-main.png') }}" alt="Logo EduSchool"></a>
                </div>
                <!--=== Main Menu ===-->
                <div class="theme-nav-menu">
                    <!--=== Menu Top ===-->
                    <div class="theme-menu-top d-block d-xl-none">
                        <div class="site-branding">
                            <a href="{{ route('home') }}" class="brand-logo"><img src="{{ asset('landing/images/home-one/logo/logo-main.png') }}" alt="Logo EduSchool"></a>
                        </div>
                    </div>
                    <!--=== Main Menu ===-->
                    <nav class="main-menu">
                        <ul>
                            <li class="menu-item"><a href="{{ route('home') }}">Beranda</a>
                            </li>
                            <li class="menu-item"><a href="{{ route('about') }}">Profil Sekolah</a></li>
                            <li class="menu-item"><a href="{{ route('academic') }}">Akademik</a>
                            </li>
                            <li class="menu-item"><a href="{{ route('news') }}">Berita & Pengumuman</a>
                            </li>
                            <li class="menu-item"><a href="{{ route('teacher') }}">Tenaga Pendidik</a>
                            </li>
                            <li class="menu-item"><a href="{{ route('contact') }}">Kontak</a></li>
                        </ul>
                    </nav>
                    <!--=== Nav Button ===-->
                    <div class="theme-nav-button mt-20 d-block d-md-none">
                        <a href="contact.html" class="theme-btn style-one">Login<i class="far fa-arrow-right"></i></a>
                    </div>
                    <!--===  Menu Bottom ===-->
                    <div class="theme-menu-bottom mt-50 d-block d-xl-none">
                        <h5>Follow Us</h5>
                        <ul class="social-link">
                            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="#"><i class="fab fa-youtube"></i></a></li>
                        </ul>
                    </div>
                </div>
                <!--=== Header Nav Right ===-->
                <div class="nav-right-item">
                    <div class="nav-button d-none d-md-block">
                        <a href="contact.html" class="theme-btn style-one">Login<i class="far fa-arrow-right"></i></a>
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