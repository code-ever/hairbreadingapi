<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Stripe\Webhook;
use App\Models\Appointment;

class StripeWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->getContent();
        $sig = $request->header('Stripe-Signature');

        try {
            $event = Webhook::constructEvent(
                $payload,
                $sig,
                config('stripe.webhook_secret')
            );
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid webhook'], 400);
        }

        if ($event->type === 'checkout.session.completed') {

            $session = $event->data->object;
            $data = $session->metadata ?? [];

            $appointment = Appointment::create([
                'name' => $data->name ?? null,
                'phone' => $data->phone ?? null,
                'email' => $data->email ?? null,
                'style' => $data->style ?? null,
                'amount' => $data->amount ?? 0,
                'date' => $data->date ?? null,
                'time' => $data->time ?? null,
                'message' => $data->message ?? null,
                'status' => 'Confirmed',
            ]);

            $this->sendMail(
                'emails.appointment-confirmed',
                'Payment Successful - Appointment Confirmed',
                $data->email ?? null,
                ['appointment' => $appointment]
            );
        }

        return response()->json(['success' => true]);
    }

    private function sendMail($view, $subject, $to, $data = [])
    {
        if (!$to) return;

        Mail::send($view, $data, function ($mail) use ($subject, $to) {
            $mail->to($to)
                ->from(config('mail.from.address'), config('mail.from.name'))
                ->subject($subject);
        });
    }
}