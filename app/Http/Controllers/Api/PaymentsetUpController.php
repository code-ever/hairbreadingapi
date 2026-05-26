<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PaymentsetUp;
use Illuminate\Http\Request;

class PaymentsetUpController extends Controller
{
    /**
     * GET PAYMENT SETTINGS
     */
    public function index()
    {
        $payment = PaymentsetUp::first();

        return response()->json($payment);
    }

    /**
     * CREATE PAYMENT SETTINGS
     */
    public function store(Request $request)
{
    $request->validate([
        'stripe_public_key' => 'required',
        'stripe_secret_key' => 'required',
    ]);

    $payment = PaymentsetUp::updateOrCreate(
        ['id' => 1],
        [
            'stripe_public_key' => $request->stripe_public_key,
            'stripe_secret_key' => $request->stripe_secret_key,
        ]
    );

    return response()->json([
        'message' => 'Payment setup saved successfully',
        'data' => $payment
    ]);
}

    /**
     * UPDATE PAYMENT SETTINGS
     */
    public function update(Request $request, PaymentsetUp $paymentsetUp)
    {
        $request->validate([
            'stripe_public_key' => 'required',
            'stripe_secret_key' => 'required',
        ]);

        $paymentsetUp->update([
            'stripe_public_key' => $request->stripe_public_key,
            'stripe_secret_key' => $request->stripe_secret_key,
        ]);

        return response()->json([
            'message' => 'Payment setup updated successfully',
            'data' => $paymentsetUp
        ]);
    }

    /**
     * DELETE PAYMENT SETTINGS
     */
    public function destroy(PaymentsetUp $paymentsetUp)
    {
        $paymentsetUp->delete();

        return response()->json([
            'message' => 'Deleted successfully'
        ]);
    }
}