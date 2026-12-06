@extends('landing.layouts.app')
@section('content')
    <main>
        <!--======  Start Hero Section  ======-->
        <section class="bizzen-hero">
            <div class="bizzen-hero_one bg_cover" style="background-image: url({{ asset('landing/images/home-one/hero/hero-bg.jpg') }});">
                <div class="hero-bg-shape"></div>
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-8">
                            <!--=== Hero Content ===-->
                            <div class="hero-content">
                                <span class="sub-title" data-aos="fade-down" data-aos-duration="1000">SISTEM INFORMASI AKADEMIK SEKOLAH</span>
                                <h1 class="text-anm">Mewujudkan Pengelolaan Akademik yang Lebih Mudah dan Terintegrasi</h1>
                                <div class="hero-button" data-aos="fade-up" data-aos-duration="1400">
                                    <a href="{{ route('about') }}" class="theme-btn style-one">KENALI EDUSCHOOL<i class="far fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <!--=== Text Box ===-->
                            <div class="text-box mb-5 mb-xl-0" data-aos="fade-up" data-aos-duration="1000">
                                <h4>Informasi Akademik Terpadu</h4>
                                <p>Akses informasi akademik sekolah dengan lebih mudah. EduSchool membantu guru dan siswa memperoleh informasi terkait kegiatan pembelajaran, jadwal, kehadiran, dan hasil belajar dalam satu platform.</p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <!--=== Hero Image ===-->
                            <div class="hero-image text-center" data-aos="fade-up" data-aos-duration="1200">
                                <img src="{{ asset('landing/images/home-one/hero/hero-img1.jpg') }}" alt="hero image">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section><!--======  End Hero Section  ======-->
        <!--======  Start Service Section  ======-->
        <section class="bizzen-service_one pt-115 pb-115 bg_cover" style="background-image: url({{ asset('landing/images/home-one/bg/service-bg.png') }});">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-6 col-lg-8">
                        <!--=== Section Title ===-->
                        <div class="section-title text-center mb-60">
                            <span class="sub-title" data-aos="fade-up" data-aos-duration="1000">LAYANAN AKADEMIK</span>
                            <h2 class="text-anm">Mendukung Kebutuhan Akademik dalam Satu Platform</h2>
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
                                    <h4 class="title"><a href="{{ route('academic') }}">Manajemen Data Akademik</a></h4>
                                    <p>Pengelolaan data siswa, guru, kelas, mata pelajaran, dan tahun ajaran secara terorganisir.</p>
                                    <a href="{{ route('academic') }}" class="read-more style-one">PELAJARI LEBIH LANJUT <i class="far fa-arrow-right"></i></a>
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
                                    <h4 class="title"><a href="{{ route('academic') }}">Jadwal Pembelajaran</a></h4>
                                    <p>Informasi jadwal pelajaran untuk membantu siswa dan guru mengetahui kegiatan pembelajaran.</p>
                                    <a href="{{ route('academic') }}" class="read-more style-one">PELAJARI LEBIH LANJUT <i class="far fa-arrow-right"></i></a>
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
                                    <h4 class="title"><a href="{{ route('academic') }}">Presensi Siswa</a></h4>
                                    <p>Pencatatan dan pemantauan kehadiran siswa dalam setiap kegiatan pembelajaran.</p>
                                    <a href="{{ route('academic') }}" class="read-more style-one">PELAJARI LEBIH LANJUT <i class="far fa-arrow-right"></i></a>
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
                                    <h4 class="title"><a href="{{ route('academic') }}">Penilaian Akademik</a></h4>
                                    <p>Pengelolaan nilai siswa untuk membantu proses evaluasi hasil belajar.</p>
                                    <a href="{{ route('academic') }}" class="read-more style-one">PELAJARI LEBIH LANJUT <i class="far fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <!--=== Text Box ===-->
                        <div class="text-box text-center mt-30" data-aos="fade-up" data-aos-duration="1800">
                            <p>Kenali lebih jauh informasi dan layanan akademik yang tersedia di EduSchool. <a href="{{ route('academic') }}">LIHAT INFORMASI AKADEMIK <i class="far fa-arrow-right"></i></a></p>
                        </div>
                    </div>
                </div>
            </div>
        </section><!--======  End Service Section  ======-->
        <!--======  Start About Section  ======-->
        <section class="bizzen-about_one pt-120 pb-120">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-4 col-lg-10">
                        <!--=== Bizzen Image ===-->
                        <div class="bizzen-image mb-5 mb-xl-0" data-aos="fade-up" data-aos-duration="800">
                            <img src="{{ asset('landing/images/home-one/about/about-img1.jpg') }}" alt="about image">
                        </div>
                    </div>
                    <div class="col-xl-8 col-lg-10">
                        <!--=== Bizzen Content Box ===-->
                        <div class="bizzen-content-box">
                            <div class="section-title mb-50">
                                <span class="sub-title" data-aos="fade-down" data-aos-duration="1000">TENTANG SEKOLAH</span>
                                <h2 class="text-anm">Mengenal Lebih Dekat Lingkungan dan Pendidikan di Sekolah Kami</h2>
                            </div>
                            <div class="experience-text-wrap">
                                <div class="text-box">
                                    <p data-aos="fade-up" data-aos-duration="1000">Kami berkomitmen untuk menciptakan lingkungan pendidikan yang mendukung perkembangan akademik, keterampilan, dan karakter siswa. Melalui pengelolaan akademik yang terorganisir, sekolah berupaya memberikan pelayanan pendidikan yang lebih baik.</p>
                                    <ul class="check-list style-one" data-aos="fade-up" data-aos-duration="1200">
                                        <li><i class="fas fa-check-circle"></i>Lingkungan pembelajaran yang nyaman dan kondusif.</li>
                                        <li><i class="fas fa-check-circle"></i>Didukung tenaga pendidik yang kompeten.</li>
                                        <li><i class="fas fa-check-circle"></i>Mengembangkan potensi dan karakter siswa.</li>
                                    </ul>
                                    <div class="bizzen-button" data-aos="fade-up" data-aos-duration="1400">
                                        <a href="{{ route('about') }}" class="theme-btn style-one">SELENGKAPNYA  <i class="far fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section><!--======  End About Section  ======-->
        <!--======  Start Achievement Section  ======-->
        <section class="bizzen-counter_one bg_cover pt-115 pb-80" style="background-image: url({{ asset('landing/images/home-one/bg/counter_bg.jpg') }});">
            <div class="container">
                <div class="row">
                    <div class="col-lg-7">
                        <!--=== Bizzen Content Box ===-->
                        <div class="bizzen-content-box">
                            <div class="section-title text-white">
                                <span class="sub-title" data-aos="fade-down" data-aos-duration="1000">SEKOLAH DALAM ANGKA</span>
                                <h2 class="text-anm">Mengenal Lebih Dekat Lingkungan dan Pendidikan di Sekolah Kami</h2>
                            </div>
                            <p data-aos="fade-up" data-aos-duration="1200">Informasi mengenai jumlah peserta didik, tenaga pendidik, dan kelas menggambarkan lingkungan akademik yang menjadi bagian dari kegiatan pendidikan di sekolah.</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <!--=== Bizzen Counter Item ===-->
                        <div class="bizzen-counter-item style-one mb-30" data-aos="fade-up" data-aos-duration="1000">
                            <div class="number">
                                <h2><span class="counter">XX</span></h2>
                            </div>
                            <div class="content">
                                <h5>Siswa Aktif</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <!--=== Bizzen Counter Item ===-->
                        <div class="bizzen-counter-item style-one mb-30" data-aos="fade-up" data-aos-duration="1200">
                            <div class="number">
                                <h2><span class="counter">XX</span></h2>
                            </div>
                            <div class="content">
                                <h5>Tenaga Pendidik</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <!--=== Bizzen Counter Item ===-->
                        <div class="bizzen-counter-item style-one mb-30" data-aos="fade-up" data-aos-duration="1400">
                            <div class="number">
                                <h2><span class="counter">XX</span></h2>
                            </div>
                            <div class="content">
                                <h5>Jumlah Kelas</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section><!--======  End Achievement Section  ======-->
        <!--======  Start Process Section  ======-->
        <section class="bizzen-proces_one py-5 py-xl-0 my-xl-0">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-4 col-lg-12">
                        <!--=== Section Title ===-->
                        <div class="section-title mb-5 mb-xl-0">
                            <span class="sub-title" data-aos="fade-down" data-aos-duration="1000">ALUR SISTEM AKADEMIK</span>
                            <h2 class="text-anm">Mendukung Pengelolaan Akademik Melalui Tiga Tahapan</h2>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <!--=== Section Title ===-->
                        <div class="bizzen-work-list">
                            <div class="bizzen-process-item style-one" data-aos="fade-up" data-aos-duration="1000">
                                <div class="number">
                                    01 – Pengelolaan Data Akademik
                                </div>
                                <div class="content">
                                    <h4>Admin mengelola data siswa, guru, kelas, mata pelajaran, dan tahun ajaran sebagai dasar penyelenggaraan kegiatan akademik.</h4>
                                </div>
                            </div>
                            <div class="bizzen-process-item style-one" data-aos="fade-up" data-aos-duration="1200">
                                <div class="number">
                                    02 – Pelaksanaan Pembelajaran
                                </div>
                                <div class="content">
                                    <h4>Guru melaksanakan kegiatan pembelajaran, mengelola jadwal, serta melakukan pencatatan kehadiran siswa.</h4>
                                </div>
                            </div>
                            <div class="bizzen-process-item style-one" data-aos="fade-up" data-aos-duration="1400">
                                <div class="number">
                                    03 – Evaluasi Hasil Belajar
                                </div>
                                <div class="content">
                                    <h4>Guru mengelola nilai siswa, sedangkan siswa dapat mengakses informasi hasil belajar dan laporan akademik.</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <!--=== Text Box ===-->
                        <div class="text-box mt-5 mt-md-0" data-aos="fade-up" data-aos-duration="1600">
                            <span>Satu Platform untuk Mendukung Pengelolaan Akademik</span>
                        </div>
                    </div>
                </div>
            </div>
        </section><!--======  End Process Section  ======-->
        <!--====== Start Project Section ======-->
        <section class="bizzen-project-sec pt-120 pb-90">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-7 col-lg-10">
                        <!--=== Section Title ===-->
                        <div class="section-title text-center mb-60">
                            <span class="sub-title" data-aos="fade-down" data-aos-duration="1000">Case Studies</span>
                            <h2 class="text-anm">Lead with Confidence And Full Control</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <!--=== Bizzen Project List ===-->
                        <div class="bizzen-project-list">
                            <!--=== Bizzen Project Item ===-->
                            <div class="bizzen-project-item style-one mb-30">
                                <div class="project-inner bg_cover" style="background-image: url({{ asset('landing/images/home-one/project/project-img1.jpg') }});">
                                    <div class="content">
                                        <span class="sub-title">TECHNOLOGY</span>
                                        <h4 class="title"><a href="project-details.html">Estate planning is the process of arranging</a></h4>
                                        <p>Our mission is to empowers businesses off our all size  thrive in an businesses ever changing marketplaces. In dynamicis business environment, the key to success lies. </p>
                                        <div class="tag-button">
                                            <a href="#" class="theme-btn style-two">Corporate</a>
                                            <a href="#" class="theme-btn style-two">Marketing</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--=== Bizzen Project Item ===-->
                            <div class="bizzen-project-item style-one mb-30">
                                <div class="project-inner bg_cover" style="background-image: url({{ asset('landing/images/home-one/project/project-img2.jpg') }});">
                                    <div class="content">
                                        <span class="sub-title">CONSULTING</span>
                                        <h4 class="title"><a href="project-details.html">Transformed a consulting firm’s lead pipeline</a></h4>
                                        <p>Our mission is to empowers businesses off our all size  thrive in an businesses ever changing marketplaces. In dynamicis business environment, the key to success lies. </p>
                                        <div class="tag-button">
                                            <a href="#" class="theme-btn style-two">Startup</a>
                                            <a href="#" class="theme-btn style-two">Marketing</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--=== Bizzen Project Item ===-->
                            <div class="bizzen-project-item style-one mb-30">
                                <div class="project-inner bg_cover" style="background-image: url({{ asset('landing/images/home-one/project/project-img3.jpg') }});">
                                    <div class="content">
                                        <span class="sub-title">Branding</span>
                                        <h4 class="title"><a href="project-details.html">Prime strategy creative solutions group</a></h4>
                                        <p>Our mission is to empowers businesses off our all size  thrive in an businesses ever changing marketplaces. In dynamicis business environment, the key to success lies. </p>
                                        <div class="tag-button">
                                            <a href="#" class="theme-btn style-two">Corporate</a>
                                            <a href="#" class="theme-btn style-two">Finance</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section><!--====== End Project Section ======-->
        <!--====== Start Team Section ======-->
        <section class="bizzen-team_one pt-115 p-r z-1">
            <div class="team-bg bg_cover" style="background-image: url({{ asset('landing/images/home-one/bg/team-bg.jpg') }});"></div>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-7 col-lg-10">
                        <!--=== Section Title ===-->
                        <div class="section-title text-center text-white mb-60">
                            <span class="sub-title" data-aos="fade-down" data-aos-duration="1000">TENAGA PENDIDIK</span>
                            <h2 class="text-anm">Mengenal Guru dan Tenaga Pendidik Kami</h2>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-3 col-md-6 col-sm-12">
                        <!--=== Bizzen Team Item ===-->
                        <div class="bizzen-team-item style-one mb-40" data-aos="fade-up" data-aos-duration="1000">
                            <div class="member-image">
                                <img src="{{ asset('landing/images/home-one/team/team-img1.jpg') }}" alt="guru image">
                                <div class="hover-content">
                                    <div class="content-wrap">
                                        <div class="member-info text-center">
                                            <h4 class="title"><a href="{{ route('teacher') }}">Nida Hanifah</a></h4>
                                            <span class="position">Guru Matematika</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 col-sm-12">
                        <!--=== Bizzen Team Item ===-->
                        <div class="bizzen-team-item style-one mb-40" data-aos="fade-up" data-aos-duration="1200">
                            <div class="member-image">
                                <img src="{{ asset('landing/images/home-one/team/team-img2.jpg') }}" alt="guru image">
                                <div class="hover-content">
                                    <div class="content-wrap">
                                        <div class="member-info text-center">
                                            <h4 class="title"><a href="{{ route('teacher') }}">Aurellia Callista Dewi</a></h4>
                                            <span class="position">Guru Bahasa Inggris</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 col-sm-12">
                        <!--=== Bizzen Team Item ===-->
                        <div class="bizzen-team-item style-one mb-40" data-aos="fade-up" data-aos-duration="1400">
                            <div class="member-image">
                                <img src="{{ asset('landing/images/home-one/team/team-img3.jpg') }}" alt="guru image">
                                <div class="hover-content">
                                    <div class="content-wrap">
                                        <div class="member-info text-center">
                                            <h4 class="title"><a href="{{ route('teacher') }}">Bayu Sukma Aji</a></h4>
                                            <span class="position">Guru Informatika</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 col-sm-12">
                        <!--=== Bizzen Team Item ===-->
                        <div class="bizzen-team-item style-one mb-40" data-aos="fade-up" data-aos-duration="1600">
                            <div class="member-image">
                                <img src="{{ asset('landing/images/home-one/team/team-img4.jpg') }}" alt="guru image">
                                <div class="hover-content">
                                    <div class="content-wrap">
                                        <div class="member-info text-center">
                                            <h4 class="title"><a href="{{ route('teacher') }}">Devon Lane</a></h4>
                                            <span class="position">Guru Bahasa Indonesia</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section><!--====== End Team Section ======-->
        <!--====== Start Testimonial Section ======-->
        <section class="bizzen-testimonial_one pt-80 pb-110">
            <div class="testimonial-map-bg bg_cover" style="background-image: url({{ asset('landing/images/home-one/testimonial/map-bg.png') }});"></div>
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <!--=== Quote Box ===-->
                        <div class="quote-box text-center mb-40">
                            <img src="{{ asset('landing/images/home-one/testimonial/quote.png') }}" alt="quote">
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <!--=== Testimonial Slider ===-->
                        <div class="testimonial-slider">
                            <!--=== Bizzen Testimonial Item ===-->
                            <div class="bizzen-testimonial-item style-one">
                                <div class="testimonial-content">
                                    <p>“We’ve had bad experiences with call centers through bizzen. Lectus volpat fabus placerat eget nulla sodales aliquam molestie ant himenaeos fames suscipit arcu cras cena penatibus vivamus, aenean primis enimWe hired my own remote team that I have complete control over the remote team that means work from home at anywher” </p>
                                    <div class="ratings">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                    <div class="author-thumb-item">
                                        <div class="author-thumb">
                                            <img src="{{ asset('landing/images/home-one/testimonial/author-img1.jpg') }}" alt="author image">
                                        </div>
                                        <div class="author-info">
                                            <h5>Jackson Hobber</h5>
                                            <span class="position">CEO,AB Tech</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--=== Bizzen Testimonial Item ===-->
                            <div class="bizzen-testimonial-item style-one">
                                <div class="testimonial-content">
                                    <p>“We’ve had bad experiences with call centers through bizzen. Lectus volpat fabus placerat eget nulla sodales aliquam molestie ant himenaeos fames suscipit arcu cras cena penatibus vivamus, aenean primis enimWe hired my own remote team that I have complete control over the remote team that means work from home at anywher” </p>
                                    <div class="ratings">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                    <div class="author-thumb-item">
                                        <div class="author-thumb">
                                            <img src="{{ asset('landing/images/home-one/testimonial/author-img1.jpg') }}" alt="author image">
                                        </div>
                                        <div class="author-info">
                                            <h5>Jackson Hobber</h5>
                                            <span class="position">CEO,AB Tech</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section><!--====== End Testimonial Section ======-->
        <!--====== Start Contact Section ======-->
        <section class="bizzen-contact_one">
            <!-- Contact Wrapper -->
            <div class="contact-wrapper">
                <!--=== Bizzen Bg ===-->
                <div class="contact-bg-wrap">
                    <div class="contact-bg bg_cover" style="background-image: url({{ asset('landing/images/home-one/contact/contact-img1.jpg') }});"></div>
                </div>
                <!--=== Bizzen Contact Wrapper ===-->
                <div class="contact-form-wrapper mb-120">
                    <!--=== Bizzen Content Box ===-->
                    <div class="bizzen-content-box">
                        <div class="section-title text-white">
                            <span class="sub-title" data-aos="fade-down" data-aos-duration="1000">HUBUNGI KAMI</span>
                            <h2 class="text-anm">Ingin Mengetahui Lebih Lanjut tentang Sekolah Kami?</h2>
                        </div>
                        <p class="mb-50" data-aos="fade-up" data-aos-duration="1200">Kami siap membantu memberikan informasi mengenai profil sekolah, kegiatan akademik, dan informasi pendidikan lainnya. Silakan hubungi kami melalui halaman kontak yang tersedia.</p>
                        <form autocomplete="off" class="contact-form" data-aos="fade-up" data-aos-duration="1400">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Name *</label>
                                        <input type="text" class="form_control" name="name" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Phone No *</label>
                                        <input type="text" class="form_control" name="phone" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Email Address *</label>
                                        <input type="text" class="form_control" name="email" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>Subject *</label>
                                        <input type="text" class="form_control" name="subject" required>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label>Message *</label>
                                        <textarea name="message" class="form_control" rows="4"></textarea>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group mt-10">
                                        <button class="theme-btn style-one">SEND MESSAGE  <i class="far fa-arrow-right"></i></button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section><!--====== End Contact Section ======-->
        <!--====== Start Blog Section ======-->
        <section class="bizzen-blog-sec pt-110 pb-90">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-5 col-lg-10">
                        <!--=== Bizzen Content Box ===-->
                        <div class="bizzen-content-box mb-5 mb-xl-0 text-center text-xl-start">
                            <div class="section-title">
                                <span class="sub-title" data-aos="fade-down" data-aos-duration="1000">INFORMASI TERBARU</span>
                                <h2 class="text-anm">Berita dan Pengumuman Sekolah</h2>
                            </div>
                            <div class="bizzen-button" data-aos="fade-up" data-aos-duration="1000">
                                <a href="{{ route('news') }}" class="theme-btn style-one">LIHAT SEMUA BERITA  <i class="far fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-7 col-lg-10">
                        <!--=== Bizzen Blog List ===-->
                        <div class="bizzen-blog-list">
                            <!--=== Bizzen Blog Item ===-->
                            <div class="bizzen-blog-post-item style-one mb-30" data-aos="fade-up" data-aos-duration="1000">
                                <div class="post-thumbnail">
                                    <img src="{{ asset('landing/images/home-one/blog/blog-img1.jpg') }}" alt="Post Thumbnail">
                                </div>
                                <div class="post-content">
                                    <div class="post-meta">
                                        <span><a href="#">KEGIATAN</a></span>
                                        <span>June 17, 2025</span>
                                    </div>
                                    <h4 class="title"><a href="blog-detail.html">Kegiatan Masa Pengenalan Lingkungan Sekolah</a></h4>
                                    <p>Informasi mengenai pelaksanaan kegiatan pengenalan lingkungan sekolah bagi peserta didik baru.</p>
                                    <a href="blog-detail.html" class="read-more style-one">Baca Selengkapnya  <i class="far fa-arrow-right"></i></a>
                                </div>
                            </div>
                            <!--=== Bizzen Blog Item ===-->
                            <div class="bizzen-blog-post-item style-one mb-30" data-aos="fade-up" data-aos-duration="1200">
                                <div class="post-thumbnail">
                                    <img src="{{ asset('landing/images/home-one/blog/blog-img2.jpg') }}" alt="Post Thumbnail">
                                </div>
                                <div class="post-content">
                                    <div class="post-meta">
                                        <span><a href="#">AKADEMIK</a></span>
                                        <span>June 17, 2025</span>
                                    </div>
                                    <h4 class="title"><a href="blog-detail.html">Informasi Pelaksanaan Ujian Semester</a></h4>
                                    <p>Informasi mengenai jadwal dan pelaksanaan evaluasi pembelajaran semester.</p>
                                    <a href="blog-detail.html" class="read-more style-one">Baca Selengkapnya  <i class="far fa-arrow-right"></i></a>
                                </div>
                            </div>
                            <!--=== Bizzen Blog Item ===-->
                            <div class="bizzen-blog-post-item style-one mb-30" data-aos="fade-up" data-aos-duration="1400">
                                <div class="post-thumbnail">
                                    <img src="{{ asset('landing/images/home-one/blog/blog-img3.jpg') }}" alt="Post Thumbnail">
                                </div>
                                <div class="post-content">
                                    <div class="post-meta">
                                        <span><a href="#">PENGUMUMAN</a></span>
                                        <span>June 17, 2025</span>
                                    </div>
                                    <h4 class="title"><a href="blog-detail.html">Informasi Kalender Akademik</a></h4>
                                    <p>Informasi mengenai agenda dan kegiatan akademik selama satu tahun ajaran.</p>
                                    <a href="blog-detail.html" class="read-more style-one">Baca Selengkapnya  <i class="far fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section><!--====== End Blog Section ======-->
        <!--====== Start Company Section ======-->
        <section class="bizzen-company-sec pb-120">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="text-box text-center mb-30" data-aos="fade-up" data-aos-duration="1000">
                            <h6>Worked with world’s famous brands and partners</h6>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container-fluid">
                <!--=== Clients Slider ===-->
                <div class="clients-slider" data-aos="fade-up" data-aos-duration="1200">
                    <!--=== Bizzen Client Item ===-->
                    <div class="bizzen-client-item">
                        <div class="client-img">
                            <img src="{{ asset('landing/images/home-one/company/client-logo1.png') }}" alt="Client Logo">
                        </div>
                    </div>
                    <!--=== Bizzen Client Item ===-->
                    <div class="bizzen-client-item">
                        <div class="client-img">
                            <img src="{{ asset('landing/images/home-one/company/client-logo2.png') }}" alt="Client Logo">
                        </div>
                    </div>
                    <!--=== Bizzen Client Item ===-->
                    <div class="bizzen-client-item">
                        <div class="client-img">
                            <img src="{{ asset('landing/images/home-one/company/client-logo3.png') }}" alt="Client Logo">
                        </div>
                    </div>
                    <!--=== Bizzen Client Item ===-->
                    <div class="bizzen-client-item">
                        <div class="client-img">
                            <img src="{{ asset('landing/images/home-one/company/client-logo4.png') }}" alt="Client Logo">
                        </div>
                    </div>
                    <!--=== Bizzen Client Item ===-->
                    <div class="bizzen-client-item">
                        <div class="client-img">
                            <img src="{{ asset('landing/images/home-one/company/client-logo5.png') }}" alt="Client Logo">
                        </div>
                    </div>
                    <!--=== Bizzen Client Item ===-->
                    <div class="bizzen-client-item">
                        <div class="client-img">
                            <img src="{{ asset('landing/images/home-one/company/client-logo6.png') }}" alt="Client Logo">
                        </div>
                    </div>
                    <!--=== Bizzen Client Item ===-->
                    <div class="bizzen-client-item">
                        <div class="client-img">
                            <img src="{{ asset('landing/images/home-one/company/client-logo4.png') }}" alt="Client Logo">
                        </div>
                    </div>
                </div>
            </div>
        </section><!--====== End Company Section ======-->
    </main>
@endsection