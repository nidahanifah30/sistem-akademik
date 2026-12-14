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
                            <li class="breadcrumb-item active">Laporan Pembayaran</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Laporan Pembayaran SPP</h4>
                </div>
                <!--end page-title-box-->
            </div>
            <!--end col-->
        </div>
        <!-- end page title end breadcrumb -->

        <!-- Filter Laporan Pembayaran -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row align-items-center">
                            <div class="col">
                                <h4 class="card-title">Filter Laporan Pembayaran</h4>
                            </div>
                        </div>
                    </div>
                    <!--end card-header-->
                    <div class="card-body">
                        <form action="{{ route('admin.pembayaran-spp.report') }}" method="GET">
                            <div class="row">
                                <!-- Filter Bulan -->
                                <div class="col-md-3 mb-3">
                                    <label for="bulan" class="form-label">Bulan</label>
                                    <select name="bulan" id="bulan" class="form-select">
                                        <option value="">Semua Bulan</option>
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
                                                {{ request('bulan') == $angka ? 'selected' : '' }}>
                                                {{ $namaBulan }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Filter Tahun -->
                                <div class="col-md-3 mb-3">
                                    <label for="tahun" class="form-label">Tahun</label>
                                    <select name="tahun" id="tahun" class="form-select">
                                        <option value="">Semua Tahun</option>
                                        @for ($tahun = date('Y'); $tahun >= 2020; $tahun--)
                                            <option value="{{ $tahun }}"
                                                {{ request('tahun') == $tahun ? 'selected' : '' }}>
                                                {{ $tahun }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>

                                <!-- Filter Status -->
                                <div class="col-md-3 mb-3">
                                    <label for="status" class="form-label">Status Pembayaran</label>
                                    <select name="status" id="status" class="form-select">
                                        <option value="">Semua Status</option>
                                        <option value="settlement"
                                            {{ request('status') == 'settlement' ? 'selected' : '' }}>
                                            Berhasil
                                        </option>
                                        <option value="pending"
                                            {{ request('status') == 'pending' ? 'selected' : '' }}>
                                            Menunggu Pembayaran
                                        </option>
                                        <option value="expire"
                                            {{ request('status') == 'expire' ? 'selected' : '' }}>
                                            Kedaluwarsa
                                        </option>
                                        <option value="cancel"
                                            {{ request('status') == 'cancel' ? 'selected' : '' }}>
                                            Dibatalkan
                                        </option>
                                        <option value="deny"
                                            {{ request('status') == 'deny' ? 'selected' : '' }}>
                                            Ditolak
                                        </option>
                                        <option value="refund"
                                            {{ request('status') == 'refund' ? 'selected' : '' }}>
                                            Refund
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <!-- Tombol Filter -->
                            <div class="text-end">
                                <a href="{{ route('admin.pembayaran-spp.report') }}"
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
            </div>
            <!--end col-->
        </div>
        <!--end row-->

        <!-- Ringkasan Pembayaran -->
        <div class="row">
            <!-- Total Transaksi -->
            <div class="col-md-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Total Transaksi</h6>
                                <h3 class="mb-0">{{ $totalTransaksi }}</h3>
                            </div>
                            <div class="avatar-md bg-info-subtle rounded">
                                <i class="las la-receipt text-info" style="font-size: 30px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pembayaran Berhasil -->
            <div class="col-md-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Pembayaran Berhasil</h6>
                                <h3 class="mb-0">{{ $totalBerhasil }}</h3>
                            </div>
                            <div class="avatar-md bg-success-subtle rounded">
                                <i class="las la-check-circle text-success" style="font-size: 30px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Menunggu Pembayaran -->
            <div class="col-md-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Menunggu Pembayaran</h6>
                                <h3 class="mb-0">{{ $totalPending }}</h3>
                            </div>
                            <div class="avatar-md bg-warning-subtle rounded">
                                <i class="las la-clock text-warning" style="font-size: 30px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Penerimaan -->
            <div class="col-md-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Total Penerimaan</h6>
                                <h3 class="mb-0">
                                    Rp{{ number_format($totalNominalBerhasil, 0, ',', '.') }}
                                </h3>
                            </div>
                            <div class="avatar-md bg-primary-subtle rounded">
                                <i class="las la-wallet text-primary" style="font-size: 30px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Ringkasan Pembayaran -->

        <!-- Tabel Rekap Pembayaran -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row align-items-center">
                            <div class="col">
                                <h4 class="card-title">Rekap Pembayaran SPP</h4>
                            </div>
                            <div class="col-auto">
                                <button type="button" class="btn btn-primary" onclick="window.print()">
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
                                        <th>Order ID</th>
                                        <th>NIS</th>
                                        <th>Nama Siswa</th>
                                        <th>Periode</th>
                                        <th>Tanggal Pembayaran</th>
                                        <th>Nominal</th>
                                        <th>Metode Pembayaran</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($pembayaran as $index => $item)
                                        <tr>
                                            <td>{{ $pembayaran->firstItem() + $index }}</td>
                                            <td>{{ $item->order_id }}</td>
                                            <td>{{ $item->tagihanSpp->siswa->nis ?? '-' }}</td>
                                            <td>{{ $item->tagihanSpp->siswa->nama ?? '-' }}</td>
                                            <td>
                                                @php
                                                    $namaBulan = [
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
                                                    ];
                                                @endphp
                                                {{ $namaBulan[$item->tagihanSpp->bulan ?? 0] ?? '-' }}
                                                {{ $item->tagihanSpp->tahun ?? '' }}
                                            </td>
                                            <td>
                                                {{ $item->paid_at ? $item->paid_at->format('d-m-Y H:i') : '-' }}
                                            </td>
                                            <td>
                                                Rp{{ number_format($item->gross_amount, 0, ',', '.') }}
                                            </td>
                                            <td>{{ $item->payment_method ?? '-' }}</td>
                                            <td>
                                                @if ($item->transaction_status == 'settlement')
                                                    <span class="badge bg-success">Berhasil</span>
                                                @elseif ($item->transaction_status == 'pending')
                                                    <span class="badge bg-warning">Menunggu Pembayaran</span>
                                                @elseif ($item->transaction_status == 'expire')
                                                    <span class="badge bg-secondary">Kedaluwarsa</span>
                                                @elseif ($item->transaction_status == 'cancel')
                                                    <span class="badge bg-danger">Dibatalkan</span>
                                                @elseif ($item->transaction_status == 'deny')
                                                    <span class="badge bg-danger">Ditolak</span>
                                                @elseif ($item->transaction_status == 'refund')
                                                    <span class="badge bg-info">Refund</span>
                                                @else
                                                    <span class="badge bg-secondary">
                                                        {{ ucfirst($item->transaction_status) }}
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center">
                                                Belum ada data laporan pembayaran SPP.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <!-- Pagination -->
                        <div class="mt-3">
                            {{ $pembayaran->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Tabel Rekap Pembayaran -->
    </div>
    <!-- container -->

    <!--Start Rightbar/offcanvas-->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="Appearance" aria-labelledby="AppearanceLabel">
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