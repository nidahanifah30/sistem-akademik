@extends('landing.layouts.app')
@section('content')
    <main>
        <!--======  Start Page Hero Section  ======-->
        <section class="page-hero bg_cover p-r z-1" style="background-image: url({{ asset('landing/images/innerpage/bg/lapangan.png') }});">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="page-content text-center">
                            <h1>Profil Sekolah</h1>
                            <ul>
                                <li><a href="{{ route('home') }}">Beranda</a></li>
                                <li>Profil Sekolah</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section><!--======  End Page Hero Section  ======-->
        <!--======  Start About Section  ======-->
        <section class="bizzen-about_three pt-120">
            <div class="container">
                <!-- About Wrapper -->
                <div class="about-wrapper">
                    <div class="row">
                        <div class="col-lg-5">
                            <!--=== Bizzen Item List ===-->
                            <div class="bizzen-item-list">
                                <div class="bizzen-iconic-item style-one" data-aos="fade-up" data-aos-duration="800">
                                    <div class="icon">
                                        <img src="{{ asset('landing/images/innerpage/icon/icon1.svg') }}" alt="icon">
                                    </div>
                                    <div class="content">
                                        <h4>Misi Sekolah</h4>
                                        <p>Menyelenggarakan pendidikan yang berkualitas melalui proses pembelajaran yang efektif, pengembangan potensi peserta didik, serta pembentukan karakter yang berlandaskan nilai-nilai positif.</p>
                                    </div>
                                </div>
                                <div class="bizzen-iconic-item style-one" data-aos="fade-up" data-aos-duration="1000">
                                    <div class="icon">
                                        <img src="{{ asset('landing/images/innerpage/icon/icon2.svg') }}" alt="icon">
                                    </div>
                                    <div class="content">
                                        <h4>Visi Sekolah</h4>
                                        <p>Menjadi lembaga pendidikan yang unggul dalam prestasi, berkarakter, serta mampu mempersiapkan peserta didik menghadapi perkembangan ilmu pengetahuan dan teknologi.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <!--=== Bizzen Content Box ===-->
                            <div class="bizzen-content-box">
                                <div class="section-title">
                                    <span class="sub-title" data-aos="fade-down" data-aos-duration="800">TENTANG SEKOLAH</span>
                                    <h2 class="text-anm">Membangun Generasi Unggul Melalui Pendidikan Berkualitas</h2>
                                </div>
                                <p class="mb-4" data-aos="fade-up" data-aos-duration="1000">Pendidikan merupakan fondasi penting dalam membentuk generasi yang berpengetahuan, terampil, dan berkarakter. Sekolah hadir sebagai lingkungan belajar yang mendukung perkembangan potensi peserta didik melalui kegiatan pembelajaran dan berbagai aktivitas pendidikan.</p>
                                <p class="mb-4" data-aos="fade-up" data-aos-duration="1200">Melalui tenaga pendidik yang kompeten, lingkungan belajar yang kondusif, serta pengelolaan akademik yang terorganisir, sekolah berupaya memberikan pengalaman pendidikan yang mendukung pencapaian dan perkembangan setiap siswa.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section><!--======  End About Section  ======-->
        <!--======  Start Counter Section  ======-->
        <section class="bizzen-counter-sec pt-105 pb-70">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3 col-md-6 col-sm-12">
                        <!-- Bizzen Counter Item -->
                        <div class="bizzen-counter-item style-three mb-40" data-aos="fade-up" data-aos-duration="800">
                            <div class="content">
                                <h2><span class="counter">200</span>+</h2>
                                <p>Siswa Aktif</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12">
                        <!-- Bizzen Counter Item -->
                        <div class="bizzen-counter-item style-three mb-40" data-aos="fade-up" data-aos-duration="1000">
                            <div class="content">
                                <h2><span class="counter">12</span></h2>
                                <p>Tenaga Pendidik</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12">
                        <!-- Bizzen Counter Item -->
                        <div class="bizzen-counter-item style-three mb-40" data-aos="fade-up" data-aos-duration="1200">
                            <div class="content">
                                <h2><span class="counter">15</span></h2>
                                <p>Jumlah Kelas</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12">
                        <!-- Bizzen Counter Item -->
                        <div class="bizzen-counter-item style-three mb-40" data-aos="fade-up" data-aos-duration="1400">
                            <div class="content">
                                <h2><span class="counter">15</span></h2>
                                <p>Mata Pelajaran</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section><!--======  End Counter Section  ======-->
        <!--======  Start Features Section  ======-->
        <section class="bizzen-features_one gray-color pt-115 pb-120">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-8 col-lg-10">
                        <!--=== Section Title ===-->
                        <div class="section-title text-center mb-50">
                            <span class="sub-title" data-aos="fade-down" data-aos-duration="1000">KEUNGGULAN SEKOLAH</span>
                            <h2 class="text-anm">Mendukung Perkembangan Siswa Melalui Lingkungan Pendidikan yang Berkualitas.</h2>
                        </div>
                    </div>
                </div>
                <!--=== Features Wrapper ===-->
                <div class="features-wrapper">
                    <div class="row">
                        <div class="col-xl-3 col-md-6 col-sm-12 item-column">
                            <!--=== Bizzen Features Item ===-->
                            <div class="bizzen-features-item style-one text-center" data-aos="fade-up" data-aos-duration="800">
                                <div class="content">
                                    <h4>Pembelajaran Berkualitas</h4>
                                    <div class="icon">
                                        <img src="{{ asset('landing/images/innerpage/icon/icon3.svg') }}" alt="icon">
                                    </div>
                                    <p>Proses pembelajaran yang dirancang untuk meningkatkan pengetahuan, keterampilan, dan pemahaman peserta didik.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 col-sm-12 item-column">
                            <!--=== Bizzen Features Item ===-->
                            <div class="bizzen-features-item style-one text-center" data-aos="fade-up" data-aos-duration="1000">
                                <div class="content">
                                    <h4>Tenaga Pendidik Kompeten</h4>
                                    <div class="icon">
                                        <img src="{{ asset('landing/images/innerpage/icon/icon4.svg') }}" alt="icon">
                                    </div>
                                    <p>Didukung tenaga pendidik yang berperan dalam membimbing dan mengembangkan potensi setiap siswa.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 col-sm-12 item-column">
                            <!--=== Bizzen Features Item ===-->
                            <div class="bizzen-features-item style-one text-center" data-aos="fade-up" data-aos-duration="1200">
                                <div class="content">
                                    <h4>Pengembangan Karakter</h4>
                                    <div class="icon">
                                        <img src="{{ asset('landing/images/innerpage/icon/icon5.svg') }}" alt="icon">
                                    </div>
                                    <p>Mendorong pembentukan karakter positif melalui kedisiplinan, tanggung jawab, dan kegiatan sekolah.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 col-sm-12 item-column">
                            <!--=== Bizzen Features Item ===-->
                            <div class="bizzen-features-item style-one text-center" data-aos="fade-up" data-aos-duration="1400">
                                <div class="content">
                                    <h4>Kegiatan Pengembangan Diri</h4>
                                    <div class="icon">
                                        <img src="{{ asset('landing/images/innerpage/icon/icon6.svg') }}" alt="icon">
                                    </div>
                                    <p>Memberikan kesempatan kepada siswa untuk mengembangkan minat, bakat, dan kreativitas melalui berbagai kegiatan.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section><!--======  End Features Section  ======-->
        <!--======  Start Features Section  ======-->
        <section class="bizzen-grow-sec pt-120 pb-70">
            <div class="container">
                <div class="row">
                    <div class="col-xl-6">
                        <!--=== Bizzen Content Box ===-->
                        <div class="bizzen-content-box">
                            <div class="section-title mb-4">
                                <span class="sub-title" data-aos="fade-down" data-aos-duration="800">LINGKUNGAN SEKOLAH</span>
                                <h2 class="text-anm">Lingkungan Belajar yang Mendukung Potensi dan Kreativitas Siswa</h2>
                            </div>
                            <p data-aos="fade-up" data-aos-duration="1000">Lingkungan sekolah yang nyaman dan kondusif menjadi salah satu faktor pendukung keberhasilan proses pembelajaran. Melalui berbagai fasilitas dan kegiatan pendidikan, siswa mendapatkan ruang untuk belajar, berinteraksi, serta mengembangkan potensi diri.</p>
                            <div class="bizzen-button mb-40" data-aos="fade-up" data-aos-duration="1200">
                                <a href="{{ route('contact') }}" class="theme-btn style-one">HUBUNGI KAMI <i class="far fa-arrow-right"></i></a>
                            </div>
                            <div class="counter-wrap">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="bizzen-counter-item mb-40" data-aos="fade-up" data-aos-duration="1400">
                                            <div class="content">
                                                <h2><span class="counter">Lingkungan Pembelajaran yang Kondusif.</span></h2>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="bizzen-counter-item mb-40" data-aos="fade-up" data-aos-duration="1600">
                                            <div class="content">
                                                <h2><span class="counter">Fasilitas Pendukung Kegiatan Belajar.</span></h2>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <!--=== Bizzen Image ===-->
                        <div class="bizzen-image mb-50" data-aos="fade-up" data-aos-duration="1000">
                            <img src="{{ asset('landing/images/innerpage/gallery/halaman.png') }}" alt="image">
                        </div>
                    </div>
                </div>
            </div>
        </section><!--======  End Features Section  ======-->
    </main>
@endsection