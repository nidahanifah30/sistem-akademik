<div class="left-sidebar">
    <!-- LOGO -->
    <div class="brand">
        <a href="{{ route('admin.dashboard') }}" class="logo">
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
            <img src="{{ asset('admin/images/users/user-4.jpg') }}" alt="user" class="rounded-circle thumb-md">
            <span class="online-icon position-absolute end-0"><i class="mdi mdi-record text-success"></i></span>
        </div>
        <div class="media-body ms-2 user-detail align-self-center">
            <h5 class="font-14 m-0 fw-bold">Admin</h5>  
            <p class="opacity-50 mb-0">Administrator</p>          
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

                    {{-- DASHBOARD --}}
                    <li class="menu-label mt-0 text-primary font-12 fw-semibold">
                        MENU UTAMA
                        <br>
                        <span class="font-10 text-secondary fw-normal">Sistem Akademik SMA</span>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.dashboard') }}">
                            <i class="ti ti-home menu-icon"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>


                    {{-- MANAJEMEN DATA --}}
                    <li class="menu-label mt-2 text-primary font-12 fw-semibold">
                        MANAJEMEN DATA
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#sidebarDataMaster"
                            data-bs-toggle="collapse" role="button"
                            aria-expanded="false" aria-controls="sidebarDataMaster">

                            <i class="ti ti-database menu-icon"></i>
                            <span>Data Master</span>
                        </a>

                        <div class="collapse" id="sidebarDataMaster">
                            <ul class="nav flex-column">

                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('admin.student.index') }}">
                                        <i class="ti ti-users menu-icon"></i>
                                        <span>Data Siswa</span>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('admin.teacher.index') }}">
                                        <i class="ti ti-user menu-icon"></i>
                                        <span>Data Guru</span>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('admin.class.index') }}">
                                        <i class="ti ti-school menu-icon"></i>
                                        <span>Data Kelas</span>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('admin.subject.index') }}">
                                        <i class="ti ti-book menu-icon"></i>
                                        <span>Mata Pelajaran</span>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('admin.academic-year.index') }}">
                                        <i class="ti ti-calendar menu-icon"></i>
                                        <span>Tahun Ajaran</span>
                                    </a>
                                </li>

                            </ul>
                        </div>
                    </li>


                    {{-- AKADEMIK --}}
                    <li class="menu-label mt-2 text-primary font-12 fw-semibold">
                        AKADEMIK
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#sidebarAkademik"
                            data-bs-toggle="collapse" role="button"
                            aria-expanded="false" aria-controls="sidebarAkademik">

                            <i class="ti ti-book menu-icon"></i>
                            <span>Akademik</span>
                        </a>

                        <div class="collapse" id="sidebarAkademik">
                            <ul class="nav flex-column">

                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('admin.schedule.index') }}">
                                        <i class="ti ti-calendar-event menu-icon"></i>
                                        <span>Jadwal Pelajaran</span>
                                    </a>
                                </li>

                            </ul>
                        </div>
                    </li>


                    {{-- KEGIATAN AKADEMIK --}}
                    <li class="menu-label mt-2 text-primary font-12 fw-semibold">
                        KEGIATAN AKADEMIK
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#sidebarPresensi"
                            data-bs-toggle="collapse" role="button"
                            aria-expanded="false" aria-controls="sidebarPresensi">

                            <i class="ti ti-clipboard-check menu-icon"></i>
                            <span>Presensi</span>
                        </a>

                        <div class="collapse" id="sidebarPresensi">
                            <ul class="nav flex-column">

                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('admin.attendance.index') }}">
                                        <i class="ti ti-list-check menu-icon"></i>
                                        <span>Data Presensi</span>
                                    </a>
                                </li>

                            </ul>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#sidebarPenilaian"
                            data-bs-toggle="collapse" role="button"
                            aria-expanded="false" aria-controls="sidebarPenilaian">

                            <i class="ti ti-report-analytics menu-icon"></i>
                            <span>Penilaian</span>
                        </a>

                        <div class="collapse" id="sidebarPenilaian">
                            <ul class="nav flex-column">

                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('admin.assessment.index') }}">
                                        <i class="ti ti-clipboard-list menu-icon"></i>
                                        <span>Data Nilai</span>
                                    </a>
                                </li>

                            </ul>
                        </div>
                    </li>


                    {{-- KEUANGAN --}}
                    <li class="menu-label mt-2 text-primary font-12 fw-semibold">
                        KEUANGAN
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#sidebarKeuangan"
                            data-bs-toggle="collapse" role="button"
                            aria-expanded="false" aria-controls="sidebarKeuangan">

                            <i class="ti ti-wallet menu-icon"></i>
                            <span>SPP</span>
                        </a>

                        <div class="collapse" id="sidebarKeuangan">
                            <ul class="nav flex-column">

                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('admin.tagihan-spp.index') }}">
                                        <i class="ti ti-file-invoice menu-icon"></i>
                                        <span>Tagihan SPP</span>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('admin.pembayaran-spp.index') }}">
                                        <i class="ti ti-cash menu-icon"></i>
                                        <span>Pembayaran SPP</span>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('admin.pembayaran-spp.report') }}">
                                        <i class="ti ti-chart-bar menu-icon"></i>
                                        <span>Laporan Pembayaran</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </div><!--end sidebarCollapse-->
        </div>
    </div>    
</div>
<!-- end left-sidenav-->