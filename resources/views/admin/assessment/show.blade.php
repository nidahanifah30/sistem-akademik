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
                            <li class="breadcrumb-item active">Detail Penilaian</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Detail Penilaian</h4>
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
                        <h4 class="card-title">Informasi Penilaian</h4>
                    </div><!--end card-header-->
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered mb-0">
                                <tbody>
                                    <tr>
                                        <th width="30%">Siswa</th>
                                        <td>
                                            @if ($nilai->siswa)
                                                {{ $nilai->siswa->nis }} - {{ $nilai->siswa->nama }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Jadwal</th>
                                        <td>
                                            @if ($nilai->jadwal)
                                                {{ $nilai->jadwal->hari }}
                                                ({{ \Carbon\Carbon::parse($nilai->jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($nilai->jadwal->jam_selesai)->format('H:i') }})
                                                - {{ $nilai->jadwal->mataPelajaran->nama_mapel ?? '-' }}
                                                @if ($nilai->jadwal->kelas)
                                                    [{{ $nilai->jadwal->kelas->nama_kelas }}]
                                                @endif
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Nilai Tugas</th>
                                        <td>{{ $nilai->nilai_tugas !== null ? number_format($nilai->nilai_tugas, 2) : '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Nilai UTS</th>
                                        <td>{{ $nilai->nilai_uts !== null ? number_format($nilai->nilai_uts, 2) : '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Nilai UAS</th>
                                        <td>{{ $nilai->nilai_uas !== null ? number_format($nilai->nilai_uas, 2) : '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Nilai Akhir</th>
                                        <td>{{ $nilai->nilai_akhir !== null ? number_format($nilai->nilai_akhir, 2) : '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Nilai Huruf</th>
                                        <td>{{ $nilai->nilai_huruf ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Status Publikasi</th>
                                        <td>
                                            @if ($nilai->status_publikasi)
                                                <span class="badge bg-success">Dipublikasi</span>
                                            @else
                                                <span class="badge bg-secondary">Draft</span>
                                            @endif
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3 text-end">
                            <a href="{{ route('admin.assessment.index') }}" class="btn btn-secondary">Kembali</a>
                            <a href="{{ route('admin.assessment.edit', $assessment->id) }}" class="btn btn-warning">Ubah</a>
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