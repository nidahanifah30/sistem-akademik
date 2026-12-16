<div class="left-sidebar">
    <!-- LOGO -->
    <div class="brand">
        <a href="{{ route('student.dashboard') }}" class="logo">
            <span>
                <img src="{{ asset('admin/images/logo-sm.png') }}" alt="logo-small" class="logo-sm">
            </span>
            <span>
                <img src="{{ asset('admin/images/logo.png') }}" alt="logo-large" class="logo-lg logo-light">
                <img src="{{ asset('admin/images/logo-dark.png') }}" alt="logo-large" class="logo-lg logo-dark">
            </span>
        </a>
    </div>
    <div class="sidebar-user-pro media border-end">                    
        <div class="position-relative mx-auto">
            <img
                src="{{ Auth::user()->siswa?->foto
                    ? asset('storage/foto-siswa/' . Auth::user()->siswa->foto)
                    : asset('admin/images/users/user-4.jpg') }}"
                alt="Foto Siswa"
                class="rounded-circle thumb-md"
                style="width: 45px; height: 45px; object-fit: cover;">
            <span class="online-icon position-absolute end-0"><i class="mdi mdi-record text-success"></i></span>
        </div>
        <div class="media-body ms-2 user-detail align-self-center">
            <h5 class="font-14 m-0 fw-bold">{{ Auth::user()->siswa?->nama ?? Auth::user()->name }}</h5>  
            <p class="opacity-50 mb-0">Siswa</p>          
        </div>                    
    </div>
    <div class="border-end">
        <ul class="nav nav-tabs menu-tab nav-justified" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="tab" href="#Main" role="tab" aria-selected="true">M<span>ain</span></a>
            </li>
        </ul>
    </div>
    <!-- Tab panes -->
    <!--end logo-->
    <div class="menu-content h-100" data-simplebar>
        <div class="menu-body navbar-vertical">
            <div class="collapse navbar-collapse tab-content" id="sidebarCollapse">
                <!-- Navigation -->
                <ul class="navbar-nav tab-pane active" id="Main" role="tabpanel">
                    <li class="menu-label mt-0 text-primary font-12 fw-semibold">MENU UTAMA<br><span class="font-10 text-secondary fw-normal">Unique Dashboard</span></li>                    
                    <!-- DASHBOARD -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('student.dashboard') }}">
                            <i class="ti ti-home menu-icon"></i>
                            <span>Dashboard</span>
                        </a>
                    </li><!--end nav-item-->
                    <!-- KEGIATAN AKADEMIK -->
                    <li class="menu-label mt-2 text-primary font-12 fw-semibold">KEGIATAN AKADEMIK</li>
                    <!-- PRESENSI -->
                    <li class="nav-item">
                        <a class="nav-link" href="#sidebarAkademik" data-bs-toggle="collapse" role="button"
                            aria-expanded="false" aria-controls="sidebarAkademik">
                            <i class="ti ti-book-2 menu-icon"></i>
                            <span>Akademik</span>
                        </a>
                        <div class="collapse " id="sidebarAkademik">
                            <ul class="nav flex-column">
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('student.schedule.index') }}">Jadwal Pelajaran</a>
                                </li><!--end nav-item-->
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('student.assessment.index') }}">Nilai Akademik</a>
                                </li><!--end nav-item-->
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('student.assessment.report') }}">Rekap Akademik</a>
                                </li><!--end nav-item-->
                            </ul><!--end nav-->
                        </div><!--end sidebarAkademik-->
                    </li><!--end nav-item-->

                    <!-- KEHADIRAN -->
                    <li class="menu-label mt-2 text-primary font-12 fw-semibold">KEHADIRAN</li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('student.attendance.index') }}">
                            <i class="ti ti-calendar menu-icon"></i>
                            <span>Presensi Saya</span>
                        </a>
                    </li><!--end nav-item-->

                    <!-- PEMBAYARAN -->
                    <li class="menu-label mt-2 text-primary font-12 fw-semibold">
                        PEMBAYARAN
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('student.tagihan-spp.index') }}">
                            <i class="ti ti-wallet menu-icon"></i>
                            <span>Tagihan SPP</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('student.riwayat-pembayaran.index') }}">
                            <i class="ti ti-receipt menu-icon"></i>
                            <span>Riwayat Pembayaran</span>
                        </a>
                    </li>

                    <!-- PROFIL -->
                    <li class="menu-label mt-2 text-primary font-12 fw-semibold">PROFIL</li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('student.profile.index') }}">
                            <i class="ti ti-user menu-icon"></i>
                            <span>Profil Saya</span>
                        </a>
                    </li><!--end nav-item-->
                </ul>
            </div><!--end sidebarCollapse-->
        </div>
    </div>    
</div>
<!-- end left-sidenav-->