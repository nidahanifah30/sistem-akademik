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
                            <li class="breadcrumb-item"><a href="#">Keuangan</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.tagihan-spp.index') }}">Tagihan SPP</a></li>
                            <li class="breadcrumb-item active">Tambah Tagihan SPP</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Tambah Tagihan SPP</h4>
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
                        <h4 class="card-title">Form Tambah Tagihan SPP</h4>
                        <p class="text-muted mb-0">Silakan lengkapi informasi tagihan SPP yang akan diberikan kepada seluruh siswa.</p>
                    </div><!--end card-header-->
                    <div class="card-body">  
                        <form action="{{ route('admin.tagihan-spp.store') }}" method="POST">
                            @csrf
                            <!-- Bulan -->
                            <div class="mb-3 row">
                                <label for="bulan" class="col-sm-2 col-form-label text-end">Bulan</label>
                                <div class="col-sm-8">
                                    <select
                                        name="bulan"
                                        id="bulan"
                                        class="form-select @error('bulan') is-invalid @enderror"
                                    >
                                        <option value="">-- Pilih Bulan --</option>
                                        @foreach ([
                                            1 => 'Januari',
                                            2 => 'Februari',
                                            3 => 'Maret',
                                            4 => 'April',
                                            5 => 'Mei',
                                            6 => 'Juni',
                                            7 => 'Juli',
                                            8 => 'Agustus',
                                            9 => 'September',
                                            10 => 'Oktober',
                                            11 => 'November',
                                            12 => 'Desember',
                                        ] as $angka => $namaBulan)
                                            <option value="{{ $angka }}"
                                                {{ old('bulan') == $angka ? 'selected' : '' }}>
                                                {{ $namaBulan }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('bulan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Tahun -->
                            <div class="mb-3 row">
                                <label for="tahun" class="col-sm-2 col-form-label text-end">Tahun</label>
                                <div class="col-sm-8">
                                    <input
                                        class="form-control @error('tahun') is-invalid @enderror"
                                        type="number"
                                        name="tahun"
                                        id="tahun"
                                        value="{{ old('tahun', date('Y')) }}"
                                        min="2020"
                                        max="2100"
                                        placeholder="Contoh: 2026"
                                    >
                                    @error('tahun')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Nominal -->
                            <div class="mb-3 row">
                                <label for="nominal" class="col-sm-2 col-form-label text-end">Nominal Tagihan</label>
                                <div class="col-sm-8">
                                    <input
                                        class="form-control @error('nominal') is-invalid @enderror"
                                        type="number"
                                        name="nominal"
                                        id="nominal"
                                        value="{{ old('nominal', 150000) }}"
                                        min="1"
                                        placeholder="Contoh: 150000"
                                    >
                                    @error('nominal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">
                                        Masukkan nominal tagihan dalam rupiah tanpa tanda titik.
                                    </small>
                                </div>
                            </div>

                            <!-- Tanggal Jatuh Tempo -->
                            <div class="mb-3 row">
                                <label for="tanggal_jatuh_tempo" class="col-sm-2 col-form-label text-end">
                                    Tanggal Jatuh Tempo
                                </label>
                                <div class="col-sm-8">
                                    <input
                                        class="form-control @error('tanggal_jatuh_tempo') is-invalid @enderror"
                                        type="date"
                                        name="tanggal_jatuh_tempo"
                                        id="tanggal_jatuh_tempo"
                                        value="{{ old('tanggal_jatuh_tempo') }}"
                                    >
                                    @error('tanggal_jatuh_tempo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Tombol -->
                            <div class="mb-3 row">
                                <div class="col-sm-8 offset-sm-2 text-end">
                                    <a href="{{ route('admin.tagihan-spp.index') }}" class="btn btn-secondary">
                                        KEMBALI
                                    </a>
                                    <button type="reset" class="btn btn-warning">
                                        RESET
                                    </button>
                                    <button type="submit" class="btn btn-primary">
                                        SIMPAN
                                    </button>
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