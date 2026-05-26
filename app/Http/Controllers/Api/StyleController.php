<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Style;
use Illuminate\Http\Request;

class StyleController extends Controller
{
    /**
     * GET /api/styles
     */
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Style::all()
        ]);
    }

    /**
     * POST /api/styles
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'slug' => 'required|string|unique:styles,slug',
            'title' => 'required|string',
            'amount' => 'required|numeric',
            'discount' => 'nullable|numeric',
            'timetofinish' => 'nullable|string',
            'bestfor' => 'nullable|string',
            'hair_included' => 'boolean',
            'description' => 'nullable|string',
        ]);

        $style = Style::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Style created successfully',
            'data' => $style
        ]);
    }

    /**
     * GET /api/styles/{style}
     */
    public function show(Style $style)
    {
        return response()->json([
            'success' => true,
            'data' => $style
        ]);
    }

    /**
     * PUT /api/styles/{style}
     */
    public function update(Request $request, Style $style)
    {
        $validated = $request->validate([
            'slug' => 'sometimes|string|unique:styles,slug,' . $style->id,
            'title' => 'sometimes|string',
            'amount' => 'sometimes|numeric',
            'discount' => 'nullable|numeric',
            'timetofinish' => 'nullable|string',
            'bestfor' => 'nullable|string',
            'hair_included' => 'boolean',
            'description' => 'nullable|string',
        ]);

        $style->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Style updated successfully',
            'data' => $style
        ]);
    }

    /**
     * DELETE /api/styles/{style}
     */
    public function destroy(Style $style)
    {
        $style->delete();

        return response()->json([
            'success' => true,
            'message' => 'Style deleted successfully'
        ]);
    }
}