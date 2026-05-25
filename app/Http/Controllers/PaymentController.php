<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Http\Services\MidtransService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function generate(Request $request, Order $order)
    {
        $midtrans  = new MidtransService();
        $snapToken = $midtrans->generateQris($order);

        $payment = Payment::updateOrCreate(
            ['order_id' => $order->id],
            ['snap_token' => $snapToken, 'status' => 'pending']
        );

        return response()->json([
            'snap_token' => $snapToken,
            'payment'    => $payment,
        ]);
    }

    public function callback(Request $request)
    {
        $orderId = $request->order_id;
        $status  = $request->transaction_status;

        $payment = Payment::where('order_id', $orderId)->first();

        if ($payment) {
            $payment->update([
                'status'         => $status,
                'transaction_id' => $request->transaction_id,
            ]);

            if ($status === 'settlement') {
                $payment->order->update(['status' => 'lunas']);
            }
        }

        return response()->json(['message' => 'OK']);
    }
}