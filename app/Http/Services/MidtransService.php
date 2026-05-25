<?php
namespace App\Http\Services;

use Midtrans\Config;
use Midtrans\Snap;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    public function generateQris($order)
    {
        $params = [
            'transaction_details' => [
                'order_id'     => 'ORDER-' . $order->id . '-' . time(),
                'gross_amount' => (int) $order->total,
            ],
            'customer_details' => [
                'first_name' => 'Pembeli Kantin',
            ],
            'enabled_payments' => ['gopay', 'shopeepay', 'other_qris'],
        ];

        return Snap::getSnapToken($params);
    }
}