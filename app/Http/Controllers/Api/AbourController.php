<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Abour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AbourController extends Controller
{
    // GET ALL
    public function index()
    {
        return response()->json([
            'data' => Abour::latest()->get()
        ]);
    }

    // STORE
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'mission' => 'nullable|string',
            'mission_description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('abours', 'public');
        }

        $abour = Abour::create($validated);

        return response()->json([
            'message' => 'Created successfully',
            'data' => $abour
        ], 201);
    }

    // SHOW SINGLE
    public function show(Abour $abour)
    {
        return response()->json([
            'data' => $abour
        ]);
    }

    // UPDATE
    public function update(Request $request, Abour $abour)
    {
        $validated = $request->validate([
            'title' => 'sometimes|string',
            'description' => 'nullable|string',
            'mission' => 'nullable|string',
            'mission_description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {

            // delete old image safely
            if ($abour->image && Storage::disk('public')->exists($abour->image)) {
                Storage::disk('public')->delete($abour->image);
            }

            $validated['image'] = $request->file('image')->store('abours', 'public');
        }

        $abour->update($validated);

        return response()->json([
            'message' => 'Updated successfully',
            'data' => $abour
        ]);
    }

    // DELETE
    public function destroy(Abour $abour)
    {
        if ($abour->image && Storage::disk('public')->exists($abour->image)) {
            Storage::disk('public')->delete($abour->image);
        }

        $abour->delete();

        return response()->json([
            'message' => 'Deleted successfully'
        ]);
    }
}