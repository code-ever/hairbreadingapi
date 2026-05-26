<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\apointment;
use App\Models\PaymentsetUp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class ApointmentController extends Controller
{
    /**
     * ==============================
     * GET ALL APPOINTMENTS
     * ==============================
     */
    public function index()
    {
        return response()->json(
            apointment::latest()->get()
        );
    }

    /**
     * ==============================
     * CREATE STRIPE CHECKOUT SESSION
     * ==============================
     */
    public function createStripeSession(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'email' => 'required|email',
            'style' => 'nullable',
            'amount' => 'required',
            'date' => 'required',
            'time' => 'nullable',
            'message' => 'nullable',
        ]);

        // ✅ GET STRIPE SETTINGS FROM DB
        $payment = PaymentsetUp::first();

        if (!$payment || !$payment->stripe_secret_key) {
            return response()->json([
                'message' => 'Stripe is not configured'
            ], 500);
        }

        Stripe::setApiKey($payment->stripe_secret_key);

        $session = Session::create([
            'payment_method_types' => ['card'],
            'mode' => 'payment',

            'customer_email' => $request->email,

            'line_items' => [[
                'price_data' => [
                    'currency' => $payment->currency ?? 'usd',
                    'product_data' => [
                        'name' => $request->style ?? 'Appointment Booking',
                    ],
                    'unit_amount' => $request->amount * 100,
                ],
                'quantity' => 1,
            ]],

            'success_url' =>
                env('APP_URL') . '/payment-success?session_id={CHECKOUT_SESSION_ID}',

            'cancel_url' =>
                env('APP_URL') . '/payment-cancel',

            // 🔥 STORE DATA IN STRIPE METADATA
            'metadata' => [
                'name' => $request->name,
                'phone' => $request->phone,
                'email' => $request->email,
                'style' => $request->style,
                'amount' => $request->amount,
                'date' => $request->date,
                'time' => $request->time,
                'message' => $request->message,
            ],
        ]);

        return response()->json([
            'url' => $session->url
        ]);
    }

    /**
     * ==============================
     * PAYMENT SUCCESS (CREATE APPOINTMENT)
     * ==============================
     */
    public function paymentSuccess(Request $request)
    {
        $payment = PaymentsetUp::first();

        Stripe::setApiKey($payment->stripe_secret_key);

        // Retrieve Stripe session
        $session = Session::retrieve($request->session_id);

        $data = $session->metadata;

        // CREATE APPOINTMENT AFTER PAYMENT SUCCESS
        $appointment = apointment::create([
            'name' => $data->name,
            'phone' => $data->phone,
            'email' => $data->email,
            'style' => $data->style,
            'amount' => $data->amount,
            'date' => $data->date,
            'time' => $data->time,
            'message' => $data->message,
            'status' => 'Confirmed', // ✅ PAID = CONFIRMED
        ]);

        // SEND EMAIL AFTER SUCCESS
        $this->sendMail(
            'emails.admin-appointment',
            'New Paid Appointment',
            'admin@yourcompany.com',
            ['appointment' => $appointment]
        );

        return response()->json([
            'message' => 'Payment successful & appointment created',
            'data' => $appointment
        ]);
    }

    /**
     * ==============================
     * UPDATE STATUS
     * ==============================
     */
    public function update(Request $request, apointment $apointment)
    {
        $request->validate([
            'status' => 'required|in:Confirmed,Cancelled'
        ]);

        $apointment->update([
            'status' => $request->status
        ]);

        if ($request->status === 'Confirmed') {
            $this->sendMail(
                'emails.appointment-confirmed',
                'Appointment Confirmed',
                $apointment->email,
                ['appointment' => $apointment]
            );
        }

        if ($request->status === 'Cancelled') {
            $this->sendMail(
                'emails.appointment-cancelled',
                'Appointment Cancelled',
                $apointment->email,
                ['appointment' => $apointment]
            );
        }

        return response()->json([
            'message' => 'Appointment updated successfully',
            'data' => $apointment
        ]);
    }

    /**
     * ==============================
     * DELETE
     * ==============================
     */
    public function destroy(apointment $apointment)
    {
        $apointment->delete();

        return response()->json([
            'message' => 'Deleted successfully'
        ]);
    }

    /**
     * ==============================
     * EMAIL FUNCTION
     * ==============================
     */
    private function sendMail($view, $subject, $to, $data = [])
    {
        Mail::send($view, $data, function ($mail) use ($subject, $to) {
            $mail->to($to)
                ->from(config('mail.from.address'), config('mail.from.name'))
                ->subject($subject);
        });
    }
}