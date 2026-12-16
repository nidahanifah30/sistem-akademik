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
                            <li class="breadcrumb-item active">Detail Presensi</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Detail Presensi Siswa</h4>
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
                        <h4 class="card-title">Informasi Presensi Siswa</h4>
                    </div><!--end card-header-->
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0">
                                <tbody>
                                    <tr>
                                        <th width="30%">Tanggal</th>
                                        <td>{{ $presensiSiswa->tanggal ? \Carbon\Carbon::parse($presensiSiswa->tanggal)->format('d-m-Y') : '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Siswa</th>
                                        <td>
                                            @if ($presensiSiswa->siswa)
                                                {{ $presensiSiswa->siswa->nis }} - {{ $presensiSiswa->siswa->nama }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Jadwal</th>
                                        <td>
                                            @if ($presensiSiswa->jadwal)
                                                {{ $presensiSiswa->jadwal->hari }}
                                                ({{ \Carbon\Carbon::parse($presensiSiswa->jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($presensiSiswa->jadwal->jam_selesai)->format('H:i') }})
                                                - {{ $presensiSiswa->jadwal->mataPelajaran->nama_mapel ?? '-' }}
                                                @if ($presensiSiswa->jadwal->kelas)
                                                    [{{ $presensiSiswa->jadwal->kelas->nama_kelas }}]
                                                @endif
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Status Kehadiran</th>
                                        <td>
                                            @if ($presensiSiswa->status_kehadiran == 'hadir')
                                                <span class="badge bg-success">Hadir</span>
                                            @elseif ($presensiSiswa->status_kehadiran == 'izin')
                                                <span class="badge bg-info">Izin</span>
                                            @elseif ($presensiSiswa->status_kehadiran == 'sakit')
                                                <span class="badge bg-warning text-dark">Sakit</span>
                                            @elseif ($presensiSiswa->status_kehadiran == 'alpa')
                                                <span class="badge bg-danger">Alpa</span>
                                            @else
                                                <span class="badge bg-secondary">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Keterangan</th>
                                        <td>{{ $presensiSiswa->keterangan ?? '-' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3 text-end">
                            <a href="{{ route('admin.attendance.index') }}" class="btn btn-secondary">Kembali</a>
                            <a href="{{ route('admin.attendance.edit', $presensiSiswa->id) }}" class="btn btn-warning">Ubah</a>
                        </div>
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