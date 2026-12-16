@extends('landing.layouts.app')
@section('content')
    <main>
        <!--======  Start Page Hero Section  ======-->
        <section class="page-hero bg_cover p-r z-1" style="background-image: url({{ asset('landing/images/innerpage/bg/guru.png') }});">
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
        <section class="bizzen-team teacher-gallery pt-115 pb-80">
            <div class="container">
                @php
                    $teachers = [
                        ['name' => 'Nida Hanifah', 'position' => 'Kepala Sekolah', 'image' => 'team-img5.jpg', 'alt' => 'Foto Kepala Sekolah', 'duration' => 1000],
                        ['name' => 'Asepp', 'position' => 'Guru Ekonomi', 'image' => 'team-img6.jpg', 'alt' => 'Foto tenaga pendidik', 'duration' => 1200],
                        ['name' => 'Ujang', 'position' => 'Guru Sejarah', 'image' => 'team-img7.jpg', 'alt' => 'Foto tenaga pendidik', 'duration' => 1400],
                        ['name' => 'Siti', 'position' => 'Guru Bahasa Indonesia', 'image' => 'team-img8.jpg', 'alt' => 'Foto tenaga pendidik', 'duration' => 1600],
                        ['name' => 'Bayu', 'position' => 'Guru Informatika', 'image' => 'team-img9.jpg', 'alt' => 'Foto tenaga pendidik', 'duration' => 1800],
                        ['name' => 'Aurel', 'position' => 'Guru Bahasa Inggris', 'image' => 'team-img10.jpg', 'alt' => 'Foto tenaga pendidik', 'duration' => 2000],
                        ['name' => 'Anton', 'position' => 'Guru Matematika', 'image' => 'team-img1.jpg', 'alt' => 'Foto tenaga pendidik', 'duration' => 1200],
                        ['name' => 'Bagas', 'position' => 'Guru Fisika', 'image' => 'team-img2.jpg', 'alt' => 'Foto tenaga pendidik', 'duration' => 1200],
                        ['name' => 'Joko', 'position' => 'Guru Kimia', 'image' => 'team-img3.jpg', 'alt' => 'Foto tenaga pendidik', 'duration' => 1200],
                        ['name' => 'Rina', 'position' => 'Guru Biologi', 'image' => 'team-img4.jpg', 'alt' => 'Foto tenaga pendidik', 'duration' => 1200],
                        ['name' => 'Riski', 'position' => 'Guru Pendidikan Jasmani', 'image' => 'team-img5.jpg', 'alt' => 'Foto tenaga pendidik', 'duration' => 1200],
                        ['name' => 'Hanif', 'position' => 'Guru Pendidikan Pancasila', 'image' => 'team-img6.jpg', 'alt' => 'Foto tenaga pendidik', 'duration' => 1200],
                    ];
                @endphp
                <div class="row">
                    @foreach ($teachers as $teacher)
                        <div class="col-xl-4 col-md-6 col-sm-12">
                            <!--=== Bizzen Team Item ===-->
                            <div class="bizzen-team-item style-one mb-30" data-aos="fade-up" data-aos-duration="{{ $teacher['duration'] }}">
                                <div class="member-image">
                                    <img src="{{ asset('landing/images/innerpage/team/' . $teacher['image']) }}" alt="{{ $teacher['alt'] }}">
                                    <div class="hover-content">
                                        <div class="content-wrap">
                                            <div class="social-box">
                                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                                <a href="#"><i class="fab fa-twitter"></i></a>
                                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                                <a href="#"><i class="fab fa-pinterest-p"></i></a>
                                            </div>
                                            <div class="member-info text-center">
                                                <h4 class="title"><a href="team-details.html">{{ $teacher['name'] }}</a></h4>
                                                <span class="position">{{ $teacher['position'] }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section><!--======  End Team Section  ======-->
    </main>
@endsection
