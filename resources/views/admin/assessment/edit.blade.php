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
                            <li class="breadcrumb-item"><a href="{{ route('admin.assessment.index') }}">Penilaian</a></li>
                            <li class="breadcrumb-item active">Edit Penilaian</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Edit Penilaian</h4>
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
                        <h4 class="card-title">Form Edit Penilaian</h4>
                        <p class="text-muted mb-0">Silakan perbarui data nilai siswa berikut.</p>
                    </div><!--end card-header-->
                    <div class="card-body">  
                        <form action="{{ route('admin.assessment.update', $nilai->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <!-- Siswa -->
                            <div class="mb-3 row">
                                <label for="siswa_id" class="col-sm-2 col-form-label text-end">Siswa</label>
                                <div class="col-sm-8">
                                    <select name="siswa_id" id="siswa_id" class="form-select @error('siswa_id') is-invalid @enderror">
                                        <option value="">-- Pilih Siswa --</option>
                                        @foreach ($siswa as $item)
                                            <option value="{{ $item->id }}" {{ old('siswa_id', $nilai->siswa_id) == $item->id ? 'selected' : '' }}>
                                                {{ $item->nis }} - {{ $item->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('siswa_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Jadwal -->
                            <div class="mb-3 row">
                                <label for="jadwal_id" class="col-sm-2 col-form-label text-end">Jadwal</label>
                                <div class="col-sm-8">
                                    <select name="jadwal_id" id="jadwal_id" class="form-select @error('jadwal_id') is-invalid @enderror">
                                        <option value="">-- Pilih Jadwal --</option>
                                        @foreach ($jadwal as $item)
                                            <option value="{{ $item->id }}" {{ old('jadwal_id', $nilai->jadwal_id) == $item->id ? 'selected' : '' }}>
                                                {{ $item->hari }} ({{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }})
                                                - {{ $item->mataPelajaran->nama_mapel ?? 'Mapel' }}
                                                @if ($item->kelas)
                                                    [{{ $item->kelas->nama_kelas }}]
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('jadwal_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Nilai Tugas -->
                            <div class="mb-3 row">
                                <label for="nilai_tugas" class="col-sm-2 col-form-label text-end">Nilai Tugas</label>
                                <div class="col-sm-8">
                                    <input class="form-control @error('nilai_tugas') is-invalid @enderror" type="number" step="0.01" min="0" max="100" name="nilai_tugas" id="nilai_tugas" value="{{ old('nilai_tugas', $nilai->nilai_tugas) }}" placeholder="Contoh: 85.00">
                                    @error('nilai_tugas')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Nilai UTS -->
                            <div class="mb-3 row">
                                <label for="nilai_uts" class="col-sm-2 col-form-label text-end">Nilai UTS</label>
                                <div class="col-sm-8">
                                    <input class="form-control @error('nilai_uts') is-invalid @enderror" type="number" step="0.01" min="0" max="100" name="nilai_uts" id="nilai_uts" value="{{ old('nilai_uts', $nilai->nilai_uts) }}" placeholder="Contoh: 80.50">
                                    @error('nilai_uts')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Nilai UAS -->
                            <div class="mb-3 row">
                                <label for="nilai_uas" class="col-sm-2 col-form-label text-end">Nilai UAS</label>
                                <div class="col-sm-8">
                                    <input class="form-control @error('nilai_uas') is-invalid @enderror" type="number" step="0.01" min="0" max="100" name="nilai_uas" id="nilai_uas" value="{{ old('nilai_uas', $nilai->nilai_uas) }}" placeholder="Contoh: 88.00">
                                    @error('nilai_uas')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Nilai Akhir -->
                            <div class="mb-3 row">
                                <label for="nilai_akhir" class="col-sm-2 col-form-label text-end">Nilai Akhir</label>
                                <div class="col-sm-8">
                                    <input class="form-control @error('nilai_akhir') is-invalid @enderror" type="number" step="0.01" min="0" max="100" name="nilai_akhir" id="nilai_akhir" value="{{ old('nilai_akhir', $nilai->nilai_akhir) }}" placeholder="Contoh: 84.50">
                                    @error('nilai_akhir')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Nilai Huruf -->
                            <div class="mb-3 row">
                                <label for="nilai_huruf" class="col-sm-2 col-form-label text-end">Nilai Huruf</label>
                                <div class="col-sm-8">
                                    <input class="form-control @error('nilai_huruf') is-invalid @enderror" type="text" name="nilai_huruf" id="nilai_huruf" maxlength="2" value="{{ old('nilai_huruf', $nilai->nilai_huruf) }}" placeholder="Contoh: A, AB, B">
                                    @error('nilai_huruf')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Status Publikasi -->
                            <div class="mb-3 row">
                                <label for="status_publikasi" class="col-sm-2 col-form-label text-end">Status Publikasi</label>
                                <div class="col-sm-8">
                                    <select name="status_publikasi" id="status_publikasi" class="form-select @error('status_publikasi') is-invalid @enderror">
                                        <option value="0" {{ old('status_publikasi', (string) $nilai->status_publikasi) == '0' ? 'selected' : '' }}>Draft (Belum Dipublikasi)</option>
                                        <option value="1" {{ old('status_publikasi', (string) $nilai->status_publikasi) == '1' ? 'selected' : '' }}>Dipublikasi</option>
                                    </select>
                                    @error('status_publikasi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Tombol -->
                            <div class="mb-3 row">
                                <div class="col-sm-8 offset-sm-2 text-end">
                                    <a href="{{ route('admin.assessment.index') }}" class="btn btn-secondary">KEMBALI</a>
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