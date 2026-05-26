<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\ContactMessageMail;

class MessageController extends Controller
{
    // GET ALL MESSAGES
    public function index()
    {
        Log::info("Fetching all messages");

        return response()->json([
            "status" => true,
            "data" => Message::latest()->get()
        ]);
    }

    // STORE MESSAGE + SEND EMAIL FIRST
    public function store(Request $request)
    {
        Log::info("Incoming message request", $request->all());

        $validated = $request->validate([
            'name' => 'required',
            'phone' => 'nullable',
            'email' => 'required|email',
            'subject' => 'nullable',
            'message' => 'required',
        ]);

        try {

            // ❌ STEP 1: SEND EMAIL FIRST
            Mail::to($validated['email'])->send(
                new ContactMessageMail($validated)
            );

            Log::info("Email sent successfully", [
                'email' => $validated['email']
            ]);

            // ✅ STEP 2: ONLY SAVE IF EMAIL SUCCESSFUL
            $message = Message::create(array_merge($validated, [
                'status' => 'unread'
            ]));

            Log::info("Message saved successfully", [
                'message_id' => $message->id,
                'email' => $message->email
            ]);

            return response()->json([
                "status" => true,
                "message" => "Email sent and message saved",
                "data" => $message
            ]);

        } catch (\Exception $e) {

            Log::error("Email failed - message NOT saved", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                "status" => false,
                "message" => "Email sending failed. Message not saved."
            ], 500);
        }
    }

    // GET SINGLE MESSAGE
    public function show(Message $message)
    {
        return response()->json([
            "status" => true,
            "data" => $message
        ]);
    }

    // UPDATE STATUS
    public function update(Request $request, Message $message)
    {
        $message->update([
            "status" => $request->status ?? $message->status
        ]);

        return response()->json([
            "status" => true,
            "message" => "Message updated",
            "data" => $message
        ]);
    }

    // DELETE MESSAGE
    public function destroy(Message $message)
    {
        $message->delete();

        return response()->json([
            "status" => true,
            "message" => "Message deleted"
        ]);
    }
}