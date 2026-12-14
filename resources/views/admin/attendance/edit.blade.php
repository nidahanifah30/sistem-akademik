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
                            <li class="breadcrumb-item"><a href="{{ route('admin.attendance.index') }}">Presensi Siswa</a></li>
                            <li class="breadcrumb-item active">Edit Presensi</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Edit Presensi Siswa</h4>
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
                        <h4 class="card-title">Form Edit Presensi Siswa</h4>
                        <p class="text-muted mb-0">Silakan perbarui data kehadiran siswa berikut.</p>
                    </div><!--end card-header-->
                    <div class="card-body">  
                        <form action="{{ route('admin.attendance.update', $presensiSiswa->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <!-- Siswa -->
                            <div class="mb-3 row">
                                <label for="siswa_id" class="col-sm-2 col-form-label text-end">Siswa</label>
                                <div class="col-sm-8">
                                    <select name="siswa_id" id="siswa_id" class="form-select @error('siswa_id') is-invalid @enderror">
                                        <option value="">-- Pilih Siswa --</option>
                                        @foreach ($siswa as $item)
                                            <option value="{{ $item->id }}" {{ old('siswa_id', $presensiSiswa->siswa_id) == $item->id ? 'selected' : '' }}>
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
                                            <option value="{{ $item->id }}" {{ old('jadwal_id', $presensiSiswa->jadwal_id) == $item->id ? 'selected' : '' }}>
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

                            <!-- Tanggal -->
                            <div class="mb-3 row">
                                <label for="tanggal" class="col-sm-2 col-form-label text-end">Tanggal</label>
                                <div class="col-sm-8">
                                    <input class="form-control @error('tanggal') is-invalid @enderror" type="date" name="tanggal" id="tanggal" value="{{ old('tanggal', $presensiSiswa->tanggal) }}">
                                    @error('tanggal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Status Kehadiran -->
                            <div class="mb-3 row">
                                <label for="status_kehadiran" class="col-sm-2 col-form-label text-end">Status Kehadiran</label>
                                <div class="col-sm-8">
                                    <select name="status_kehadiran" id="status_kehadiran" class="form-select @error('status_kehadiran') is-invalid @enderror">
                                        <option value="">-- Pilih Status Kehadiran --</option>
                                        <option value="hadir" {{ old('status_kehadiran', $presensiSiswa->status_kehadiran) == 'hadir' ? 'selected' : '' }}>Hadir</option>
                                        <option value="izin" {{ old('status_kehadiran', $presensiSiswa->status_kehadiran) == 'izin' ? 'selected' : '' }}>Izin</option>
                                        <option value="sakit" {{ old('status_kehadiran', $presensiSiswa->status_kehadiran) == 'sakit' ? 'selected' : '' }}>Sakit</option>
                                        <option value="alpa" {{ old('status_kehadiran', $presensiSiswa->status_kehadiran) == 'alpa' ? 'selected' : '' }}>Alpa</option>
                                    </select>
                                    @error('status_kehadiran')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Keterangan -->
                            <div class="mb-3 row">
                                <label for="keterangan" class="col-sm-2 col-form-label text-end">Keterangan</label>
                                <div class="col-sm-8">
                                    <textarea class="form-control @error('keterangan') is-invalid @enderror" name="keterangan" id="keterangan" rows="3" placeholder="Masukkan keterangan tambahan (opsional)">{{ old('keterangan', $presensiSiswa->keterangan) }}</textarea>
                                    @error('keterangan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Tombol -->
                            <div class="mb-3 row">
                                <div class="col-sm-8 offset-sm-2 text-end">
                                    <a href="{{ route('admin.attendance.index') }}" class="btn btn-secondary">KEMBALI</a>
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