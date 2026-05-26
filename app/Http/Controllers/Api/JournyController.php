<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Journy;
use Illuminate\Http\Request;

class JournyController extends Controller
{
    /**
     * PUBLIC: Get all journeys
     */
    public function index()
    {
        return response()->json(
            Journy::latest()->get()
        );
    }

    /**
     * PUBLIC: Get single journey
     */
    public function show(Journy $journy)
    {
        return response()->json($journy);
    }

    /**
     * PROTECTED: Create journey
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'subtitle' => 'required|string',
            'year' => 'required|integer',
            'description' => 'required|string',
        ]);

        $journy = Journy::create($request->all());

        return response()->json([
            'message' => 'Journey created successfully',
            'data' => $journy
        ]);
    }

    /**
     * PROTECTED: Update journey
     */
    public function update(Request $request, Journy $journy)
    {
        $request->validate([
            'title' => 'sometimes|string',
            'subtitle' => 'sometimes|string',
            'year' => 'sometimes|integer',
            'description' => 'sometimes|string',
        ]);

        $journy->update($request->all());

        return response()->json([
            'message' => 'Journey updated successfully',
            'data' => $journy
        ]);
    }

    /**
     * PROTECTED: Delete journey
     */
    public function destroy(Journy $journy)
    {
        $journy->delete();

        return response()->json([
            'message' => 'Journey deleted successfully'
        ]);
    }
}