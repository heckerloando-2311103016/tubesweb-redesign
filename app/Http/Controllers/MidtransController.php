<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PaketTransaction;

class MidtransController extends Controller
{
    public function callback(Request $request)
    {
        $serverKey = config('midtrans.server_key');

        $signatureKey = hash(
            'sha512',
            $request->order_id .
            $request->status_code .
            $request->gross_amount .
            $serverKey
        );

        if ($signatureKey !== $request->signature_key) {
            return response()->json([
                'message' => 'Invalid signature'
            ], 403);
        }

        $transaction = PaketTransaction::where(
            'booking_trx_id',
            $request->order_id
        )->first();

        if (!$transaction) {
            return response()->json([
                'message' => 'Transaction not found'
            ], 404);
        }

        if (in_array($request->transaction_status, ['capture', 'settlement'])) {
    $trx->update([
        'payment_status' => 'settlement'
    ]);
}

        return response()->json(['message' => 'OK']);
    }
}
