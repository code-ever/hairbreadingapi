<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Hero;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum')->except(['index', 'show']);
    }

    /* ================= INDEX ================= */
    public function index()
    {
        return response()->json([
            'status' => true,
            'data' => Hero::latest()->get()
        ]);
    }

    /* ================= STORE ================= */
    public function store(Request $request)
    {
        $request->validate([
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',

            'caption1' => 'nullable|string',
            'caption2' => 'nullable|string',
            'imagetitle1' => 'nullable|string',
            'imagetitle2' => 'nullable|string',
            'discount' => 'nullable|string',
            'discounttitle' => 'nullable|string',
            'review' => 'nullable|string',
            'openingtime' => 'nullable|string',
            'years' => 'nullable|string',
        ]);

        $imagePaths = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('heroes', 'public');

                // ✅ store ONLY path (IMPORTANT FIX)
                $imagePaths[] = $path;
            }
        }

        $hero = Hero::create([
            'images' => $imagePaths,
            'caption1' => $request->caption1,
            'caption2' => $request->caption2,
            'imagetitle1' => $request->imagetitle1,
            'imagetitle2' => $request->imagetitle2,
            'discount' => $request->discount,
            'discounttitle' => $request->discounttitle,
            'review' => $request->review,
            'openingtime' => $request->openingtime,
            'years' => $request->years,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Hero created successfully',
            'data' => $hero
        ], 201);
    }

    /* ================= SHOW ================= */
    public function show(Hero $hero)
    {
        return response()->json([
            'status' => true,
            'data' => $hero
        ]);
    }

    /* ================= UPDATE ================= */
    public function update(Request $request, Hero $hero)
    {
        $request->validate([
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',

            'caption1' => 'nullable|string',
            'caption2' => 'nullable|string',
            'imagetitle1' => 'nullable|string',
            'imagetitle2' => 'nullable|string',
            'discount' => 'nullable|string',
            'discounttitle' => 'nullable|string',
            'review' => 'nullable|string',
            'openingtime' => 'nullable|string',
            'years' => 'nullable|string',
        ]);

        $imagePaths = $hero->images ?? [];

        /* ================= DELETE OLD IMAGES ================= */
        if ($request->hasFile('images')) {

            if (!empty($hero->images)) {
                foreach ($hero->images as $oldImage) {

                    if (Storage::disk('public')->exists($oldImage)) {
                        Storage::disk('public')->delete($oldImage);
                    }
                }
            }

            $imagePaths = [];

            foreach ($request->file('images') as $image) {
                $path = $image->store('heroes', 'public');
                $imagePaths[] = $path;
            }
        }

        /* ================= UPDATE ================= */
        $hero->update([
            'images' => $imagePaths,
            'caption1' => $request->caption1,
            'caption2' => $request->caption2,
            'imagetitle1' => $request->imagetitle1,
            'imagetitle2' => $request->imagetitle2,
            'discount' => $request->discount,
            'discounttitle' => $request->discounttitle,
            'review' => $request->review,
            'openingtime' => $request->openingtime,
            'years' => $request->years,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Hero updated successfully',
            'data' => $hero
        ]);
    }

    /* ================= DELETE ================= */
    public function destroy(Hero $hero)
    {
        if (!empty($hero->images)) {
            foreach ($hero->images as $image) {
                if (Storage::disk('public')->exists($image)) {
                    Storage::disk('public')->delete($image);
                }
            }
        }

        $hero->delete();

        return response()->json([
            'status' => true,
            'message' => 'Hero deleted successfully'
        ]);
    }
}