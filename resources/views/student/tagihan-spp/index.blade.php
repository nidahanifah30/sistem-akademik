@extends('student.layouts.app')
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
                            <li class="breadcrumb-item active">Tagihan SPP</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Tagihan SPP Saya</h4>
                </div>
                <!--end page-title-box-->
            </div>
            <!--end col-->
        </div>
        <!-- end page title end breadcrumb -->

        <!-- Ringkasan Tagihan SPP -->
        <div class="row">
            <!-- Total Tagihan -->
            <div class="col-md-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Total Tagihan</h6>
                                <h3 class="mb-0">{{ $totalTagihan }}</h3>
                            </div>
                            <div class="avatar-md bg-info-subtle rounded">
                                <i class="las la-file-invoice text-info" style="font-size: 30px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tagihan Lunas -->
            <div class="col-md-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Tagihan Lunas</h6>
                                <h3 class="mb-0">{{ $totalLunas }}</h3>
                            </div>
                            <div class="avatar-md bg-success-subtle rounded">
                                <i class="las la-check-circle text-success" style="font-size: 30px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Belum Dibayar -->
            <div class="col-md-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Belum Dibayar</h6>
                                <h3 class="mb-0">{{ $totalBelumBayar }}</h3>
                            </div>
                            <div class="avatar-md bg-warning-subtle rounded">
                                <i class="las la-clock text-warning" style="font-size: 30px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Tunggakan -->
            <div class="col-md-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Total Tunggakan</h6>
                                <h3 class="mb-0">
                                    Rp{{ number_format($totalTunggakan, 0, ',', '.') }}
                                </h3>
                            </div>
                            <div class="avatar-md bg-danger-subtle rounded">
                                <i class="las la-wallet text-danger" style="font-size: 30px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Ringkasan Tagihan SPP -->

        <!-- Tabel Tagihan SPP -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row align-items-center">
                            <div class="col">
                                <h4 class="card-title">Riwayat Tagihan SPP</h4>
                            </div>
                        </div>
                    </div>
                    <!--end card-header-->
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table" id="datatable_1">
                                <thead class="thead-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Periode</th>
                                        <th>Nominal</th>
                                        <th>Jatuh Tempo</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($tagihan as $index => $item)
                                        <tr>
                                            <td>{{ $tagihan->firstItem() + $index }}</td>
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
                                                {{ $namaBulan[$item->bulan] ?? '-' }}
                                                {{ $item->tahun }}
                                            </td>
                                            <td>
                                                Rp{{ number_format($item->nominal, 0, ',', '.') }}
                                            </td>
                                            <td>
                                                {{ $item->tanggal_jatuh_tempo->format('d-m-Y') }}
                                            </td>
                                            <td>
                                                @if ($item->status == 'lunas')
                                                    <span class="badge bg-success">Lunas</span>
                                                @else
                                                    <span class="badge bg-warning">Belum Bayar</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($item->status === 'belum_bayar')
                                                    <form action="{{ route('student.tagihan-spp.bayar', $item->id) }}" method="POST">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-primary">
                                                            <i class="ri-bank-card-line me-1"></i>
                                                            Bayar
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="text-success">
                                                        <i class="ri-checkbox-circle-line"></i>
                                                        Selesai
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">
                                                Belum ada tagihan SPP.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <!-- Pagination -->
                        <div class="mt-3">
                            {{ $tagihan->links() }}
                        </div>
                    </div>
                </div>
            </div>
            <!--end col-->
        </div>
        <!--end row-->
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

    {{-- Script Midtrans --}}
    @if (session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Pembayaran Gagal',
                    text: @json(session('error')),
                });
            });
        </script>
    @endif
    {{-- Script Midtrans --}}
    @if (session('snap_token'))
        <script
            src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="{{ config('services.midtrans.client_key') }}">
        </script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const snapToken = @json(session('snap_token'));
                if (typeof window.snap === 'undefined') {
                    console.error('Midtrans Snap gagal dimuat.');
                    alert('Layanan pembayaran gagal dimuat. Periksa koneksi atau konfigurasi Midtrans.');
                    return;
                }
                if (!snapToken) {
                    console.error('Snap Token tidak tersedia.');
                    return;
                }
                window.snap.pay(snapToken, {
                    onSuccess: function(result) {
                        alert('Pembayaran berhasil diproses.');
                        window.location.reload();
                    },
                    onPending: function(result) {
                        alert('Pembayaran belum selesai. Silakan selesaikan pembayaran.');
                        window.location.reload();
                    },
                    onError: function(result) {
                        console.error('Midtrans Error:', result);
                        alert('Terjadi kesalahan saat memproses pembayaran.');
                    },
                    onClose: function() {
                        console.log('Jendela pembayaran ditutup.');
                    }
                });
            });
        </script>
    @endif
@endsection