<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PopulerStyle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PopulerStyleController extends Controller
{
    public function index()
    {
        $styles = PopulerStyle::latest()->get();

        return response()->json([
            'status' => true,
            'data' => $styles
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'like' => 'nullable|integer',
            'title' => 'nullable|string',
            'description' => 'nullable|string',
            'discount' => 'nullable|string',
            'amount' => 'nullable|string',
            'hourstofinish' => 'nullable|string',
            'goodfor' => 'nullable|string',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('populer_styles', 'public');
            $imagePath = Storage::url($path);
        }

        $style = PopulerStyle::create([
            'image' => $imagePath,
            'like' => $request->like ?? 0,
            'title' => $request->title,
            'description' => $request->description,
            'discount' => $request->discount,
            'amount' => $request->amount,
            'hourstofinish' => $request->hourstofinish,
            'goodfor' => $request->goodfor,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Created successfully',
            'data' => $style
        ], 201);
    }

    public function show(PopulerStyle $populerStyle)
    {
        return response()->json([
            'status' => true,
            'data' => $populerStyle
        ]);
    }

    public function update(Request $request, PopulerStyle $populerStyle)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'like' => 'nullable|integer',
            'title' => 'nullable|string',
            'description' => 'nullable|string',
            'discount' => 'nullable|string',
            'amount' => 'nullable|string',
            'hourstofinish' => 'nullable|string',
            'goodfor' => 'nullable|string',
        ]);

        $imagePath = $populerStyle->image;

        if ($request->hasFile('image')) {

            if ($populerStyle->image) {
                $oldPath = str_replace('/storage/', '', $populerStyle->image);
                Storage::disk('public')->delete($oldPath);
            }

            $path = $request->file('image')->store('populer_styles', 'public');
            $imagePath = Storage::url($path);
        }

        $populerStyle->update([
            'image' => $imagePath,
            'like' => $request->like,
            'title' => $request->title,
            'description' => $request->description,
            'discount' => $request->discount,
            'amount' => $request->amount,
            'hourstofinish' => $request->hourstofinish,
            'goodfor' => $request->goodfor,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Updated successfully',
            'data' => $populerStyle
        ]);
    }

    public function destroy(PopulerStyle $populerStyle)
    {
        if ($populerStyle->image) {
            $path = str_replace('/storage/', '', $populerStyle->image);
            Storage::disk('public')->delete($path);
        }

        $populerStyle->delete();

        return response()->json([
            'status' => true,
            'message' => 'Deleted successfully'
        ]);
    }

    public function like(PopulerStyle $populerStyle)
{
    $populerStyle->increment('like');

    return response()->json([
        'status' => true,
        'message' => 'Liked successfully',
        'likes' => $populerStyle->like
    ]);
}
}