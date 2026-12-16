@extends('teacher.layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- Page-Title -->
        <div class="row">
            <div class="col-sm-12">
                <div class="page-title-box">
                    <div class="float-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="#">Sistem Akademik</a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="#">Kegiatan Akademik</a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('teacher.attendance.index') }}">Input Presensi</a>
                            </li>
                            <li class="breadcrumb-item active">Form Presensi</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Form Input Presensi</h4>
                </div>
            </div>
        </div>

        <!-- Informasi Jadwal -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Informasi Jadwal Pelajaran</h4>
                    </div>
                    <div class="card-body">
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label text-end">
                                Mata Pelajaran
                            </label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control"
                                    value="{{ $jadwal->mataPelajaran->nama_mapel ?? '-' }}" readonly>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label text-end">
                                Kelas
                            </label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control"
                                    value="{{ $jadwal->kelas->nama_kelas ?? '-' }}" readonly>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label text-end">
                                Hari
                            </label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control"
                                    value="{{ $jadwal->hari }}" readonly>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label text-end">
                                Jam Pelajaran
                            </label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control"
                                    value="{{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}"
                                    readonly>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label text-end">
                                Tanggal Presensi
                            </label>
                            <div class="col-sm-8">
                                <input type="date"
                                    id="tanggal"
                                    class="form-control"
                                    value="{{ old('tanggal', $tanggal) }}"
                                    required
                                    onchange="window.location.href='{{ route('teacher.attendance.create', $jadwal->id) }}?tanggal=' + this.value">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Daftar Siswa -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Daftar Kehadiran Siswa</h4>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <form action="{{ route('teacher.attendance.store', $jadwal->id) }}"
                            method="POST" id="form-presensi">
                            @csrf
                            <input type="hidden" name="tanggal" value="{{ old('tanggal', $tanggal) }}">
                            <div class="table-responsive">
                                <table class="table" id="datatable_1">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>No</th>
                                            <th>NIS</th>
                                            <th>Nama Siswa</th>
                                            <th>Jenis Kelamin</th>
                                            <th>Status Kehadiran</th>
                                            <th>Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($jadwal->kelas->siswa as $index => $siswa)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $siswa->nis }}</td>
                                                <td>{{ $siswa->nama }}</td>
                                                <td>
                                                    {{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                                </td>
                                                <td>
                                                    <select
                                                        name="presensi[{{ $siswa->id }}][status_kehadiran]"
                                                        class="form-select @error('presensi.' . $siswa->id . '.status_kehadiran') is-invalid @enderror"
                                                        required>
                                                        <option value="">-- Pilih Status --</option>
                                                        <option value="hadir"
                                                            {{ old("presensi.{$siswa->id}.status_kehadiran", $presensi->get($siswa->id)?->status_kehadiran) == 'hadir' ? 'selected' : '' }}>
                                                            Hadir
                                                        </option>
                                                        <option value="izin"
                                                            {{ old("presensi.{$siswa->id}.status_kehadiran", $presensi->get($siswa->id)?->status_kehadiran) == 'izin' ? 'selected' : '' }}>
                                                            Izin
                                                        </option>
                                                        <option value="sakit"
                                                            {{ old("presensi.{$siswa->id}.status_kehadiran", $presensi->get($siswa->id)?->status_kehadiran) == 'sakit' ? 'selected' : '' }}>
                                                            Sakit
                                                        </option>
                                                        <option value="alpa"
                                                            {{ old("presensi.{$siswa->id}.status_kehadiran", $presensi->get($siswa->id)?->status_kehadiran) == 'alpa' ? 'selected' : '' }}>
                                                            Alpa
                                                        </option>
                                                    </select>
                                                    @error('presensi.' . $siswa->id . '.status_kehadiran')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </td>
                                                <td>
                                                    <input type="text"
                                                        name="presensi[{{ $siswa->id }}][keterangan]"
                                                        class="form-control @error('presensi.' . $siswa->id . '.keterangan') is-invalid @enderror"
                                                        placeholder="Keterangan (opsional)"
                                                        value="{{ old("presensi.{$siswa->id}.keterangan", $presensi->get($siswa->id)?->keterangan) }}">
                                                    @error('presensi.' . $siswa->id . '.keterangan')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center">
                                                    Belum ada siswa dalam kelas ini.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <!-- Tombol -->
                            <div class="mb-3 row mt-3">
                                <div class="col-sm-10 offset-sm-2 text-end">
                                    <a href="{{ route('teacher.attendance.index') }}" class="btn btn-secondary">KEMBALI</a>
                                    <button type="reset" class="btn btn-warning">RESET</button>
                                    @if ($jadwal->kelas->siswa->isNotEmpty())
                                        <button type="submit" class="btn btn-primary">SIMPAN PRESENSI</button>
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--Start Rightbar/offcanvas-->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="Appearance"
        aria-labelledby="AppearanceLabel">
        <div class="offcanvas-header border-bottom">
            <h5 class="m-0 font-14" id="AppearanceLabel">Appearance</h5>
            <button type="button" class="btn-close text-reset p-0 m-0 align-self-center"
                data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <h6>Account Settings</h6>
            <div class="p-2 text-start mt-3">
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" id="settings-switch1">
                    <label class="form-check-label" for="settings-switch1">Auto updates</label>
                </div>
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" id="settings-switch2" checked>
                    <label class="form-check-label" for="settings-switch2">Location Permission</label>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="settings-switch3">
                    <label class="form-check-label" for="settings-switch3">Show offline Contacts</label>
                </div>
            </div>
            <h6>General Settings</h6>
            <div class="p-2 text-start mt-3">
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" id="settings-switch4">
                    <label class="form-check-label" for="settings-switch4">Show me Online</label>
                </div>
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" id="settings-switch5" checked>
                    <label class="form-check-label" for="settings-switch5">Status visible to all</label>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="settings-switch6">
                    <label class="form-check-label" for="settings-switch6">Notifications Popup</label>
                </div>
            </div>
        </div>
    </div>
    <!--end Rightbar/offcanvas-->
@endsection