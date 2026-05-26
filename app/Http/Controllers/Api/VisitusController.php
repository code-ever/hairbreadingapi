<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Visitus;
use Illuminate\Http\Request;

class VisitusController extends Controller
{
    /**
     * Display all records
     */
    public function index()
    {
        $data = Visitus::latest()->get();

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
            'open_days' => 'nullable|string',
            'address' => 'nullable|string',
            'number' => 'nullable|string',
            'time' => 'nullable|string',
            'maplink' => 'nullable|string',
        ]);

        $visit = Visitus::create([
            'open_days' => $request->open_days,
            'address' => $request->address,
            'number' => $request->number,
            'time' => $request->time,
            'maplink' => $request->maplink,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Created successfully',
            'data' => $visit
        ], 201);
    }

    /**
     * Show single record
     */
    public function show(Visitus $visitus)
    {
        return response()->json([
            'status' => true,
            'data' => $visitus
        ]);
    }

    /**
     * Update record
     */
    public function update(Request $request, Visitus $visitus)
    {
        $request->validate([
            'open_days' => 'nullable|string',
            'address' => 'nullable|string',
            'number' => 'nullable|string',
            'time' => 'nullable|string',
            'maplink' => 'nullable|string',
        ]);

        $visitus->update([
            'open_days' => $request->open_days,
            'address' => $request->address,
            'number' => $request->number,
            'time' => $request->time,
            'maplink' => $request->maplink,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Updated successfully',
            'data' => $visitus
        ]);
    }

    /**
     * Delete record
     */
    public function destroy(Visitus $visitus)
    {
        $visitus->delete();

        return response()->json([
            'status' => true,
            'message' => 'Deleted successfully'
        ]);
    }
}