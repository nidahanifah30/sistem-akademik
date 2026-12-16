@extends('student.layouts.app')
@section('content')
    <div class="container-fluid">
        <!-- Page-Title -->
        <div class="row">
            <div class="col-sm-12">
                <div class="page-title-box">
                    <div class="float-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Sistem Akademik</a></li>
                            <li class="breadcrumb-item active">Profil Saya</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Profil Saya</h4>
                </div>
                <!--end page-title-box-->
            </div>
            <!--end col-->
        </div>
        <!-- end page title end breadcrumb -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="met-profile">
                            <div class="row">
                                <div class="col-lg-4 align-self-center mb-3 mb-lg-0">
                                    <div class="met-profile-main">
                                        <div class="met-profile-main-pic">
                                            <img
                                                src="{{ $siswa->foto
                                                    ? asset('storage/foto-siswa/' . $siswa->foto)
                                                    : asset('admin/images/users/user-4.jpg') }}"
                                                alt="Foto {{ $siswa->nama }}"
                                                height="110"
                                                width="110"
                                                class="rounded-circle"
                                                style="object-fit: cover;">
                                            <span class="met-profile_main-pic-change">
                                                <i class="fas fa-camera"></i>
                                            </span>
                                        </div>
                                        <div class="met-profile_user-detail">
                                            <h5 class="met-user-name">{{ $siswa->nama }}</h5>                                                        
                                            <p class="mb-0 met-user-name-post">Siswa</p>                                                        
                                        </div>
                                    </div>                                                
                                </div><!--end col-->
                                
                                <div class="col-lg-4 ms-auto align-self-center">
                                    <ul class="list-unstyled personal-detail mb-0">
                                        <li>
                                            <i class="las la-id-card mr-2 text-secondary font-22 align-middle"></i>
                                            <b>NIS</b> : {{ $siswa->nis }}
                                        </li>
                                        <li class="mt-2">
                                            <i class="las la-id-card mr-2 text-secondary font-22 align-middle"></i>
                                            <b>NISN</b> : {{ $siswa->nisn ?? '-' }}
                                        </li>
                                        <li class="mt-2">
                                            <i class="las la-envelope text-secondary font-22 align-middle mr-2"></i>
                                            <b>Email</b> : {{ $siswa->user->email ?? '-' }}
                                        </li>
                                    </ul>
                                </div><!--end col-->
                                <div class="col-lg-4 align-self-center">
                                    <div class="row">
                                        <div class="text-center">
                                            <h6 class="text-muted mb-2">Informasi Kelas</h6>
                                            <h4 class="fw-bold">
                                                {{ $siswa->kelas->nama_kelas ?? '-' }}
                                            </h4>
                                            <p class="text-muted mb-0">Kelas Saat Ini</p>
                                        </div>
                                    </div><!--end row-->                                               
                                </div><!--end col-->
                            </div><!--end row-->
                        </div><!--end f_profile-->
                        <div class="card">
                            <div class="card-header">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <h4 class="card-title">Informasi Pribadi</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <label class="col-md-3 fw-semibold">Nama Lengkap</label>
                                    <div class="col-md-9">
                                        {{ $siswa->nama }}
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-md-3 fw-semibold">NIS</label>
                                    <div class="col-md-9">
                                        {{ $siswa->nis }}
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-md-3 fw-semibold">NISN</label>
                                    <div class="col-md-9">
                                        {{ $siswa->nisn ?? '-' }}
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-md-3 fw-semibold">Jenis Kelamin</label>
                                    <div class="col-md-9">
                                        {{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : ($siswa->jenis_kelamin == 'P' ? 'Perempuan' : '-') }}
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-md-3 fw-semibold">Tempat Lahir</label>
                                    <div class="col-md-9">
                                        {{ $siswa->tempat_lahir ?? '-' }}
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-md-3 fw-semibold">Tanggal Lahir</label>
                                    <div class="col-md-9">
                                        {{ $siswa->tanggal_lahir ? \Carbon\Carbon::parse($siswa->tanggal_lahir)->format('d-m-Y') : '-' }}
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-md-3 fw-semibold">Alamat</label>
                                    <div class="col-md-9">
                                        {{ $siswa->alamat ?? '-' }}
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-md-3 fw-semibold">Nomor Telepon</label>
                                    <div class="col-md-9">
                                        {{ $siswa->no_telepon ?? '-' }}
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-md-3 fw-semibold">Email</label>
                                    <div class="col-md-9">
                                        {{ $siswa->user->email ?? '-' }}
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-md-3 fw-semibold">Kelas</label>
                                    <div class="col-md-9">
                                        {{ $siswa->kelas->nama_kelas ?? '-' }}
                                    </div>
                                </div>
                                <div class="row">
                                    <label class="col-md-3 fw-semibold">Tahun Masuk</label>
                                    <div class="col-md-9">
                                        {{ $siswa->tahun_masuk ?? '-' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div><!--end card-body-->  
                </div><!--end card-->
            </div><!--end col-->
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