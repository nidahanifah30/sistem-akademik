@extends('landing.layouts.app')
@section('content')
    <main>
        <!--======  Start Page Hero Section  ======-->
        <section class="page-hero bg_cover p-r z-1" style="background-image: url({{ asset('landing/images/innerpage/bg/page-bg.jpg') }});">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="page-content text-center">
                            <h1>Tenaga Pendidik</h1>
                            <ul>
                                <li><a href="{{ route('home') }}">Beranda</a></li>
                                <li>Tenaga Pendidik</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section><!--======  End Page Hero Section  ======-->
        <!--======  Start Team Section  ======-->
        <section class="bizzen-team pt-115 pb-80">
            <div class="container">
                <div class="row">
                    <div class="col-xl-4 col-md-6 col-sm-12">
                        <!--=== Bizzen Team Item ===-->
                        <div class="bizzen-team-item style-one mb-30" data-aos="fade-up" data-aos-duration="1000">
                            <div class="member-image">
                                <img src="{{ asset('landing/images/innerpage/team/team-img5.jpg') }}" alt="Foto Kepala Sekolah">
                                <div class="hover-content">
                                    <div class="content-wrap">
                                        <div class="social-box">
                                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                                            <a href="#"><i class="fab fa-twitter"></i></a>
                                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                            <a href="#"><i class="fab fa-pinterest-p"></i></a>
                                        </div>
                                        <div class="member-info text-center">
                                            <h4 class="title"><a href="team-details.html">Nida Hanifah</a></h4>
                                            <span class="position">Kepala Sekolah</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6 col-sm-12">
                        <!--=== Bizzen Team Item ===-->
                        <div class="bizzen-team-item style-one mb-30" data-aos="fade-up" data-aos-duration="1200">
                            <div class="member-image">
                                <img src="{{ asset('landing/images/innerpage/team/team-img6.jpg') }}" alt="team image">
                                <div class="hover-content">
                                    <div class="content-wrap">
                                        <div class="social-box">
                                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                                            <a href="#"><i class="fab fa-twitter"></i></a>
                                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                            <a href="#"><i class="fab fa-pinterest-p"></i></a>
                                        </div>
                                        <div class="member-info text-center">
                                            <h4 class="title"><a href="team-details.html">Jenny Wilson</a></h4>
                                            <span class="position">Marketing Coordinator</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6 col-sm-12">
                        <!--=== Bizzen Team Item ===-->
                        <div class="bizzen-team-item style-one mb-30" data-aos="fade-up" data-aos-duration="1400">
                            <div class="member-image">
                                <img src="{{ asset('landing/images/innerpage/team/team-img7.jpg') }}" alt="team image">
                                <div class="hover-content">
                                    <div class="content-wrap">
                                        <div class="social-box">
                                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                                            <a href="#"><i class="fab fa-twitter"></i></a>
                                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                            <a href="#"><i class="fab fa-pinterest-p"></i></a>
                                        </div>
                                        <div class="member-info text-center">
                                            <h4 class="title"><a href="team-details.html">Wade Warren</a></h4>
                                            <span class="position">Marketing Coordinator</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6 col-sm-12">
                        <!--=== Bizzen Team Item ===-->
                        <div class="bizzen-team-item style-one mb-30" data-aos="fade-up" data-aos-duration="1600">
                            <div class="member-image">
                                <img src="{{ asset('landing/images/innerpage/team/team-img8.jpg') }}" alt="team image">
                                <div class="hover-content">
                                    <div class="content-wrap">
                                        <div class="social-box">
                                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                                            <a href="#"><i class="fab fa-twitter"></i></a>
                                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                            <a href="#"><i class="fab fa-pinterest-p"></i></a>
                                        </div>
                                        <div class="member-info text-center">
                                            <h4 class="title"><a href="team-details.html">Luis Carren</a></h4>
                                            <span class="position">Marketing Coordinator</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6 col-sm-12">
                        <!--=== Bizzen Team Item ===-->
                        <div class="bizzen-team-item style-one mb-30" data-aos="fade-up" data-aos-duration="1800">
                            <div class="member-image">
                                <img src="{{ asset('landing/images/innerpage/team/team-img9.jpg') }}" alt="team image">
                                <div class="hover-content">
                                    <div class="content-wrap">
                                        <div class="social-box">
                                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                                            <a href="#"><i class="fab fa-twitter"></i></a>
                                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                            <a href="#"><i class="fab fa-pinterest-p"></i></a>
                                        </div>
                                        <div class="member-info text-center">
                                            <h4 class="title"><a href="team-details.html">David Christ</a></h4>
                                            <span class="position">Marketing Coordinator</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6 col-sm-12">
                        <!--=== Bizzen Team Item ===-->
                        <div class="bizzen-team-item style-one mb-30" data-aos="fade-up" data-aos-duration="2000">
                            <div class="member-image">
                                <img src="{{ asset('landing/images/innerpage/team/team-img10.jpg') }}" alt="team image">
                                <div class="hover-content">
                                    <div class="content-wrap">
                                        <div class="social-box">
                                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                                            <a href="#"><i class="fab fa-twitter"></i></a>
                                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                            <a href="#"><i class="fab fa-pinterest-p"></i></a>
                                        </div>
                                        <div class="member-info text-center">
                                            <h4 class="title"><a href="team-details.html">Hankins Lane</a></h4>
                                            <span class="position">Marketing Coordinator</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section><!--======  End Team Section  ======-->
    </main>
@endsection