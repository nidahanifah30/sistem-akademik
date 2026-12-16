<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\TagihanSpp;
use App\Models\PembayaranSpp;
use App\Services\MidtransService;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\RedirectResponse;
use Throwable;
use RuntimeException;

class CheckoutSppController extends Controller
{
    public function __construct(
        protected MidtransService $midtransService
    ) {}

    public function store(int $id): RedirectResponse
    {
        try {

            // Sementara menggunakan ID 1 karena autentikasi belum dibuat
            $siswa = Siswa::findOrFail(1);

            // Memastikan tagihan benar-benar milik siswa
            $tagihan = TagihanSpp::where('id', $id)
                ->where('siswa_id', $siswa->id)
                ->firstOrFail();

            /*
             * Mengunci tagihan dan mencari transaksi pending.
             */
            $pembayaran = DB::transaction(function () use ($tagihan) {

                $tagihanTerkunci = TagihanSpp::whereKey($tagihan->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Memastikan tagihan belum lunas
                if ($tagihanTerkunci->status === 'lunas') {
                    throw new RuntimeException(
                        'Tagihan ini sudah lunas.'
                    );
                }

                // Mencari transaksi pending yang masih tersedia
                $pembayaranPending = PembayaranSpp::where(
                    'tagihan_spp_id',
                    $tagihanTerkunci->id
                )
                    ->where('transaction_status', 'pending')
                    ->latest()
                    ->first();

                if ($pembayaranPending) {
                    return $pembayaranPending;
                }

                // Membuat transaksi baru
                $orderId = 'SPP-' . $tagihanTerkunci->id . '-'
                    . Str::upper(Str::random(12));

                return PembayaranSpp::create([
                    'tagihan_spp_id' => $tagihanTerkunci->id,
                    'order_id' => $orderId,
                    'gross_amount' => $tagihanTerkunci->nominal,
                    'transaction_status' => 'pending',
                ]);
            });

            /*
             * Memeriksa status transaksi ke Midtrans
             * jika transaksi sudah memiliki Snap Token.
             */
            if (!empty($pembayaran->snap_token)) {

                $statusTerbaru = (object) $this->midtransService
                    ->getTransactionStatus($pembayaran->order_id);

                $status = $statusTerbaru->transaction_status ?? null;
                $fraudStatus = $statusTerbaru->fraud_status ?? null;

                // Memastikan Order ID sesuai
                if (
                    !isset($statusTerbaru->order_id) ||
                    $statusTerbaru->order_id !== $pembayaran->order_id
                ) {
                    throw new RuntimeException(
                        'Order ID transaksi tidak sesuai.'
                    );
                }

                // Memastikan nominal tersedia
                if (!isset($statusTerbaru->gross_amount)) {
                    throw new RuntimeException(
                        'Nominal transaksi dari Midtrans tidak tersedia.'
                    );
                }

                // Memastikan nominal sesuai dengan database
                $nominalMidtrans = number_format(
                    (float) $statusTerbaru->gross_amount,
                    2,
                    '.',
                    ''
                );

                $nominalDatabase = number_format(
                    (float) $pembayaran->gross_amount,
                    2,
                    '.',
                    ''
                );

                if ($nominalMidtrans !== $nominalDatabase) {
                    throw new RuntimeException(
                        'Nominal transaksi tidak sesuai.'
                    );
                }

                // Menentukan keberhasilan pembayaran
                $berhasil = $status === 'settlement'
                    || (
                        $status === 'capture'
                        && $fraudStatus === 'accept'
                    );

                /*
                 * Jika pembayaran berhasil, perbarui database.
                 */
                if ($berhasil) {

                    DB::transaction(function () use (
                        $pembayaran,
                        $statusTerbaru,
                        $status
                    ) {

                        $pembayaranTerkunci = PembayaranSpp::whereKey(
                            $pembayaran->id
                        )
                            ->lockForUpdate()
                            ->firstOrFail();

                        $tagihanTerkunci = TagihanSpp::whereKey(
                            $pembayaranTerkunci->tagihan_spp_id
                        )
                            ->lockForUpdate()
                            ->firstOrFail();

                        // Memeriksa transaksi lain yang sudah berhasil
                        $pembayaranLainBerhasil = PembayaranSpp::where(
                            'tagihan_spp_id',
                            $tagihanTerkunci->id
                        )
                            ->where('id', '!=', $pembayaranTerkunci->id)
                            ->where('transaction_status', 'settlement')
                            ->exists();

                        if ($pembayaranLainBerhasil) {
                            Log::warning(
                                'Terdeteksi kemungkinan pembayaran SPP ganda.',
                                [
                                    'tagihan_id' => $tagihanTerkunci->id,
                                    'pembayaran_id' => $pembayaranTerkunci->id,
                                    'order_id' => $pembayaranTerkunci->order_id,
                                ]
                            );
                        }

                        // Memperbarui transaksi pembayaran
                        $pembayaranTerkunci->update([
                            'transaction_id' => $statusTerbaru->transaction_id
                                ?? $pembayaranTerkunci->transaction_id,

                            'payment_method' => $statusTerbaru->payment_type
                                ?? $pembayaranTerkunci->payment_method,

                            'transaction_status' => $status,

                            'paid_at' => $statusTerbaru->settlement_time
                                ?? $statusTerbaru->transaction_time
                                ?? now(),
                        ]);

                        // Memperbarui tagihan
                        $tagihanTerkunci->update([
                            'status' => 'lunas',
                        ]);
                    });

                    return redirect()
                        ->route('student.tagihan-spp.index')
                        ->with(
                            'success',
                            'Pembayaran berhasil. Tagihan SPP sudah lunas.'
                        );
                }

                // Jika transaksi masih pending
                if ($status === 'pending') {

                    return redirect()
                        ->route('student.tagihan-spp.index')
                        ->with('snap_token', $pembayaran->snap_token)
                        ->with(
                            'success',
                            'Silakan lanjutkan pembayaran SPP.'
                        );
                }

                /*
                 * Jika transaksi lama sudah expire, cancel, atau deny,
                 * buat transaksi baru dengan Order ID berbeda.
                 */
                if (in_array($status, ['expire', 'cancel', 'deny'])) {

                    $pembayaran = DB::transaction(function () use (
                        $pembayaran,
                        $status,
                        $tagihan
                    ) {

                        $tagihanTerkunci = TagihanSpp::whereKey($tagihan->id)
                            ->lockForUpdate()
                            ->firstOrFail();

                        // Pastikan tagihan belum lunas
                        if ($tagihanTerkunci->status === 'lunas') {
                            throw new RuntimeException(
                                'Tagihan ini sudah lunas.'
                            );
                        }

                        $pembayaranLama = PembayaranSpp::whereKey(
                            $pembayaran->id
                        )
                            ->lockForUpdate()
                            ->firstOrFail();

                        // Memperbarui transaksi lama
                        $pembayaranLama->update([
                            'transaction_status' => $status,
                        ]);

                        // Membuat Order ID baru
                        $orderIdBaru = 'SPP-' . $tagihanTerkunci->id . '-'
                            . Str::upper(Str::random(12));

                        // Membuat transaksi pembayaran baru
                        return PembayaranSpp::create([
                            'tagihan_spp_id' => $tagihanTerkunci->id,
                            'order_id' => $orderIdBaru,
                            'gross_amount' => $tagihanTerkunci->nominal,
                            'transaction_status' => 'pending',
                        ]);
                    });

                } else {

                    // Status lain perlu diperiksa lebih lanjut
                    throw new RuntimeException(
                        'Status transaksi belum dapat diproses: ' . $status
                    );
                }
            }

            // Mengambil informasi tagihan terbaru
            $tagihan->refresh();

            // Parameter transaksi Midtrans
            $params = [
                'transaction_details' => [
                    'order_id' => $pembayaran->order_id,
                    'gross_amount' => (int) $pembayaran->gross_amount,
                ],

                'item_details' => [
                    [
                        'id' => 'SPP-' . $tagihan->id,
                        'price' => (int) $pembayaran->gross_amount,
                        'quantity' => 1,
                        'name' => 'SPP ' . $tagihan->bulan . '/' . $tagihan->tahun,
                    ],
                ],
            ];

            // Meminta Snap Token ke Midtrans
            $snapToken = $this->midtransService->createTransaction($params);

            // Memastikan Snap Token berhasil dibuat
            if (empty($snapToken)) {
                throw new RuntimeException(
                    'Midtrans tidak mengembalikan Snap Token.'
                );
            }

            // Menyimpan Snap Token
            $pembayaran->update([
                'snap_token' => $snapToken,
            ]);

            return redirect()
                ->route('student.tagihan-spp.index')
                ->with('snap_token', $snapToken)
                ->with(
                    'success',
                    'Transaksi berhasil dibuat. Silakan lanjutkan pembayaran.'
                );

        } catch (Throwable $e) {

            Log::error('Gagal membuat transaksi SPP Midtrans', [
                'tagihan_id' => $id,
                'error' => $e->getMessage(),
            ]);

            if ($e->getMessage() === 'Tagihan ini sudah lunas.') {
                return back()->with('error', $e->getMessage());
            }

            return back()->with(
                'error',
                'Gagal membuat transaksi pembayaran. Silakan coba kembali.'
            );
        }
    }
}