<footer class="main-footer">
    <div class="footer-shape"><img src="{{ asset('landing/images/footer/footer-shape.png') }}" alt="footer shape"></div>
    <!--=== Footer Widget Wrapper ===-->
    <div class="footer-widget-wrapper">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <!--=== Footer Widget ===-->
                    <div class="footer-widget footer-about-widget pt-100" data-aos="fade-up" data-aos-duration="800">
                        <div class="widget-content">
                            <div class="footer-logo mb-20">
                                <a href="{{ route('home') }}"><img src="{{ asset('landing/images/home-one/logo/logo-sistem.png') }}" alt="Logo EduSchool"></a>
                            </div>
                            <p class="mb-20">EduSchool merupakan sistem informasi akademik berbasis web yang membantu pengelolaan data akademik serta memudahkan guru dan siswa dalam mengakses informasi sekolah.</p>
                            <form>
                                <div class="form-group">
                                    <input type="email" class="form_control" placeholder="Enter Email Address" name="email" required>
                                    <button class="submit-btn"><i class="far fa-paper-plane"></i></button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <!--=== Footer Widget Wrap ===-->
                    <div class="footer-widget-inner">
                        <!--=== Footer Top ===-->
                        <div class="footer-top" data-aos="fade-up" data-aos-duration="1000">
                            <div class="big-text">Mendukung Pendidikan Melalui Teknologi Digital</div>
                        </div>
                        <div class="footer-widget-area">
                            <div class="row">
                                <div class="col-md-4">
                                    <!--=== Footer Widget ===-->
                                    <div class="footer-widget footer-contact-info-widget mb-40" data-aos="fade-up" data-aos-duration="1200">
                                        <div class="widget-content">
                                            <h6>Alamat Sekolah</h6>
                                            <ul>
                                                <li>
                                                    Jl. Gajah Raya No.40, Siwalan, Kec. Gayamsari, Kota Semarang, Jawa Tengah 50162
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <!--=== Footer Widget ===-->
                                    <div class="footer-widget footer-contact-info-widget mb-40" data-aos="fade-up" data-aos-duration="1400">
                                        <div class="widget-content">
                                            <h6>Hubungi Kami</h6>
                                            <ul>
                                                <li>
                                                    <a href="tel:+6282131406996">082131406996</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <!--=== Footer Widget ===-->
                                    <div class="footer-widget footer-social-widget mb-40" data-aos="fade-up" data-aos-duration="1600">
                                        <h4 class="widget-title">Follow Us:</h4>
                                        <div class="widget-content">
                                            <div class="social-box">
                                                <a href="#"><i class="fab fa-instagram"></i></a>
                                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                                <a href="#"><i class="fab fa-youtube"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('shared.school-map')
    <!--=== Copyright Area ===-->
    <div class="copyright-area">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <!--=== Copyright Text ===-->
                    <div class="copyright-text text-md-start text-center">
                        <p>&copy; {{ date('Y') }} EduSchool. All Rights Reserved.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <!--=== Copyright link ===-->
                    <div class="copyright-link text-md-end text-center">
                        <a href="{{ route('home') }}">Beranda</a>
                        <a href="{{ route('about') }}">Profil Sekolah</a>
                        <a href="{{ route('contact') }}">Kontak</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>