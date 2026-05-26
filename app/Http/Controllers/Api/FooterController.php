<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Footer;
use Illuminate\Http\Request;

class FooterController extends Controller
{
    /**
     * Display footer data (latest or all)
     */
    public function index()
    {
        $footer = Footer::latest()->first();

        return response()->json([
            'status' => true,
            'data' => $footer
        ]);
    }

    /**
     * Store footer data
     */
    public function store(Request $request)
    {
        $request->validate([
            'address' => 'nullable|string',
            'phone' => 'nullable|string',
            'secondphone' => 'nullable|string',
            'email' => 'nullable|email',
            'openingtime' => 'nullable|string',

            'tiktoklink' => 'nullable|string',
            'facebooklink' => 'nullable|string',
            'instagramlink' => 'nullable|string',
            'telegramlink' => 'nullable|string',

            'tiktokname' => 'nullable|string',
            'instagramname' => 'nullable|string',
            'facebookname' => 'nullable|string',
        ]);

        $footer = Footer::create($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Footer created successfully',
            'data' => $footer
        ], 201);
    }

    /**
     * Show single footer
     */
    public function show(Footer $footer)
    {
        return response()->json([
            'status' => true,
            'data' => $footer
        ]);
    }

    /**
     * Update footer
     */
    public function update(Request $request, Footer $footer)
    {
        $request->validate([
            'address' => 'nullable|string',
            'phone' => 'nullable|string',
            'secondphone' => 'nullable|string',
            'email' => 'nullable|email',
            'openingtime' => 'nullable|string',

            'tiktoklink' => 'nullable|string',
            'facebooklink' => 'nullable|string',
            'instagramlink' => 'nullable|string',
            'telegramlink' => 'nullable|string',

            'tiktokname' => 'nullable|string',
            'instagramname' => 'nullable|string',
            'facebookname' => 'nullable|string',
        ]);

        $footer->update($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Footer updated successfully',
            'data' => $footer
        ]);
    }

    /**
     * Delete footer
     */
    public function destroy(Footer $footer)
    {
        $footer->delete();

        return response()->json([
            'status' => true,
            'message' => 'Footer deleted successfully'
        ]);
    }
}