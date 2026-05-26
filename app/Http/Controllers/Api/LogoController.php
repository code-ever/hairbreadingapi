<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Logo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LogoController extends Controller
{
    // GET ALL
    public function index()
    {
        return response()->json([
            'status' => true,
            'data' => Logo::all()
        ]);
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'alt' => 'required|string',
            'logo' => 'required|image|mimes:jpg,jpeg,png,svg|max:2048',
        ]);

        if (!$request->hasFile('logo')) {
            return response()->json([
                'status' => false,
                'message' => 'Logo file is required'
            ], 422);
        }

        $path = $request->file('logo')->store('logos', 'public');

        $logo = Logo::create([
            'alt' => $request->alt,
            'logo' => $path,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Logo created successfully',
            'data' => $logo
        ]);
    }

    // SHOW
    public function show(Logo $logo)
    {
        return response()->json([
            'status' => true,
            'data' => $logo
        ]);
    }

    // UPDATE
    public function update(Request $request, Logo $logo)
    {
        $request->validate([
            'alt' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
        ]);

        // update file
        if ($request->hasFile('logo')) {
            if ($logo->logo) {
                Storage::disk('public')->delete($logo->logo);
            }

            $path = $request->file('logo')->store('logos', 'public');
            $logo->logo = $path;
        }

        // update text
        if ($request->filled('alt')) {
            $logo->alt = $request->alt;
        }

        $logo->save();

        return response()->json([
            'status' => true,
            'message' => 'Logo updated successfully',
            'data' => $logo
        ]);
    }

    // DELETE
    public function destroy(Logo $logo)
    {
        if ($logo->logo) {
            Storage::disk('public')->delete($logo->logo);
        }

        $logo->delete();

        return response()->json([
            'status' => true,
            'message' => 'Logo deleted successfully'
        ]);
    }
}