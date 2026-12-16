<?php

namespace App\Http\Controllers;

use App\Models\PembayaranSpp;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class MidtransWebhookController extends Controller
{
    public function __construct(
        protected MidtransService $midtransService
    ) {}

    public function handle(Request $request): JsonResponse
    {
        // Mengambil data notifikasi
        $notification = $request->all();

        Log::info('Midtrans notification diterima', [
            'order_id' => $request->input('order_id'),
            'transaction_status' => $request->input('transaction_status'),
        ]);

        // Memastikan field wajib tersedia
        $requiredFields = [
            'order_id',
            'status_code',
            'gross_amount',
            'signature_key',
            'transaction_status',
        ];

        foreach ($requiredFields as $field) {

            if (
                !isset($notification[$field]) ||
                $notification[$field] === ''
            ) {
                return response()->json([
                    'message' => 'Data notifikasi tidak lengkap.',
                ], 400);
            }
        }

        // Mengambil Signature Secret Key
        $signatureKey = config('services.midtrans.signature_key');

        if (empty($signatureKey)) {

            Log::error('Midtrans Signature Secret Key belum dikonfigurasi.');

            return response()->json([
                'message' => 'Konfigurasi pembayaran tidak tersedia.',
            ], 500);
        }

        // Memverifikasi signature notifikasi
        $signature = hash(
            'sha512',
            $notification['order_id'] .
            $notification['status_code'] .
            $notification['gross_amount'] .
            $signatureKey
        );

        if (!hash_equals($signature, $notification['signature_key'])) {

            Log::warning('Signature Midtrans tidak valid.', [
                'order_id' => $notification['order_id'],
            ]);

            return response()->json([
                'message' => 'Signature tidak valid.',
            ], 403);
        }

        try {

            // Mengambil status transaksi terbaru langsung dari Midtrans
            $statusTerbaru = (object) $this->midtransService
                ->getTransactionStatus($notification['order_id']);

            // Memastikan Order ID sesuai
            if (
                !isset($statusTerbaru->order_id) ||
                $statusTerbaru->order_id !== $notification['order_id']
            ) {
                throw new RuntimeException(
                    'Order ID dari Get Status API tidak sesuai.'
                );
            }

            // Memastikan nominal tersedia
            if (!isset($statusTerbaru->gross_amount)) {
                throw new RuntimeException(
                    'Nominal transaksi dari Midtrans tidak tersedia.'
                );
            }

            $status = $statusTerbaru->transaction_status ?? null;
            $fraudStatus = $statusTerbaru->fraud_status ?? null;

            if (empty($status)) {
                throw new RuntimeException(
                    'Status transaksi dari Midtrans tidak tersedia.'
                );
            }

            // Menentukan keberhasilan pembayaran
            $berhasil = $status === 'settlement'
                || (
                    $status === 'capture'
                    && $fraudStatus === 'accept'
                );

            // Memproses notifikasi dalam database transaction
            DB::transaction(function () use (
                $statusTerbaru,
                $status,
                $fraudStatus,
                $berhasil
            ) {

                // Mengunci transaksi pembayaran
                $pembayaran = PembayaranSpp::where(
                    'order_id',
                    $statusTerbaru->order_id
                )
                    ->lockForUpdate()
                    ->first();

                if (!$pembayaran) {
                    throw new RuntimeException(
                        'Transaksi pembayaran tidak ditemukan.'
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
                        'Nominal pembayaran tidak sesuai.'
                    );
                }

                // Mengunci data tagihan
                $tagihan = $pembayaran->tagihanSpp()
                    ->lockForUpdate()
                    ->firstOrFail();

                // Memeriksa transaksi lain yang sudah berhasil
                $pembayaranLainBerhasil = false;

                if ($berhasil) {

                    $pembayaranLainBerhasil = PembayaranSpp::where(
                        'tagihan_spp_id',
                        $tagihan->id
                    )
                        ->where('id', '!=', $pembayaran->id)
                        ->where('transaction_status', 'settlement')
                        ->exists();
                }

                // Mencatat kemungkinan pembayaran ganda
                if ($pembayaranLainBerhasil) {

                    Log::warning(
                        'Terdeteksi kemungkinan pembayaran SPP ganda.',
                        [
                            'tagihan_id' => $tagihan->id,
                            'pembayaran_id' => $pembayaran->id,
                            'order_id' => $pembayaran->order_id,
                        ]
                    );
                }

                // Memperbarui informasi transaksi
                $pembayaran->transaction_id =
                    $statusTerbaru->transaction_id
                    ?? $pembayaran->transaction_id;

                $pembayaran->payment_method =
                    $statusTerbaru->payment_type
                    ?? $pembayaran->payment_method;

                $pembayaran->transaction_status = $status;

                // Menyimpan waktu pembayaran
                if ($berhasil) {

                    $pembayaran->paid_at =
                        $statusTerbaru->settlement_time
                        ?? $statusTerbaru->transaction_time
                        ?? now();
                }

                $pembayaran->save();

                // Memperbarui tagihan jika pembayaran berhasil
                if ($berhasil) {

                    $tagihan->update([
                        'status' => 'lunas',
                    ]);
                }

                // Mencatat refund dan chargeback untuk pemeriksaan admin
                if (in_array($status, [
                    'refund',
                    'partial_refund',
                    'chargeback',
                    'partial_chargeback',
                ])) {

                    Log::warning(
                        'Transaksi SPP memerlukan pemeriksaan refund atau chargeback.',
                        [
                            'tagihan_id' => $tagihan->id,
                            'pembayaran_id' => $pembayaran->id,
                            'order_id' => $pembayaran->order_id,
                            'transaction_status' => $status,
                        ]
                    );
                }

                // Mencatat transaksi capture yang masih perlu ditinjau
                if (
                    $status === 'capture'
                    && $fraudStatus !== 'accept'
                ) {

                    Log::warning(
                        'Transaksi capture SPP belum mendapatkan fraud status accept.',
                        [
                            'tagihan_id' => $tagihan->id,
                            'pembayaran_id' => $pembayaran->id,
                            'order_id' => $pembayaran->order_id,
                            'fraud_status' => $fraudStatus,
                        ]
                    );
                }
            });

            return response()->json([
                'message' => 'Notifikasi berhasil diproses.',
            ], 200);

        } catch (\Throwable $e) {

            Log::error('Gagal memproses notifikasi Midtrans.', [
                'order_id' => $notification['order_id'] ?? null,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Gagal memproses notifikasi.',
            ], 500);
        }
    }
}