@extends('landing.layouts.app')
@section('content')
    <main>
        <!--======  Start Page Hero Section  ======-->
        <section class="page-hero bg_cover p-r z-1" style="background-image: url({{ asset('landing/images/innerpage/bg/page-bg.jpg') }});">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="page-content text-center">
                            <h1>Informasi Akademik</h1>
                            <ul>
                                <li><a href="{{ route('home') }}">Beranda</a></li>
                                <li>Akademik</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section><!--======  End Page Hero Section  ======-->
        <!--======  Start About Section  ======-->
        <section class="bizzen-about-service pt-115 pb-70">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6">
                        <!-- Bizzen Content Box -->
                        <div class="bizzen-content-box mb-5 mb-xl-0">
                            <div class="section-title mb-4">
                                <span class="sub-title" data-aos="fade-down" data-aos-duration="800">SISTEM INFORMASI AKADEMIK</span>
                                <h2 class="text-anm">Mendukung Pengelolaan Kegiatan Akademik Secara Terintegrasi</h2>
                            </div>
                            <p class="mb-30" data-aos="fade-up" data-aos-duration="1000">EduSchool merupakan sistem informasi akademik berbasis web yang dirancang untuk membantu pengelolaan data dan kegiatan akademik sekolah. Sistem ini menyediakan informasi yang berkaitan dengan data siswa, guru, kelas, mata pelajaran, serta kegiatan pembelajaran.</p>
                            <div class="bizzen-button" data-aos="fade-up" data-aos-duration="1200">
                                <a href="contact.html" class="theme-btn style-one">REQUEST A CALL BACK<i class="far fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="bizzen-features-list">
                            <div class="row">
                                <div class="col-md-6">
                                    <!-- Bizzen Iconic Box -->
                                    <div class="bizzen-iconic-box style-one mb-40" data-aos="fade-up" data-aos-duration="800">
                                        <div class="icon">
                                            <img src="{{ asset('landing/images/innerpage/icon/icon7.svg') }}" alt="icon">
                                        </div>
                                        <div class="content">
                                            <h4>Data Akademik</h4>
                                            <p>Pengelolaan data siswa, guru, kelas, mata pelajaran, dan tahun ajaran secara terorganisir.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="bizzen-iconic-box style-one mb-40" data-aos="fade-up" data-aos-duration="1000">
                                        <div class="icon">
                                            <img src="{{ asset('landing/images/innerpage/icon/icon8.svg') }}" alt="icon">
                                        </div>
                                        <div class="content">
                                            <h4>Jadwal Pembelajaran</h4>
                                            <p>Informasi jadwal pelajaran yang membantu guru dan siswa mengetahui kegiatan pembelajaran.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="bizzen-iconic-box style-one mb-40" data-aos="fade-up" data-aos-duration="1200">
                                        <div class="icon">
                                            <img src="{{ asset('landing/images/innerpage/icon/icon9.svg') }}" alt="icon">
                                        </div>
                                        <div class="content">
                                            <h4>Presensi Siswa</h4>
                                            <p>Pencatatan kehadiran siswa dalam setiap pertemuan pembelajaran.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="bizzen-iconic-box style-one mb-40" data-aos="fade-up" data-aos-duration="1600">
                                        <div class="icon">
                                            <img src="{{ asset('landing/images/innerpage/icon/icon10.svg') }}" alt="icon">
                                        </div>
                                        <div class="content">
                                            <h4>Penilaian Hasil Belajar</h4>
                                            <p>Pengelolaan nilai siswa sebagai bagian dari evaluasi hasil pembelajaran.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section><!--======  End About Section  ======-->
        <!--======  Start Service Section  ======-->
        <section class="bizzen-service_one pt-115 pb-115 bg_cover" style="background-image: url({{ asset('landing/images/home-one/bg/service-bg.png') }});">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-6 col-lg-8">
                        <!--=== Section Title ===-->
                        <div class="section-title text-center mb-60">
                            <span class="sub-title" data-aos="fade-down" data-aos-duration="1000">LAYANAN AKADEMIK</span>
                            <h2 class="text-anm">Informasi dan Layanan untuk Mendukung Kegiatan Akademik</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-3 col-md-6">
                        <!--=== Bizzen Service Item ===-->
                        <div class="bizzen-service-item style-one mb-30" data-aos="fade-up" data-aos-duration="1000">
                            <div class="service-inner-content">
                                <div class="icon">
                                    <img src="{{ asset('landing/images/home-one/icon/icon1.svg') }}" alt="icon">
                                </div>
                                <div class="content">
                                    <h4 class="title"><a href="service-details.html">Kurikulum</a></h4>
                                    <p>Informasi mengenai kurikulum dan mata pelajaran yang menjadi dasar pelaksanaan kegiatan pembelajaran di sekolah.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <!--=== Bizzen Service Item ===-->
                        <div class="bizzen-service-item style-one mb-30" data-aos="fade-up" data-aos-duration="1200">
                            <div class="service-inner-content">
                                <div class="icon">
                                    <img src="{{ asset('landing/images/home-one/icon/icon2.svg') }}" alt="icon">
                                </div>
                                <div class="content">
                                    <h4 class="title"><a href="service-details.html">Jadwal Pelajaran</a></h4>
                                    <p>Informasi jadwal kegiatan belajar mengajar yang disusun berdasarkan kelas, mata pelajaran, dan tenaga pendidik.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <!--=== Bizzen Service Item ===-->
                        <div class="bizzen-service-item style-one mb-30" data-aos="fade-up" data-aos-duration="1400">
                            <div class="service-inner-content">
                                <div class="icon">
                                    <img src="{{ asset('landing/images/home-one/icon/icon3.svg') }}" alt="icon">
                                </div>
                                <div class="content">
                                    <h4 class="title"><a href="service-details.html">Kehadiran Siswa</a></h4>
                                    <p>Informasi mengenai pencatatan dan pemantauan kehadiran siswa dalam kegiatan pembelajaran di sekolah.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <!--=== Bizzen Service Item ===-->
                        <div class="bizzen-service-item style-one mb-30" data-aos="fade-up" data-aos-duration="1600">
                            <div class="service-inner-content">
                                <div class="icon">
                                    <img src="{{ asset('landing/images/home-one/icon/icon4.svg') }}" alt="icon">
                                </div>
                                <div class="content">
                                    <h4 class="title"><a href="service-details.html">Penilaian</a></h4>
                                    <p>Informasi mengenai proses penilaian akademik untuk mengetahui perkembangan dan pencapaian hasil belajar siswa.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <!--=== Text Box ===-->
                        <div class="text-box text-center mt-30" data-aos="fade-up" data-aos-duration="1800">
                            <p>Temukan informasi lebih lengkap mengenai profil dan kegiatan akademik sekolah melalui EduSchool.<a href="{{ route('about') }}">LIHAT PROFIL SEKOLAH <i class="far fa-arrow-right"></i></a></p>
                        </div>
                    </div>
                </div>
            </div>
        </section><!--======  End Service Section  ======-->
        <!--======  Start Who We Section  ======-->
        <section class="bizzen-we_two pt-120 pb-120">
            <div class="container">
                <div class="row">
                    <div class="col-xl-5">
                        <!--=== Bizzen Image Box ===-->
                        <div class="bizzen-image-box mb-5 mb-xl-0">
                            <div class="bizzen-image image-one" data-aos="fade-up" data-aos-duration="800">
                                <img src="{{ asset('landing/images/innerpage/gallery/who-we.jpg') }}" alt="">
                            </div>
                            <div class="bizzen-image image-two" data-aos="fade-up" data-aos-duration="1000">
                                <img src="{{ asset('landing/images/innerpage/gallery/who-we2.jpg') }}" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-7">
                        <!--=== Bizzen Content Box ===-->
                        <div class="bizzen-content-box">
                            <div class="section-title mb-30">
                                <span class="sub-title" data-aos="fade-down" data-aos-duration="800">PENGELOLAAN AKADEMIK</span>
                                <h2 class="text-anm">Mewujudkan Kegiatan Akademik yang Terorganisir dan Terintegrasi</h2>
                            </div>
                            <div class="content-wrap">
                                <p data-aos="fade-up" data-aos-duration="1000">Pengelolaan kegiatan akademik membutuhkan koordinasi antara pihak sekolah, guru, dan siswa. EduSchool hadir sebagai sistem informasi berbasis web yang membantu mengorganisasikan berbagai data dan aktivitas akademik dalam satu platform.</p>
                                <div class="bizzen-iconic-left-box style-one mb-30" data-aos="fade-up" data-aos-duration="1200">
                                    <div class="icon">
                                        <img src="{{ asset('landing/images/innerpage/icon/icon-15.svg') }}" alt="icon">
                                    </div>
                                    <div class="content">
                                        <h3>Evaluasi Hasil Belajar</h3>
                                        <p>Guru dapat mengelola nilai siswa sebagai bagian dari proses evaluasi pembelajaran, sementara siswa dapat mengakses informasi hasil belajar melalui sistem.</p>
                                    </div>
                                </div>
                                <div class="bizzen-text-box" data-aos="fade-up" data-aos-duration="1400">
                                    <div class="number">3</div>
                                    <div class="text">Peran Pengguna dalam Sistem Akademik</div>
                                </div>
                            </div>
                            <div class="bizzen-button mt-30" data-aos="fade-up" data-aos-duration="1600">
                                <a href="{{ route('about') }}" class="theme-btn style-one">KENALI PROFIL SEKOLAH<i class="far fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section><!--======  End Who We Section  ======-->
    </main>
@endsection