@extends('admin.layouts.app')
@section('content')
    <div class="container-fluid">
        <!-- Page-Title -->
        <div class="row">
            <div class="col-sm-12">
                <div class="page-title-box">
                    <div class="float-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Sistem Akademik</a>
                            </li><!--end nav-item-->
                            <li class="breadcrumb-item"><a href="#">Dashboard</a>
                            </li><!--end nav-item-->
                            <li class="breadcrumb-item active">Admin</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Dashboard</h4>
                </div><!--end page-title-box-->
            </div><!--end col-->
        </div>
        <!-- end page title end breadcrumb -->
        
        <div class="row">
            <div class="col-lg-12">
                <div class="row justify-content-center"> 
                    <div class="col-lg-3">
                        <div class="card overflow-hidden">
                            <div class="card-body">
                                <div class="row d-flex">
                                    <div class="col-3">
                                        <i class="ti ti-users font-36 align-self-center text-dark"></i>
                                    </div><!--end col-->
                                    <div class="col-12 ms-auto align-self-center">
                                        <h3 class="text-dark my-0 font-22 fw-bold">{{ $totalSiswa }}</h3>
                                        <p class="text-muted mb-0 fw-semibold">Total Siswa</p>
                                    </div><!--end col-->
                                </div><!--end row-->
                            </div><!--end card-body--> 
                        </div><!--end card-->                                     
                    </div> <!--end col--> 
                    <div class="col-lg-3">
                        <div class="card overflow-hidden">
                            <div class="card-body">
                                <div class="row d-flex">
                                    <div class="col-3">
                                        <i class="ti ti-user font-36 align-self-center text-dark"></i>
                                    </div><!--end col-->
                                    <div class="col-12 ms-auto align-self-center">
                                        <h3 class="text-dark my-0 font-22 fw-bold">{{ $totalGuru }}</h3>
                                        <p class="text-muted mb-0 fw-semibold">Total Guru</p>
                                    </div><!--end col-->
                                </div><!--end row-->
                            </div><!--end card-body--> 
                        </div><!--end card-->                                     
                    </div> <!--end col--> 
                    <div class="col-lg-3">
                        <div class="card overflow-hidden">
                            <div class="card-body">
                                <div class="row d-flex">
                                    <div class="col-3">
                                        <i class="ti ti-school font-36 align-self-center text-dark"></i>
                                    </div><!--end col-->
                                    <div class="col-12 ms-auto align-self-center">
                                        <h3 class="text-dark my-0 font-22 fw-bold">{{ $totalKelas }}</h3>
                                        <p class="text-muted mb-0 fw-semibold">Total Kelas</p>
                                    </div><!--end col-->
                                </div><!--end row-->
                            </div><!--end card-body--> 
                        </div><!--end card-->                                     
                    </div> <!--end col--> 
                    
                    <div class="col-lg-3">
                        <div class="card overflow-hidden">
                            <div class="card-body">
                                <div class="row d-flex">
                                    <div class="col-3">
                                        <i class="ti ti-book font-36 align-self-center text-dark"></i>
                                    </div><!--end col-->
                                    <div class="col-12 ms-auto align-self-center">
                                        <h3 class="text-dark my-0 font-22 fw-bold">{{ $totalMapel }}</h3>
                                        <p class="text-muted mb-0 fw-semibold">Mata Pelajaran</p>
                                    </div><!--end col-->
                                </div><!--end row-->
                            </div><!--end card-body--> 
                        </div><!--end card-->                                     
                    </div> <!--end col-->                                                                   
                </div><!--end row-->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="row align-items-center">
                                    <div class="col">                      
                                        <h4 class="card-title">Statistik Siswa</h4>                      
                                    </div><!--end col-->
                                    <div class="col-auto"> 
                                        <div class="dropdown">
                                            <a href="#" class="btn btn-sm btn-outline-light dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                This Year<i class="las la-angle-down ms-1"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <a class="dropdown-item" href="#">Today</a>
                                                <a class="dropdown-item" href="#">Last Week</a>
                                                <a class="dropdown-item" href="#">Last Month</a>
                                                <a class="dropdown-item" href="#">This Year</a>
                                            </div>
                                        </div>               
                                    </div><!--end col-->
                                </div>  <!--end row-->                                  
                            </div><!--end card-header-->
                            <div class="card-body">
                                <div class="">
                                    <div id="ana_dash_1" class="apex-charts"></div>
                                </div> 
                            </div><!--end card-body--> 
                        </div><!--end card-->
                    </div>
                </div> 
            </div><!--end col-->                        
        </div><!--end row-->

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <div class="row align-items-center">
                            <div class="col">
                                <h4 class="card-title">Siswa Terbaru</h4>
                            </div>
                            <div class="col-auto">
                                <a href="#" class="btn btn-sm btn-primary">
                                    Lihat Semua
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>No</th>
                                        <th>NIS</th>
                                        <th>Nama Siswa</th>
                                        <th>Kelas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($siswaTerbaru as $index => $siswa)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $siswa->nis }}</td>
                                            <td>{{ $siswa->nama }}</td>
                                            <td>{{ $siswa->Kelas->nama_kelas ?? '-' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center">
                                                Belum ada data siswa.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <div class="row align-items-center">
                            <div class="col">
                                <h4 class="card-title">Informasi Guru</h4>
                            </div>
                            <div class="col-auto">
                                <a href="#" class="btn btn-sm btn-primary">
                                    Lihat Semua
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>No</th>
                                        <th>NIP</th>
                                        <th>Nama Guru</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($guruTerbaru as $index => $guru)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $guru->nip }}</td>
                                            <td>{{ $guru->nama }}</td>
                                            <td>
                                                @if ($guru->status == 'aktif')
                                                    <span class="badge badge-soft-success">Aktif</span>
                                                @else
                                                    <span class="badge badge-soft-danger">Nonaktif</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center">
                                                Belum ada data guru.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div> <!--end col--> 
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Rekap Presensi Siswa</h4>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <div id="ana_device" class="apex-charts"></div>
                            <p class="text-muted mb-0">Rekap Kehadiran Siswa</p>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-borderless mb-0">
                                <tbody>
                                    <tr>
                                        <td>
                                            <i class="fas fa-circle text-success me-2"></i>
                                            Hadir
                                        </td>
                                        <td class="text-end fw-bold">{{ $jumlahHadir }}</td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <i class="fas fa-circle text-info me-2"></i>
                                            Izin
                                        </td>
                                        <td class="text-end fw-bold">{{ $jumlahIzin }}</td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <i class="fas fa-circle text-warning me-2"></i>
                                            Sakit
                                        </td>
                                        <td class="text-end fw-bold">{{ $jumlahSakit }}</td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <i class="fas fa-circle text-danger me-2"></i>
                                            Alpa
                                        </td>
                                        <td class="text-end fw-bold">{{ $jumlahAlpa }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Tahun Ajaran Aktif</h4>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <i class="ti ti-calendar-event text-primary" style="font-size: 48px;"></i>
                            @if ($tahunAjaranAktif)
                                <h3 class="fw-bold mt-2 mb-1">
                                    {{ $tahunAjaranAktif->nama_tahun_ajaran }}
                                </h3>
                                <p class="text-muted mb-0">Tahun Ajaran</p>
                            @else
                                <h5 class="fw-bold mt-2 mb-1">Belum Ditentukan</h5>
                                <p class="text-muted mb-0">Belum ada tahun ajaran aktif</p>
                            @endif
                        </div>
                        <div class="border-top pt-3">
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Semester</span>
                                <span class="fw-semibold">
                                    {{ $tahunAjaranAktif->semester ?? '-' }}
                                </span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted">Status</span>
                                @if ($tahunAjaranAktif)
                                    <span class="badge badge-soft-success">Aktif</span>
                                @else
                                    <span class="badge badge-soft-danger">Belum Aktif</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!--end col-->
        </div><!--end row-->
    </div><!-- container -->

    <!--Start Rightbar-->
    <!--Start Rightbar/offcanvas-->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="Appearance" aria-labelledby="AppearanceLabel">
        <div class="offcanvas-header border-bottom">
            <h5 class="m-0 font-14" id="AppearanceLabel">Appearance</h5>
            <button type="button" class="btn-close text-reset p-0 m-0 align-self-center" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">  
            <h6>Account Settings</h6>
            <div class="p-2 text-start mt-3">
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" id="settings-switch1">
                    <label class="form-check-label" for="settings-switch1">Auto updates</label>
                </div><!--end form-switch-->
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" id="settings-switch2" checked>
                    <label class="form-check-label" for="settings-switch2">Location Permission</label>
                </div><!--end form-switch-->
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="settings-switch3">
                    <label class="form-check-label" for="settings-switch3">Show offline Contacts</label>
                </div><!--end form-switch-->
            </div><!--end /div-->
            <h6>General Settings</h6>
            <div class="p-2 text-start mt-3">
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" id="settings-switch4">
                    <label class="form-check-label" for="settings-switch4">Show me Online</label>
                </div><!--end form-switch-->
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" id="settings-switch5" checked>
                    <label class="form-check-label" for="settings-switch5">Status visible to all</label>
                </div><!--end form-switch-->
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="settings-switch6">
                    <label class="form-check-label" for="settings-switch6">Notifications Popup</label>
                </div><!--end form-switch-->
            </div><!--end /div-->               
        </div><!--end offcanvas-body-->
    </div>
    <!--end Rightbar/offcanvas-->
@endsection