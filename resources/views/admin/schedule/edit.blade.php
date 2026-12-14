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
                            <li class="breadcrumb-item"><a href="{{ route('admin.schedule.index') }}">Jadwal</a></li>
                            <li class="breadcrumb-item active">Edit Jadwal</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Edit Jadwal</h4>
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
                        <h4 class="card-title">Form Edit Jadwal</h4>
                        <p class="text-muted mb-0">Silakan perbarui informasi jadwal pelajaran berikut.</p>
                    </div><!--end card-header-->
                    <div class="card-body">  
                        <form action="{{ route('admin.schedule.update', $schedule->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <!-- Kelas -->
                            <div class="mb-3 row">
                                <label for="kelas_id" class="col-sm-2 col-form-label text-end">Kelas</label>
                                <div class="col-sm-8">
                                    <select name="kelas_id" id="kelas_id" class="form-select @error('kelas_id') is-invalid @enderror">
                                        <option value="">-- Pilih Kelas --</option>
                                        @foreach ($kelas as $item)
                                            <option value="{{ $item->id }}" {{ old('kelas_id', $jadwal->kelas_id) == $item->id ? 'selected' : '' }}>
                                                {{ $item->nama_kelas }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('kelas_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Guru -->
                            <div class="mb-3 row">
                                <label for="guru_id" class="col-sm-2 col-form-label text-end">Guru</label>
                                <div class="col-sm-8">
                                    <select name="guru_id" id="guru_id" class="form-select @error('guru_id') is-invalid @enderror">
                                        <option value="">-- Pilih Guru --</option>
                                        @foreach ($guru as $item)
                                            <option value="{{ $item->id }}" {{ old('guru_id', $schedule->guru_id) == $item->id ? 'selected' : '' }}>
                                                {{ $item->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('guru_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Mata Pelajaran -->
                            <div class="mb-3 row">
                                <label for="mata_pelajaran_id" class="col-sm-2 col-form-label text-end">Mata Pelajaran</label>
                                <div class="col-sm-8">
                                    <select name="mata_pelajaran_id" id="mata_pelajaran_id" class="form-select @error('mata_pelajaran_id') is-invalid @enderror">
                                        <option value="">-- Pilih Mata Pelajaran --</option>
                                        @foreach ($mataPelajaran as $mapel)
                                            <option value="{{ $mapel->id }}" {{ old('mata_pelajaran_id', $jadwal->mata_pelajaran_id) == $mapel->id ? 'selected' : '' }}>
                                                {{ $mapel->kode_mapel }} - {{ $mapel->nama_mapel }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('mata_pelajaran_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Tahun Ajaran -->
                            <div class="mb-3 row">
                                <label for="tahun_ajaran_id" class="col-sm-2 col-form-label text-end">Tahun Ajaran</label>
                                <div class="col-sm-8">
                                    <select name="tahun_ajaran_id" id="tahun_ajaran_id" class="form-select @error('tahun_ajaran_id') is-invalid @enderror">
                                        <option value="">-- Pilih Tahun Ajaran --</option>
                                        @foreach ($tahunAjaran as $tahun)
                                            <option value="{{ $tahun->id }}" {{ old('tahun_ajaran_id', $jadwal->tahun_ajaran_id) == $tahun->id ? 'selected' : '' }}>
                                                {{ $tahun->nama_tahun_ajaran }} ({{ ucfirst($tahun->semester) }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('tahun_ajaran_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Hari -->
                            <div class="mb-3 row">
                                <label for="hari" class="col-sm-2 col-form-label text-end">Hari</label>
                                <div class="col-sm-8">
                                    <select name="hari" id="hari" class="form-select @error('hari') is-invalid @enderror">
                                        <option value="">-- Pilih Hari --</option>
                                        @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari)
                                            <option value="{{ $hari }}" {{ old('hari', $jadwal->hari) == $hari ? 'selected' : '' }}>
                                                {{ $hari }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('hari')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Jam Mulai -->
                            <div class="mb-3 row">
                                <label for="jam_mulai" class="col-sm-2 col-form-label text-end">Jam Mulai</label>
                                <div class="col-sm-8">
                                    <input class="form-control @error('jam_mulai') is-invalid @enderror" type="time" name="jam_mulai" id="jam_mulai" value="{{ old('jam_mulai', $schedule->jam_mulai ? \Carbon\Carbon::parse($schedule->jam_mulai)->format('H:i') : '') }}">
                                    @error('jam_mulai')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Jam Selesai -->
                            <div class="mb-3 row">
                                <label for="jam_selesai" class="col-sm-2 col-form-label text-end">Jam Selesai</label>
                                <div class="col-sm-8">
                                    <input class="form-control @error('jam_selesai') is-invalid @enderror" type="time" name="jam_selesai" id="jam_selesai" value="{{ old('jam_selesai', $schedule->jam_selesai ? \Carbon\Carbon::parse($schedule->jam_selesai)->format('H:i') : '') }}">
                                    @error('jam_selesai')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Ruangan -->
                            <div class="mb-3 row">
                                <label for="ruangan" class="col-sm-2 col-form-label text-end">Ruangan</label>
                                <div class="col-sm-8">
                                    <input class="form-control @error('ruangan') is-invalid @enderror" type="text" name="ruangan" id="ruangan" value="{{ old('ruangan', $schedule->ruangan) }}" placeholder="Contoh: Lab Komputer 1 (opsional)">
                                    @error('ruangan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Tombol -->
                            <div class="mb-3 row">
                                <div class="col-sm-8 offset-sm-2 text-end">
                                    <a href="{{ route('admin.schedule.index') }}" class="btn btn-secondary">KEMBALI</a>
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