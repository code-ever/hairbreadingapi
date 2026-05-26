<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OurValue;
use Illuminate\Http\Request;

class OurvalueController extends Controller
{
    // PUBLIC: Get all values
    public function index()
    {
        return response()->json(OurValue::latest()->get());
    }

    // PUBLIC: Get single value
    public function show(OurValue $ourvalue)
    {
        return response()->json($ourvalue);
    }

    // 🔐 STORE (AUTH ONLY)
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $value = OurValue::create([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return response()->json([
            'message' => 'Created successfully',
            'data' => $value
        ]);
    }

    // 🔐 UPDATE (AUTH ONLY)
    public function update(Request $request, OurValue $ourvalue)
    {
        $request->validate([
            'title' => 'sometimes|string',
            'description' => 'nullable|string',
        ]);

        $ourvalue->update($request->only([
            'title',
            'description'
        ]));

        return response()->json([
            'message' => 'Updated successfully',
            'data' => $ourvalue
        ]);
    }

    // 🔐 DELETE (AUTH ONLY)
    public function destroy(OurValue $ourvalue)
    {
        $ourvalue->delete();

        return response()->json([
            'message' => 'Deleted successfully'
        ]);
    }
}