@extends('teacher.layouts.app')
@section('content')
    <div class="container-fluid">
        <!-- Page-Title -->
        <div class="row">
            <div class="col-sm-12">
                <div class="page-title-box">
                    <div class="float-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Sistem Akademik</a></li>
                            <li class="breadcrumb-item"><a href="#">Kegiatan Akademik</a></li>
                            <li class="breadcrumb-item active">Laporan Presensi</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Laporan Presensi</h4>
                </div>
                <!--end page-title-box-->
            </div>
            <!--end col-->
        </div>
        <!-- end page title end breadcrumb -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row align-items-center">
                            <div class="col">
                                <h4 class="card-title">Filter Laporan Presensi</h4>
                            </div>
                        </div>
                    </div><!--end card-header-->

                    <div class="card-body">
                        <form action="{{ route('teacher.attendance.report') }}" method="GET">
                            <div class="row">
                                <!-- Filter Kelas -->
                                <div class="col-md-3 mb-3">
                                    <label for="kelas_id" class="form-label">
                                        Kelas
                                    </label>
                                    <select name="kelas_id" id="kelas_id" class="form-select">
                                        <option value="">Semua Kelas</option>
                                        @foreach ($kelasList as $kelas)
                                            <option value="{{ $kelas->id }}"
                                                {{ request('kelas_id') == $kelas->id ? 'selected' : '' }}>
                                                {{ $kelas->nama_kelas }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Filter Mata Pelajaran -->
                                <div class="col-md-3 mb-3">
                                    <label for="mata_pelajaran_id" class="form-label">
                                        Mata Pelajaran
                                    </label>
                                    <select name="mata_pelajaran_id" id="mata_pelajaran_id" class="form-select">
                                        <option value="">Semua Mata Pelajaran</option>
                                        @foreach ($mataPelajaranList as $mapel)
                                            <option value="{{ $mapel->id }}"
                                                {{ request('mata_pelajaran_id') == $mapel->id ? 'selected' : '' }}>
                                                {{ $mapel->nama_mapel }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Tanggal Mulai -->
                                <div class="col-md-3 mb-3">
                                    <label for="tanggal_mulai" class="form-label">
                                        Tanggal Mulai
                                    </label>

                                    <input type="date"
                                        name="tanggal_mulai"
                                        id="tanggal_mulai"
                                        class="form-control"
                                        value="{{ request('tanggal_mulai') }}">
                                </div>

                                <!-- Tanggal Selesai -->
                                <div class="col-md-3 mb-3">
                                    <label for="tanggal_selesai" class="form-label">
                                        Tanggal Selesai
                                    </label>

                                    <input type="date"
                                        name="tanggal_selesai"
                                        id="tanggal_selesai"
                                        class="form-control"
                                        value="{{ request('tanggal_selesai') }}">
                                </div>

                            </div>

                            <!-- Tombol Filter -->
                            <div class="text-end">
                                <a href="{{ route('teacher.attendance.report') }}"
                                    class="btn btn-secondary">
                                    <i class="las la-sync-alt"></i>
                                    Reset
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="las la-filter"></i>
                                    Tampilkan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div> <!-- end col -->
        </div> <!-- end row -->

        <!-- Ringkasan Presensi -->
        <div class="row">

            <!-- Hadir -->
            <div class="col-md-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Hadir</h6>
                                <h3 class="mb-0">{{ $totalHadir }}</h3>
                            </div>

                            <div class="avatar-md bg-success-subtle rounded">
                                <i class="las la-check-circle text-success"
                                    style="font-size: 30px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Izin -->
            <div class="col-md-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Izin</h6>
                                <h3 class="mb-0">{{ $totalIzin }}</h3>
                            </div>

                            <div class="avatar-md bg-info-subtle rounded">
                                <i class="las la-envelope text-info"
                                    style="font-size: 30px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sakit -->
            <div class="col-md-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Sakit</h6>
                                <h3 class="mb-0">{{ $totalSakit }}</h3>
                            </div>

                            <div class="avatar-md bg-warning-subtle rounded">
                                <i class="las la-medkit text-warning"
                                    style="font-size: 30px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Alpa -->
            <div class="col-md-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Alpa</h6>
                                <h3 class="mb-0">{{ $totalAlpa }}</h3>
                            </div>

                            <div class="avatar-md bg-danger-subtle rounded">
                                <i class="las la-times-circle text-danger"
                                    style="font-size: 30px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!-- End Ringkasan Presensi -->


        <!-- Tabel Rekap Presensi -->
        <div class="row">
            <div class="col-12">
                <div class="card">

                    <div class="card-header">
                        <div class="row align-items-center">
                            <div class="col">
                                <h4 class="card-title">Rekap Kehadiran Siswa</h4>
                            </div>

                            <div class="col-auto">
                                <button type="button"
                                    class="btn btn-primary"
                                    onclick="window.print()">
                                    <i class="las la-print"></i>
                                    Cetak Laporan
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="table-responsive">
                            <table class="table" id="datatable_1">

                                <thead class="thead-light">
                                    <tr>
                                        <th>No</th>
                                        <th>NIS</th>
                                        <th>Nama Siswa</th>
                                        <th>Kelas</th>
                                        <th>Hadir</th>
                                        <th>Izin</th>
                                        <th>Sakit</th>
                                        <th>Alpa</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @forelse ($rekap as $index => $item)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>

                                            <td>{{ $item->nis }}</td>

                                            <td>{{ $item->nama }}</td>

                                            <td>{{ $item->nama_kelas }}</td>

                                            <td>
                                                <span class="badge bg-success">
                                                    {{ $item->hadir }}
                                                </span>
                                            </td>

                                            <td>
                                                <span class="badge bg-info">
                                                    {{ $item->izin }}
                                                </span>
                                            </td>

                                            <td>
                                                <span class="badge bg-warning">
                                                    {{ $item->sakit }}
                                                </span>
                                            </td>

                                            <td>
                                                <span class="badge bg-danger">
                                                    {{ $item->alpa }}
                                                </span>
                                            </td>
                                        </tr>

                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center">
                                                Belum ada data laporan presensi.
                                            </td>
                                        </tr>
                                    @endforelse

                                </tbody>

                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <!-- End Tabel Rekap Presensi -->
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