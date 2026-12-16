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
                            <li class="breadcrumb-item"><a href="#">Akademik</a></li>
                            <li class="breadcrumb-item active">Rekap Penilaian</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Rekap Penilaian Siswa</h4>
                </div>
            </div>
        </div>

        <!-- Filter Penilaian -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Filter Rekap Penilaian</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.assessment.report') }}" method="GET">
                            <div class="row">
                                <!-- Filter Kelas -->
                                <div class="col-md-6 mb-3">
                                    <label for="kelas_id" class="form-label">Kelas</label>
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
                                <div class="col-md-6 mb-3">
                                    <label for="mata_pelajaran_id" class="form-label">Mata Pelajaran</label>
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
                            </div>

                            <!-- Tombol Filter -->
                            <div class="text-end">
                                <a href="{{ route('admin.assessment.report') }}" class="btn btn-secondary">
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
            </div>
        </div>

        <!-- Ringkasan Penilaian -->
        <div class="row">
            <!-- Total Siswa Dinilai -->
            <div class="col-md-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Total Siswa Dinilai</h6>
                                <h3 class="mb-0">{{ $totalDinilai }}</h3>
                            </div>
                            <div class="avatar-md bg-primary-subtle rounded">
                                <i class="las la-users text-primary" style="font-size: 30px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rata-rata Nilai -->
            <div class="col-md-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Rata-rata Nilai</h6>
                                <h3 class="mb-0">{{ number_format((float) $rataRata, 2) }}</h3>
                            </div>
                            <div class="avatar-md bg-info-subtle rounded">
                                <i class="las la-chart-line text-info" style="font-size: 30px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Nilai Tertinggi -->
            <div class="col-md-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Nilai Tertinggi</h6>
                                <h3 class="mb-0">{{ number_format((float) $nilaiTertinggi, 2) }}</h3>
                            </div>
                            <div class="avatar-md bg-success-subtle rounded">
                                <i class="las la-trophy text-success" style="font-size: 30px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Nilai Terendah -->
            <div class="col-md-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Nilai Terendah</h6>
                                <h3 class="mb-0">{{ number_format((float) $nilaiTerendah, 2) }}</h3>
                            </div>
                            <div class="avatar-md bg-warning-subtle rounded">
                                <i class="las la-chart-bar text-warning" style="font-size: 30px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Ringkasan Penilaian -->

        <!-- Tabel Rekap Penilaian -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row align-items-center">
                            <div class="col">
                                <h4 class="card-title">Daftar Rekap Nilai Siswa</h4>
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
                                        <th>Mata Pelajaran</th>
                                        <th>Tugas</th>
                                        <th>UTS</th>
                                        <th>UAS</th>
                                        <th>Nilai Akhir</th>
                                        <th>Huruf</th>
                                        <th>Publikasi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($rekap as $index => $item)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $item->nis }}</td>
                                            <td>{{ $item->nama }}</td>
                                            <td>{{ $item->nama_kelas }}</td>
                                            <td>{{ $item->nama_mapel }}</td>
                                            <td>
                                                {{ $item->nilai_tugas !== null ? number_format((float) $item->nilai_tugas, 2) : '-' }}
                                            </td>
                                            <td>
                                                {{ $item->nilai_uts !== null ? number_format((float) $item->nilai_uts, 2) : '-' }}
                                            </td>
                                            <td>
                                                {{ $item->nilai_uas !== null ? number_format((float) $item->nilai_uas, 2) : '-' }}
                                            </td>
                                            <td>
                                                <strong>
                                                    {{ $item->nilai_akhir !== null ? number_format((float) $item->nilai_akhir, 2) : '-' }}
                                                </strong>
                                            </td>
                                            <td>
                                                @if ($item->nilai_huruf)
                                                    <span class="badge bg-primary">
                                                        {{ $item->nilai_huruf }}
                                                    </span>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>
                                                @if ($item->status_publikasi)
                                                    <span class="badge bg-success">Dipublikasi</span>
                                                @else
                                                    <span class="badge bg-secondary">Draft</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="11" class="text-center">
                                                Belum ada data rekap penilaian.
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
        <!-- End Tabel Rekap Penilaian -->
        <!-- Tombol Kembali -->
        <div class="row mb-3">
            <div class="col-12 text-end">
                <a href="{{ route('admin.assessment.index') }}" class="btn btn-secondary">
                    <i class="las la-arrow-left"></i>
                    Kembali
                </a>
            </div>
        </div>
    </div>
    <!-- End Container -->
@endsection