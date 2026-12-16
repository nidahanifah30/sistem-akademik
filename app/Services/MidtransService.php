<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;
use RuntimeException;

class MidtransService
{
    public function __construct()
    {
        $serverKey = config('services.midtrans.server_key');

        if (empty($serverKey)) {
            throw new RuntimeException(
                'Midtrans Server Key belum dikonfigurasi.'
            );
        }

        Config::$serverKey = $serverKey;
        Config::$isProduction = (bool) config('services.midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    /**
     * Membuat Snap Token untuk transaksi pembayaran.
     */
    public function createTransaction(array $params): string
    {
        return Snap::getSnapToken($params);
    }

    /**
     * Mengambil status transaksi langsung dari Midtrans.
     */
    public function getTransactionStatus(string $orderId): array
    {
        return (array) Transaction::status($orderId);
    }
}