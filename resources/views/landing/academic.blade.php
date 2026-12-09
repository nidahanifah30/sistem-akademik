@extends('landing.layouts.app')

@section('content')
    <style>
        .academic-page {
            --academic-navy: #142c4e;
            --academic-blue: #1d5b91;
            --academic-teal: #20a58b;
            --academic-ink: #26364a;
            --academic-muted: #708096;
            --academic-surface: #f4f7fb;
            color: var(--academic-ink);
            overflow: hidden;
        }

        .academic-page .academic-hero {
            position: relative;
            padding: 92px 0 96px;
            background:
                radial-gradient(ellipse at 82% 18%, rgba(52, 179, 157, .18), transparent 30%),
                linear-gradient(125deg, #102746 0%, #173c65 58%, #1d5b75 100%);
            color: #fff;
        }

        .academic-page .academic-hero::after {
            position: absolute;
            right: -130px;
            bottom: -240px;
            width: 520px;
            height: 520px;
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 50%;
            content: "";
            box-shadow: 0 0 0 42px rgba(255, 255, 255, .025), 0 0 0 86px rgba(255, 255, 255, .025);
        }

        .academic-page .academic-hero-content,
        .academic-page .academic-preview {
            position: relative;
            z-index: 1;
        }

        .academic-page .academic-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 20px;
            color: #9de3d5;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.8px;
            text-transform: uppercase;
        }

        .academic-page .academic-eyebrow::before {
            width: 24px;
            height: 2px;
            background: currentColor;
            content: "";
        }

        .academic-page .academic-hero h1 {
            max-width: 610px;
            margin: 0 0 20px;
            color: #fff;
            font-size: clamp(36px, 5vw, 58px);
            font-weight: 700;
            letter-spacing: -1.7px;
            line-height: 1.12;
        }

        .academic-page .academic-hero-copy {
            max-width: 550px;
            margin-bottom: 28px;
            color: rgba(255, 255, 255, .76);
            font-size: 16px;
            line-height: 1.8;
        }

        .academic-page .academic-breadcrumb {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            margin-top: 32px;
            color: rgba(255, 255, 255, .64);
            font-size: 13px;
        }

        .academic-page .academic-breadcrumb a {
            color: #fff;
        }

        .academic-page .academic-breadcrumb i {
            font-size: 10px;
        }

        .academic-page .academic-button {
            display: inline-flex;
            min-height: 52px;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 0 23px;
            border: 0;
            border-radius: 8px;
            background: #42c2a5;
            color: #10314b;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: .35px;
            text-decoration: none;
            transition: transform .2s ease, background .2s ease;
        }

        .academic-page .academic-button:hover {
            transform: translateY(-2px);
            background: #6ad8c0;
            color: #10314b;
        }

        .academic-page .academic-preview {
            max-width: 490px;
            margin: 12px 0 0 auto;
            padding: 13px;
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 15px;
            background: rgba(255, 255, 255, .1);
            box-shadow: 0 25px 70px rgba(3, 19, 38, .25);
            backdrop-filter: blur(12px);
        }

        .academic-page .preview-window {
            overflow: hidden;
            border-radius: 9px;
            background: #fff;
            color: var(--academic-ink);
        }

        .academic-page .preview-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 18px;
            border-bottom: 1px solid #e9eef4;
        }

        .academic-page .preview-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 700;
        }

        .academic-page .preview-brand-icon {
            display: grid;
            width: 33px;
            height: 33px;
            place-items: center;
            border-radius: 9px;
            background: #e7f6f2;
            color: var(--academic-teal);
        }

        .academic-page .preview-tag {
            padding: 6px 9px;
            border-radius: 20px;
            background: #eff8f6;
            color: #238d79;
            font-size: 10px;
            font-weight: 700;
        }

        .academic-page .preview-body {
            padding: 17px 18px 19px;
        }

        .academic-page .preview-heading {
            margin: 0 0 4px;
            color: var(--academic-navy);
            font-size: 17px;
            font-weight: 700;
        }

        .academic-page .preview-caption {
            margin: 0 0 15px;
            color: var(--academic-muted);
            font-size: 11px;
        }

        .academic-page .preview-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 9px;
            margin-bottom: 16px;
        }

        .academic-page .preview-card {
            padding: 11px 10px;
            border: 1px solid #edf1f5;
            border-radius: 7px;
        }

        .academic-page .preview-card i {
            display: block;
            margin-bottom: 9px;
            color: var(--academic-blue);
            font-size: 13px;
        }

        .academic-page .preview-card strong,
        .academic-page .preview-card span {
            display: block;
        }

        .academic-page .preview-card strong {
            color: var(--academic-navy);
            font-size: 11px;
        }

        .academic-page .preview-card span {
            margin-top: 3px;
            color: var(--academic-muted);
            font-size: 9px;
        }

        .academic-page .preview-schedule {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 11px 12px;
            border-radius: 7px;
            background: #f5f8fb;
        }

        .academic-page .schedule-time {
            min-width: 45px;
            color: var(--academic-blue);
            font-size: 10px;
            font-weight: 700;
        }

        .academic-page .schedule-line {
            width: 3px;
            height: 29px;
            border-radius: 3px;
            background: var(--academic-teal);
        }

        .academic-page .schedule-info strong,
        .academic-page .schedule-info span {
            display: block;
        }

        .academic-page .schedule-info strong {
            color: var(--academic-navy);
            font-size: 11px;
        }

        .academic-page .schedule-info span {
            margin-top: 3px;
            color: var(--academic-muted);
            font-size: 9px;
        }

        .academic-page .academic-section {
            padding: 88px 0;
        }

        .academic-page .academic-section-muted {
            background: var(--academic-surface);
        }

        .academic-page .academic-section-heading {
            max-width: 670px;
            margin: 0 auto 43px;
            text-align: center;
        }

        .academic-page .academic-section-heading .academic-eyebrow {
            margin-bottom: 12px;
            color: var(--academic-teal);
        }

        .academic-page .academic-section-heading h2 {
            margin: 0 0 13px;
            color: var(--academic-navy);
            font-size: clamp(28px, 3.5vw, 40px);
            font-weight: 700;
            letter-spacing: -1px;
            line-height: 1.2;
        }

        .academic-page .academic-section-heading p {
            margin: 0;
            color: var(--academic-muted);
            font-size: 15px;
            line-height: 1.8;
        }

        .academic-page .academic-feature {
            height: 100%;
            padding: 27px 24px;
            border: 1px solid #e8edf2;
            border-radius: 12px;
            background: #fff;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .academic-page .academic-feature:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 35px rgba(20, 44, 78, .09);
        }

        .academic-page .academic-feature-icon {
            display: grid;
            width: 48px;
            height: 48px;
            margin-bottom: 20px;
            place-items: center;
            border-radius: 11px;
            background: #eaf5f8;
            color: var(--academic-blue);
            font-size: 18px;
        }

        .academic-page .academic-feature:nth-child(2) .academic-feature-icon,
        .academic-page .academic-feature:nth-child(4) .academic-feature-icon {
            background: #e9f7f3;
            color: #19967d;
        }

        .academic-page .academic-feature h3 {
            margin: 0 0 9px;
            color: var(--academic-navy);
            font-size: 17px;
            font-weight: 700;
        }

        .academic-page .academic-feature p {
            margin: 0;
            color: var(--academic-muted);
            font-size: 13px;
            line-height: 1.75;
        }

        .academic-page .academic-flow {
            position: relative;
            height: 100%;
            padding: 25px 23px 24px;
            border-radius: 11px;
            background: #fff;
            box-shadow: 0 8px 26px rgba(20, 44, 78, .05);
        }

        .academic-page .academic-flow-number {
            display: inline-grid;
            width: 37px;
            height: 37px;
            margin-bottom: 16px;
            place-items: center;
            border-radius: 10px;
            background: var(--academic-navy);
            color: #fff;
            font-size: 13px;
            font-weight: 700;
        }

        .academic-page .academic-flow h3 {
            margin: 0 0 8px;
            color: var(--academic-navy);
            font-size: 16px;
            font-weight: 700;
        }

        .academic-page .academic-flow p {
            margin: 0;
            color: var(--academic-muted);
            font-size: 13px;
            line-height: 1.7;
        }

        .academic-page .academic-cta {
            position: relative;
            overflow: hidden;
            padding: 42px 45px;
            border-radius: 14px;
            background: linear-gradient(115deg, #16375e, #1d5b75);
            color: #fff;
        }

        .academic-page .academic-cta::after {
            position: absolute;
            top: -90px;
            right: -50px;
            width: 250px;
            height: 250px;
            border: 1px solid rgba(255, 255, 255, .16);
            border-radius: 50%;
            content: "";
            box-shadow: 0 0 0 28px rgba(255, 255, 255, .035), 0 0 0 58px rgba(255, 255, 255, .035);
        }

        .academic-page .academic-cta-content {
            position: relative;
            z-index: 1;
        }

        .academic-page .academic-cta h2 {
            margin: 0 0 10px;
            color: #fff;
            font-size: clamp(23px, 3vw, 31px);
            font-weight: 700;
        }

        .academic-page .academic-cta p {
            max-width: 610px;
            margin: 0;
            color: rgba(255, 255, 255, .75);
            font-size: 14px;
            line-height: 1.7;
        }

        @media (max-width: 991.98px) {
            .academic-page .academic-hero {
                padding: 70px 0 76px;
            }

            .academic-page .academic-preview {
                max-width: 560px;
                margin: 45px auto 0;
            }
        }

        @media (max-width: 767.98px) {
            .academic-page .academic-section {
                padding: 65px 0;
            }

            .academic-page .academic-cta {
                padding: 30px 25px;
            }
        }

        @media (max-width: 420px) {
            .academic-page .preview-topbar,
            .academic-page .preview-body {
                padding-right: 12px;
                padding-left: 12px;
            }

            .academic-page .preview-cards {
                gap: 6px;
            }

            .academic-page .preview-card {
                padding: 9px 7px;
            }
        }
    </style>

    <main class="academic-page">
        <section class="academic-hero">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-7">
                        <div class="academic-hero-content">
                            <span class="academic-eyebrow">Sistem Informasi Akademik SMA</span>
                            <h1>Semua informasi akademik, lebih mudah diakses.</h1>
                            <p class="academic-hero-copy">Satu ruang terintegrasi untuk mendukung kegiatan belajar mengajar, menghubungkan sekolah, guru, dan siswa dalam perjalanan pendidikan yang lebih terarah.</p>
                            <a href="{{ route('contact') }}" class="academic-button">Hubungi Sekolah <i class="far fa-arrow-right"></i></a>
                            <nav class="academic-breadcrumb" aria-label="Breadcrumb">
                                <a href="{{ route('home') }}">Beranda</a>
                                <i class="far fa-chevron-right" aria-hidden="true"></i>
                                <span aria-current="page">Akademik</span>
                            </nav>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="academic-preview" aria-label="Pratinjau portal akademik">
                            <div class="preview-window">
                                <div class="preview-topbar">
                                    <div class="preview-brand">
                                        <span class="preview-brand-icon"><i class="fas fa-graduation-cap"></i></span>
                                        <span>Portal Akademik</span>
                                    </div>
                                    <span class="preview-tag">SMA</span>
                                </div>
                                <div class="preview-body">
                                    <h2 class="preview-heading">Aktivitas Akademik</h2>
                                    <p class="preview-caption">Informasi penting dalam satu tempat</p>
                                    <div class="preview-cards">
                                        <div class="preview-card">
                                            <i class="far fa-calendar-alt"></i>
                                            <strong>Jadwal</strong>
                                            <span>Kegiatan belajar</span>
                                        </div>
                                        <div class="preview-card">
                                            <i class="fas fa-clipboard-check"></i>
                                            <strong>Presensi</strong>
                                            <span>Kehadiran siswa</span>
                                        </div>
                                        <div class="preview-card">
                                            <i class="fas fa-chart-line"></i>
                                            <strong>Hasil Belajar</strong>
                                            <span>Perkembangan siswa</span>
                                        </div>
                                    </div>
                                    <div class="preview-schedule">
                                        <span class="schedule-time"><i class="far fa-clock"></i></span>
                                        <span class="schedule-line" aria-hidden="true"></span>
                                        <span class="schedule-info">
                                            <strong>Informasi kegiatan sekolah</strong>
                                            <span>Jadwal, agenda, dan pengumuman akademik</span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="academic-section">
            <div class="container">
                <div class="academic-section-heading">
                    <span class="academic-eyebrow">Layanan Akademik</span>
                    <h2>Dirancang untuk mendukung setiap langkah belajar</h2>
                    <p>Informasi akademik tersusun rapi agar siswa, guru, dan sekolah dapat menjalankan kegiatan pendidikan dengan lebih efektif.</p>
                </div>
                <div class="row g-4">
                    <div class="col-md-6 col-xl-3">
                        <article class="academic-feature">
                            <span class="academic-feature-icon"><i class="fas fa-book-open"></i></span>
                            <h3>Kurikulum &amp; Kelas</h3>
                            <p>Informasi mata pelajaran dan pengelompokan kelas untuk mendukung proses belajar di setiap tingkat.</p>
                        </article>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <article class="academic-feature">
                            <span class="academic-feature-icon"><i class="far fa-calendar-alt"></i></span>
                            <h3>Jadwal Pelajaran</h3>
                            <p>Jadwal kegiatan belajar yang membantu guru dan siswa mempersiapkan aktivitas harian.</p>
                        </article>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <article class="academic-feature">
                            <span class="academic-feature-icon"><i class="fas fa-user-check"></i></span>
                            <h3>Kehadiran Siswa</h3>
                            <p>Pencatatan presensi untuk membantu sekolah memantau keikutsertaan siswa dalam pembelajaran.</p>
                        </article>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <article class="academic-feature">
                            <span class="academic-feature-icon"><i class="fas fa-award"></i></span>
                            <h3>Evaluasi Belajar</h3>
                            <p>Pengelolaan hasil penilaian sebagai bagian dari pemantauan perkembangan akademik siswa.</p>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="academic-section academic-section-muted">
            <div class="container">
                <div class="academic-section-heading">
                    <span class="academic-eyebrow">Pengelolaan Terpadu</span>
                    <h2>Kolaborasi yang membuat pendidikan lebih terarah</h2>
                    <p>Dengan informasi yang terorganisir, seluruh warga sekolah dapat menjalankan perannya dan berfokus pada kemajuan belajar.</p>
                </div>
                <div class="row g-4">
                    <div class="col-md-4">
                        <article class="academic-flow">
                            <span class="academic-flow-number">01</span>
                            <h3>Data terorganisir</h3>
                            <p>Informasi kelas, mata pelajaran, dan kegiatan akademik dikelola dalam satu sistem.</p>
                        </article>
                    </div>
                    <div class="col-md-4">
                        <article class="academic-flow">
                            <span class="academic-flow-number">02</span>
                            <h3>Pembelajaran terpantau</h3>
                            <p>Jadwal, kehadiran, dan kegiatan belajar dapat menjadi bagian dari pemantauan sekolah.</p>
                        </article>
                    </div>
                    <div class="col-md-4">
                        <article class="academic-flow">
                            <span class="academic-flow-number">03</span>
                            <h3>Perkembangan didukung</h3>
                            <p>Informasi evaluasi membantu mendukung proses belajar dan perkembangan setiap siswa.</p>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="academic-section">
            <div class="container">
                <div class="academic-cta">
                    <div class="academic-cta-content row align-items-center g-4">
                        <div class="col-lg-8">
                            <h2>Membangun pengalaman belajar yang lebih baik.</h2>
                            <p>Kenali lebih jauh lingkungan, tenaga pendidik, dan komitmen sekolah dalam mendukung masa depan siswa.</p>
                        </div>
                        <div class="col-lg-4 text-lg-end">
                            <a href="{{ route('about') }}" class="academic-button">Lihat Profil Sekolah <i class="far fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
