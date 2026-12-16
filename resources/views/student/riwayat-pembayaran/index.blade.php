@extends('student.layouts.app')
@section('content')
    <div class="container-fluid">
        {{-- Breadcrumb --}}
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <div>
                        <h4 class="mb-sm-0">Riwayat Pembayaran SPP</h4>
                        <p class="text-muted mb-0">
                            Daftar transaksi pembayaran SPP yang pernah dilakukan.
                        </p>
                    </div>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item">Sistem Akademik</li>
                            <li class="breadcrumb-item">Keuangan</li>
                            <li class="breadcrumb-item active">Riwayat Pembayaran</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        {{-- Ringkasan --}}
        <div class="row">
            <div class="col-md-4">
                <div class="card card-animate">
                    <div class="card-body">
                        <p class="text-muted mb-2">Total Transaksi</p>
                        <h4 class="mb-0">{{ $totalTransaksi }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-animate">
                    <div class="card-body">
                        <p class="text-muted mb-2">Pembayaran Berhasil</p>
                        <h4 class="mb-0 text-success">{{ $totalBerhasil }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-animate">
                    <div class="card-body">
                        <p class="text-muted mb-2">Menunggu Pembayaran</p>
                        <h4 class="mb-0 text-warning">{{ $totalPending }}</h4>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabel Riwayat Pembayaran --}}
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Daftar Riwayat Pembayaran</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Order ID</th>
                                        <th>Periode</th>
                                        <th>Tanggal Transaksi</th>
                                        <th>Nominal</th>
                                        <th>Metode Pembayaran</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($pembayaran as $index => $item)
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
                                        <tr>
                                            <td>{{ $pembayaran->firstItem() + $index }}</td>
                                            <td>{{ $item->order_id }}</td>
                                            <td>
                                                {{ $namaBulan[$item->tagihanSpp->bulan] ?? '-' }}
                                                {{ $item->tagihanSpp->tahun }}
                                            </td>
                                            <td>
                                                {{ $item->created_at->format('d-m-Y H:i') }}
                                            </td>
                                            <td>
                                                Rp{{ number_format($item->gross_amount, 0, ',', '.') }}
                                            </td>
                                            <td>
                                                {{ $item->payment_method ?? '-' }}
                                            </td>
                                            <td>
                                                @if ($item->transaction_status === 'settlement')
                                                    <span class="badge bg-success">Berhasil</span>
                                                @elseif ($item->transaction_status === 'pending')
                                                    <span class="badge bg-warning text-dark">Menunggu Pembayaran</span>
                                                @elseif ($item->transaction_status === 'expire')
                                                    <span class="badge bg-secondary">Kedaluwarsa</span>
                                                @elseif ($item->transaction_status === 'cancel')
                                                    <span class="badge bg-danger">Dibatalkan</span>
                                                @elseif ($item->transaction_status === 'deny')
                                                    <span class="badge bg-danger">Ditolak</span>
                                                @elseif ($item->transaction_status === 'refund')
                                                    <span class="badge bg-info">Dikembalikan</span>
                                                @else
                                                    <span class="badge bg-secondary">
                                                        {{ ucfirst($item->transaction_status) }}
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-4">
                                                Belum ada riwayat pembayaran SPP.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        {{-- Pagination --}}
                        <div class="mt-3">
                            {{ $pembayaran->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection