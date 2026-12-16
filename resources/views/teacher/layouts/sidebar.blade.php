<div class="left-sidebar">
    <!-- LOGO -->
    <div class="brand">
        <a href="{{ route('teacher.dashboard') }}" class="logo">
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
                src="{{ Auth::user()->guru?->foto
                    ? asset('storage/foto-guru/' . Auth::user()->guru->foto)
                    : asset('admin/images/users/user-4.jpg') }}"
                alt="Foto Guru"
                class="rounded-circle thumb-md"
                style="width: 45px; height: 45px; object-fit: cover;">
            <span class="online-icon position-absolute end-0"><i class="mdi mdi-record text-success"></i></span>
        </div>
        <div class="media-body ms-2 user-detail align-self-center">
            <h5 class="font-14 m-0 fw-bold">{{ Auth::user()->guru?->nama ?? Auth::user()->name }}</h5>  
            <p class="opacity-50 mb-0">Guru</p>          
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
                        <a class="nav-link" href="{{ route('teacher.dashboard') }}">
                            <i class="ti ti-home menu-icon"></i>
                            <span>Dashboard</span>
                        </a>
                    </li><!--end nav-item-->

                    <!-- PEMBELAJARAN -->
                    <li class="menu-label mt-2 text-primary font-12 fw-semibold">PEMBELAJARAN</li>
                    <!-- Pembelajaran -->
                    <li class="nav-item">
                        <a class="nav-link" href="#sidebarPembelajaran" data-bs-toggle="collapse" role="button"
                            aria-expanded="false" aria-controls="sidebarPembelajaran">
                            <i class="ti ti-book-2 menu-icon"></i>
                            <span>Pembelajaran</span>
                        </a>
                        <div class="collapse " id="sidebarPembelajaran">
                            <ul class="nav flex-column">
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('teacher.schedule.index') }}">Jadwal Mengajar</a>
                                </li><!--end nav-item-->
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('teacher.school-class.index') }}">Kelas Saya</a>
                                </li><!--end nav-item-->
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('teacher.student.index') }}">Data Siswa</a>
                                </li><!--end nav-item-->
                            </ul><!--end nav-->
                        </div><!--end sidebarPembelajaran-->
                    </li><!--end nav-item-->

                    <!-- KEGIATAN AKADEMIK -->
                    <li class="menu-label mt-2 text-primary font-12 fw-semibold">KEGIATAN AKADEMIK</li>
                    <!-- PRESENSI -->
                    <li class="nav-item">
                        <a class="nav-link" href="#sidebarAkademik" data-bs-toggle="collapse" role="button"
                            aria-expanded="false" aria-controls="sidebarAkademik">
                            <i class="ti ti-clipboard-check menu-icon"></i>
                            <span>Presensi</span>
                        </a>
                        <div class="collapse " id="sidebarAkademik">
                            <ul class="nav flex-column">
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('teacher.attendance.index') }}">Input Presensi</a>
                                </li><!--end nav-item-->
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('teacher.attendance.report') }}">Rekap Presensi</a>
                                </li><!--end nav-item-->
                            </ul><!--end nav-->
                        </div><!--end sidebarAkademik-->
                    </li><!--end nav-item-->

                    <!-- PENILAIAN -->
                    <li class="nav-item">
                        <a class="nav-link" href="#sidebarPenilaian" data-bs-toggle="collapse" role="button"
                            aria-expanded="false" aria-controls="sidebarPenilaian">
                            <i class="ti ti-report-analytics menu-icon"></i>
                            <span>Penilaian</span>
                        </a>
                        <div class="collapse " id="sidebarPenilaian">
                            <ul class="nav flex-column">
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('teacher.assessment.index') }}">Input Nilai</a>
                                </li><!--end nav-item-->
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('teacher.assessment.report') }}">Rekap Nilai</a>
                                </li><!--end nav-item-->
                            </ul><!--end nav-->
                        </div><!--end sidebarPenilaian-->
                    </li><!--end nav-item-->

                    <!-- PROFIL -->
                    <li class="menu-label mt-2 text-primary font-12 fw-semibold">PROFIL</li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('teacher.profile.index') }}">
                            <i class="ti ti-calendar menu-icon"></i>
                            <span>Profil Saya</span>
                        </a>
                    </li><!--end nav-item-->
                </ul>
            </div><!--end sidebarCollapse-->
        </div>
    </div>    
</div>
<!-- end left-sidenav-->