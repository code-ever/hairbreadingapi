<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactUs;
use Illuminate\Http\Request;

class ContactUsController extends Controller
{
    /**
     * Get contact info (public)
     */
    public function index()
    {
        $contact = ContactUs::first();

        return response()->json($contact);
    }

    /**
     * Store contact info (create or update single record)
     */
    public function store(Request $request)
    {
        $request->validate([
            'address' => 'required|string',
            'phone' => 'required|string',
            'opening_hour' => 'nullable|string',
            'booking' => 'nullable|string',
            'tiktok_link' => 'nullable|string',
            'facebook_link' => 'nullable|string',
            'instagram_link' => 'nullable|string',
            'map_link' => 'nullable|string',
        ]);

        $contact = ContactUs::updateOrCreate(
            ['id' => 1],
            $request->all()
        );

        return response()->json([
            'message' => 'Contact information saved successfully',
            'data' => $contact
        ]);
    }

    /**
     * Update contact info
     */
    public function update(Request $request, ContactUs $contactUs)
    {
        $contactUs->update($request->all());

        return response()->json([
            'message' => 'Updated successfully',
            'data' => $contactUs
        ]);
    }

    /**
     * Delete contact info (optional)
     */
    public function destroy(ContactUs $contactUs)
    {
        $contactUs->delete();

        return response()->json([
            'message' => 'Deleted successfully'
        ]);
    }
}