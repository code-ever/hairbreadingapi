<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HowWeWork;
use Illuminate\Http\Request;

class HowweworkController extends Controller
{
    /**
     * Display all steps (ordered by number)
     */
    public function index()
    {
        $steps = HowWeWork::orderBy('number', 'asc')->get();

        return response()->json([
            'status' => true,
            'data' => $steps
        ]);
    }

    /**
     * Store new step
     */
    public function store(Request $request)
    {
        $request->validate([
            'number' => 'nullable|numeric',
            'title' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $step = HowWeWork::create([
            'number' => $request->number,
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Created successfully',
            'data' => $step
        ], 201);
    }

    /**
     * Show single step
     */
    public function show(HowWeWork $howwework)
    {
        return response()->json([
            'status' => true,
            'data' => $howwework
        ]);
    }

    /**
     * Update step
     */
    public function update(Request $request, HowWeWork $howwework)
    {
        $request->validate([
            'number' => 'nullable|numeric',
            'title' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $howwework->update([
            'number' => $request->number,
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Updated successfully',
            'data' => $howwework
        ]);
    }

    /**
     * Delete step
     */
    public function destroy(HowWeWork $howwework)
    {
        $howwework->delete();

        return response()->json([
            'status' => true,
            'message' => 'Deleted successfully'
        ]);
    }
}