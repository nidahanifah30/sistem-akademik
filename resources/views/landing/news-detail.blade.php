@extends('landing.layouts.app')
@section('content')
    <main>
        <!--======  Start Page Hero Section  ======-->
        <section class="page-hero bg_cover p-r z-1" style="background-image: url({{ asset('landing/images/innerpage/bg/page-bg.jpg') }});">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="page-content text-center">
                            <h1>Detail Berita</h1>
                            <ul>
                                <li><a href="{{ route('home') }}">Beranda</a></li>
                                <li><a href="{{ route('news') }}">Berita dan Pengumuman</a></li>
                                <li>Detail Berita</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section><!--======  End Page Hero Section  ======-->
        <!--======  Start Blog Grid Section  ======-->
        <section class="bizzen-blog-standard-sec pt-120 pb-120">
            <div class="container">
                <div class="row">
                    <div class="col-xl-8">
                        <div class="blog-details-wrapper">
                            <!--=== Blog Post Main ===-->
                            <div class="blog-post-main mb-70" data-aos="fade-up" data-aos-duration="1000">
                                <div class="blog-post-item">
                                    <div class="post-thumbnail">
                                        <img src="{{ asset('landing/images/innerpage/blog/single-blog1.jpg') }}" alt="Post Thumbnail">
                                    </div>
                                    <div class="post-content" data-aos="fade-up" data-aos-duration="800">
                                        <div class="post-meta">
                                            <span><i class="far fa-user"></i> Oleh <a href="#">Admin Sekolah</a></span>
                                            <span><i class="far fa-tags"></i><a href="#">Kegiatan Sekolah</a></span>
                                            <span><i class="far fa-calendar-alt"></i> 15 November 2026</span>
                                        </div>
                                        <h4 class="title">Pelaksanaan Upacara Bendera sebagai Bentuk Penanaman Disiplin Siswa</h4>
                                        <p>Sekolah melaksanakan kegiatan upacara bendera sebagai salah satu bentuk pembinaan karakter dan kedisiplinan siswa. Kegiatan ini diikuti oleh siswa, guru, serta seluruh warga sekolah di lingkungan sekolah.</p>
                                        <p>Upacara bendera menjadi kegiatan rutin yang bertujuan menanamkan nilai-nilai nasionalisme, tanggung jawab, kedisiplinan, serta rasa hormat terhadap simbol negara.</p>
                                        <p></p>
                                        <p></p>
                                        <blockquote>
                                            <div class="icon">
                                                <img src="{{ asset('landing/images/innerpage/blog/quote.png') }}" alt="quote">
                                            </div>
                                            <div class="content">
                                                <p>Kedisiplinan merupakan salah satu kebiasaan penting yang perlu ditanamkan kepada setiap siswa sejak dini.</p>
                                                <h5>Kepala Sekolah</h5>
                                            </div>
                                        </blockquote>
                                        <p>Melalui kegiatan ini, siswa diharapkan dapat membiasakan diri untuk bersikap disiplin, mengikuti aturan, dan berpartisipasi aktif dalam kegiatan sekolah.</p>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="bizzen-image">
                                                    <img src="{{ asset('landing/images/innerpage/blog/single-blog2.jpg') }}" alt="Single blog">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="bizzen-image">
                                                    <img src="{{ asset('landing/images/innerpage/blog/single-blog3.jpg') }}" alt="Single blog">
                                                </div>
                                            </div>
                                        </div>
                                        <p>Selain sebagai kegiatan rutin, upacara bendera juga menjadi sarana untuk menyampaikan informasi dan arahan kepada seluruh siswa agar terus meningkatkan semangat belajar serta menjaga lingkungan sekolah.</p>
                                    </div>
                                </div>
                                <div class="entry-footer mt-30" data-aos="fade-up" data-aos-duration="1000">
                                    <div class="tag-links">
                                        <span>Tag:</span>
                                        <a href="#">Pendidikan</a>
                                        <a href="#">Kegiatan Sekolah</a>
                                        <a href="#">Kesiswaan</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4">
                        <!--=== Sidebar widget Area ===-->
                        <div class="sidebar-widget-area mb-20">
                            <!--===  Sidebar Widget  ===-->
                            <div class="sidebar-widget sidebar-search-widget mb-30" data-aos="fade-up" data-aos-duration="600">
                                <div class="widget-content">
                                    <form>
                                        <div class="form-group">
                                            <input type="search" class="form_control" placeholder="Enter Keyword" name="search" required>
                                            <button class="search-btn"><i class="far fa-search"></i></button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <!--===  Sidebar Widget  ===-->
                            <div class="sidebar-widget sidebar-nav-widget mb-30" data-aos="fade-up" data-aos-duration="800">
                                <h4 class="widget-title">Kategori Berita</h4>
                                <div class="widget-content">
                                    <ul>
                                        <li><a href="#">Kegiatan Sekolah <span><i class="far fa-angle-right"></i></span></a></li>
                                        <li><a href="#">Akademik<span><i class="far fa-angle-right"></i></span></a></li>
                                        <li><a href="#">Prestasi Siswa<span><i class="far fa-angle-right"></i></span></a></li>
                                        <li><a href="#">Ekstrakurikuler<span><i class="far fa-angle-right"></i></span></a></li>
                                        <li><a href="#">Pengumuman<span><i class="far fa-angle-right"></i></span></a></li>
                                        <li><a href="#">Kesiswaan<span><i class="far fa-angle-right"></i></span></a></li>
                                    </ul>
                                </div>
                            </div>
                            <!--=== Sidebar Widget ===-->
                            <div class="sidebar-widget sidebar-post-widget mb-40" data-aos="fade-up" data-aos-duration="1000">
                                <h4 class="widget-title">Berita Terbaru</h4>
                                <div class="widget-content">
                                    <ul class="recent-post-list">
                                        <li class="post-thumbnail-content mb-4">
                                            <img src="{{ asset('landing/images/innerpage/blog/post-thumb1.jpg') }}" alt="post thumb">
                                            <div class="post-title-date">
                                                <span class="posted-on">15 November 2026</span>
                                                <h6><a href="#">Pelaksanaan Upacara Bendera di Lingkungan Sekolah</a></h6>
                                            </div>
                                        </li>
                                        <li class="post-thumbnail-content mb-4">
                                            <img src="{{ asset('landing/images/innerpage/blog/post-thumb2.jpg') }}" alt="post thumb">
                                            <div class="post-title-date">
                                                <span class="posted-on">12 November 2026</span>
                                                <h6><a href="#">Kegiatan Pembelajaran Aktif dan Interaktif</a></h6>
                                            </div>
                                        </li>
                                        <li class="post-thumbnail-content mb-4">
                                            <img src="{{ asset('landing/images/innerpage/blog/post-thumb3.jpg') }}" alt="post thumb">
                                            <div class="post-title-date">
                                                <span class="posted-on">10 November 2026</span>
                                                <h6><a href="#">Pengembangan Minat dan Bakat melalui Ekstrakurikuler</a></h6>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <!--=== Sidebar Widget ===-->
                            <div class="sidebar-widget sidebar-tag-widget mb-30" data-aos="fade-up" data-aos-duration="1200">
                                <h4 class="widget-title">Tag Berita</h4>
                                <div class="widget-content">
                                    <a href="#">Pendidikan</a>
                                    <a href="#">Sekolah</a>
                                    <a href="#">Siswa</a>
                                    <a href="#">Guru</a>
                                    <a href="#">Akademik</a>
                                    <a href="#">Kegiatan</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection