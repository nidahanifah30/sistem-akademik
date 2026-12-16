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
                            <li class="breadcrumb-item"><a href="{{ route('admin.subject.index') }}">Mata Pelajaran</a></li>
                            <li class="breadcrumb-item active">Edit Mata Pelajaran</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Edit Mata Pelajaran</h4>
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
                        <h4 class="card-title">Form Edit Mata Pelajaran</h4>
                        <p class="text-muted mb-0">Silakan perbarui informasi mata pelajaran berikut.</p>
                    </div><!--end card-header-->
                    <div class="card-body">  
                        <form action="{{ route('admin.subject.update', $mataPelajaran->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <!-- Kode Mapel -->
                            <div class="mb-3 row">
                                <label for="kode_mapel" class="col-sm-2 col-form-label text-end">Kode Mapel</label>
                                <div class="col-sm-8">
                                    <input class="form-control @error('kode_mapel') is-invalid @enderror" type="text" name="kode_mapel" id="kode_mapel" value="{{ old('kode_mapel', $mataPelajaran->kode_mapel) }}" placeholder="Contoh: MTK-01">
                                    @error('kode_mapel')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Nama Mapel -->
                            <div class="mb-3 row">
                                <label for="nama_mapel" class="col-sm-2 col-form-label text-end">Nama Mata Pelajaran</label>
                                <div class="col-sm-8">
                                    <input class="form-control @error('nama_mapel') is-invalid @enderror" type="text" name="nama_mapel" id="nama_mapel" value="{{ old('nama_mapel', $mataPelajaran->nama_mapel) }}" placeholder="Contoh: Matematika">
                                    @error('nama_mapel')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Jumlah Jam -->
                            <div class="mb-3 row">
                                <label for="jumlah_jam" class="col-sm-2 col-form-label text-end">Jumlah Jam</label>
                                <div class="col-sm-8">
                                    <input class="form-control @error('jumlah_jam') is-invalid @enderror" type="number" name="jumlah_jam" id="jumlah_jam" min="1" value="{{ old('jumlah_jam', $mataPelajaran->jumlah_jam) }}" placeholder="Contoh: 4">
                                    @error('jumlah_jam')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Deskripsi -->
                            <div class="mb-3 row">
                                <label for="deskripsi" class="col-sm-2 col-form-label text-end">Deskripsi</label>
                                <div class="col-sm-8">
                                    <textarea class="form-control @error('deskripsi') is-invalid @enderror" name="deskripsi" id="deskripsi" rows="3" placeholder="Masukkan deskripsi mata pelajaran (opsional)">{{ old('deskripsi', $mataPelajaran->deskripsi) }}</textarea>
                                    @error('deskripsi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Tombol -->
                            <div class="mb-3 row">
                                <div class="col-sm-8 offset-sm-2 text-end">
                                    <a href="{{ route('admin.subject.index') }}" class="btn btn-secondary">KEMBALI</a>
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