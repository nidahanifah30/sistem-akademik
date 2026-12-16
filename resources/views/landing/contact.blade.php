@extends('landing.layouts.app')
@section('content')
    <main>
        <!--======  Start Page Hero Section  ======-->
        <section class="page-hero bg_cover p-r z-1" style="background-image: url({{ asset('landing/images/innerpage/bg/ruang.png') }});">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="page-content text-center">
                            <h1>hubungi Kami</h1>
                            <ul>
                                <li><a href="{{ route('home') }}">Beranda</a></li>
                                <li>Kontak</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section><!--======  End Page Hero Section  ======-->
        <!--======  Start Contact Info Section  ======-->
        <section class="bizzen-contact-info-sec pt-105">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <!--=== Section Title ===-->
                        <div class="section-title text-center mb-50">
                            <h2>Informasi Kontak Sekolah</h2>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-xl-4 col-md-6 col-sm-12">
                        <!--=== Bizzen Info Box ===-->
                        <div class="bizzen-info-left-box mb-40">
                            <div class="icon">
                                <i class="far fa-map-marker-alt"></i>
                            </div>
                            <div class="content">
                                <h5>Alamat Sekolah</h5>
                                <p>Jl. Gajah Raya No.40, Siwalan, Kec. Gayamsari, Kota Semarang, Jawa Tengah 50162</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6 col-sm-12">
                        <!--=== Bizzen Info Box ===-->
                        <div class="bizzen-info-left-box mb-40">
                            <div class="icon">
                                <i class="far fa-phone-alt"></i>
                            </div>
                            <div class="content">
                                <h5>Nomor Kontak</h5>
                                <p><span>Mobile: <a href="tel:+6282131406996">082131406996</a></span></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6 col-sm-12">
                        <!--=== Bizzen Info Box ===-->
                        <div class="bizzen-info-left-box mb-40">
                            <div class="icon">
                                <i class="far fa-clock"></i>
                            </div>
                            <div class="content">
                                <h5>Waktu Buka</h5>
                                <p>Senin - Sabtu: 07:00 - 15:00</p>
                                <p>Minggu: Tutup</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section><!--======  End Contact Info Section  ======-->
        <!--======  Start Contact Section  ======-->
        <section class="bizzen-contact_two pt-80 pb-120">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-6 col-lg-10">
                        <!--=== Map Box ===-->
                        <div class="map-box mb-5 mb-xl-0"
                            data-aos="fade-up"
                            data-aos-duration="1300">

                            <iframe
                                src="https://www.google.com/maps?q=-6.9882802548149,110.43559954292&output=embed"
                                width="100%"
                                height="800"
                                style="border:0;"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>

                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-10">
                        <!--=== Contact Wrapper ===-->
                        <div class="contact-wrapper" data-aos="fade-left" data-aos-duration="1400">
                            <h2>Kirim Pesan Kepada Kami</h2>
                            <form id="contact-form" class="contact-form" action="contact.php" method="POST">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <input type="text" class="form_control" placeholder="Nama Lengkap" name="name" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <input type="email" class="form_control" placeholder="Alamat Email" name="email" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <input type="text" class="form_control" placeholder="Nomor Telepon" name="phone" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <textarea class="form_control" placeholder="Tulis pesan atau pertanyaan Anda..." name="message" rows="5" cols="8"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <button class="theme-btn style-one">Kirim Pesan <i class="far fa-arrow-right"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section><!--======  End Contact Section  ======-->
    </main>
@endsection