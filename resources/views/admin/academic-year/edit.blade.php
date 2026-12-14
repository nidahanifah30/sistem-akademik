@extends('admin.layouts.app')
@section('content')
    <div class="container-fluid">
        <!-- Page-Title -->
        <div class="row">
            <div class="col-sm-12">
                <div class="page-title-box">
                    <div class="float-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Sistem Akademik</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.academic-year.index') }}">Tahun Ajaran</a></li>
                            <li class="breadcrumb-item active">Edit Tahun Ajaran</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Edit Tahun Ajaran</h4>
                </div>
                <!--end page-title-box-->
            </div>
            <!--end col-->
        </div>
        <!-- end page title end breadcrumb -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Form Edit Tahun Ajaran</h4>
                        <p class="text-muted mb-0">Silakan perbarui informasi tahun ajaran berikut.</p>
                    </div><!--end card-header-->
                    <div class="card-body">  
                        <form action="{{ route('admin.academic-year.update', $tahunAjaran->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-3 row">
                                <label for="nama_tahun_ajaran" class="col-sm-2 col-form-label text-end">Tahun Ajaran</label>
                                <div class="col-sm-8">
                                    <input class="form-control @error('nama_tahun_ajaran') is-invalid @enderror" type="text" name="nama_tahun_ajaran" id="nama_tahun_ajaran" value="{{ old('nama_tahun_ajaran', $tahunAjaran->nama_tahun_ajaran) }}" placeholder="Contoh: 2026/2027">
                                    @error('nama_tahun_ajaran')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="semester" class="col-sm-2 col-form-label text-end">Semester</label>
                                <div class="col-sm-8">
                                    <select
                                        name="semester"
                                        id="semester"
                                        class="form-select @error('semester') is-invalid @enderror"
                                    >
                                        <option value="">-- Pilih Semester --</option>
                                        <option value="ganjil" {{ old('semester', $tahunAjaran->semester) == 'ganjil' ? 'selected' : '' }}>
                                            Ganjil
                                        </option>
                                        <option value="genap" {{ old('semester', $tahunAjaran->semester) == 'genap' ? 'selected' : '' }}>
                                            Genap
                                        </option>
                                    </select>
                                    @error('semester')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div> 
                            <div class="mb-3 row">
                                <label for="tanggal_mulai" class="col-sm-2 col-form-label text-end">Tanggal Mulai</label>
                                <div class="col-sm-8">
                                    <input class="form-control @error('tanggal_mulai') is-invalid @enderror" type="date" name="tanggal_mulai" id="tanggal_mulai" value="{{ old('tanggal_mulai', $tahunAjaran->tanggal_mulai) }}">
                                    @error('tanggal_mulai')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="tanggal_selesai" class="col-sm-2 col-form-label text-end">Tanggal Selesai</label>
                                <div class="col-sm-8">
                                    <input class="form-control @error('tanggal_selesai') is-invalid @enderror" type="date" name="tanggal_selesai" id="tanggal_selesai" value="{{ old('tanggal_selesai', $tahunAjaran->tanggal_selesai) }}">
                                    @error('tanggal_selesai')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="status_aktif" class="col-sm-2 col-form-label text-end">Status</label>
                                <div class="col-sm-8">
                                    <select
                                        name="status_aktif"
                                        id="status_aktif"
                                        class="form-select @error('status_aktif') is-invalid @enderror"
                                    >
                                        <option value="">-- Pilih Status --</option>
                                        <option value="1" {{ old('status_aktif', $tahunAjaran->status_aktif) == '1' ? 'selected' : '' }}>
                                            Aktif
                                        </option>
                                        <option value="0" {{ old('status_aktif', $tahunAjaran->status_aktif) == '0' ? 'selected' : '' }}>
                                            Tidak Aktif
                                        </option>
                                    </select>
                                    @error('status_aktif')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Tombol -->
                            <div class="mb-3 row">
                                <div class="col-sm-8 offset-sm-2 text-end">
                                    <a href="{{ route('admin.academic-year.index') }}"class="btn btn-secondary">KEMBALI</a>
                                    <button type="reset" class="btn btn-warning">RESET</button>
                                    <button type="submit" class="btn btn-primary">PERBARUI</button>
                                </div>
                            </div>                        
                        </form>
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
    <!--end Rightbar-->
@endsection