<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\WhyChooseUs;
use Illuminate\Http\Request;

class WhychooseusController extends Controller
{
    /**
     * Display all records
     */
    public function index()
    {
        $data = WhyChooseUs::latest()->get();

        return response()->json([
            'status' => true,
            'data' => $data
        ]);
    }

    /**
     * Store new record
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string',
            'purpose' => 'nullable|array',
            'purpose.*' => 'string',
        ]);

        $why = WhyChooseUs::create([
            'title' => $request->title,
            'purpose' => $request->purpose,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Created successfully',
            'data' => $why
        ], 201);
    }

    /**
     * Show single record
     */
    public function show(WhyChooseUs $whychooseus)
    {
        return response()->json([
            'status' => true,
            'data' => $whychooseus
        ]);
    }

    /**
     * Update record
     */
    public function update(Request $request, WhyChooseUs $whychooseus)
    {
        $request->validate([
            'title' => 'nullable|string',
            'purpose' => 'nullable|array',
            'purpose.*' => 'string',
        ]);

        $whychooseus->update([
            'title' => $request->title,
            'purpose' => $request->purpose,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Updated successfully',
            'data' => $whychooseus
        ]);
    }

    /**
     * Delete record
     */
    public function destroy(WhyChooseUs $whychooseus)
    {
        $whychooseus->delete();

        return response()->json([
            'status' => true,
            'message' => 'Deleted successfully'
        ]);
    }
}