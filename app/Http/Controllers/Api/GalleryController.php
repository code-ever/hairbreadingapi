<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Style;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    /* ================= GET ALL ================= */
public function index()
{
    $galleries = Gallery::with('style')
        ->where('status', 'publish')
        ->get()
        ->unique('style_id')
        ->values();

    return response()->json([
        'status' => true,
        'data' => $galleries->map(function ($g) {

            $style = $g->style;

            return [
                'id' => $g->id,
                'style_id' => $g->style_id,

                'title' => $style?->title ?? '',
                'description' => $style?->description ?? '',
                'amount' => (float) ($style?->amount ?? 0),
                'discount' => (float) ($style?->discount ?? 0),
                'timetofinish' => $style?->timetofinish ?? '',
                'bestfor' => $style?->bestfor ?? '',
                'images' => $g->images ?? [],
                'likes' => $g->likes ?? 0,
                'views' => $g->views ?? 0,

                // 🔥 FIXED HERE
                'liked_devices' => is_array($g->liked_devices)
                    ? $g->liked_devices
                    : json_decode($g->liked_devices ?? '[]', true),
            ];
        }),
    ]);
}

    /* ================= STORE ================= */
    public function store(Request $request)
    {
        $request->validate([
            'style_id' => 'required|exists:styles,id',
            'images' => 'required',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            'status' => 'nullable|in:publish,unpublish',
        ]);

        $style = Style::findOrFail($request->style_id);

        $images = [];

        if ($request->hasFile('images')) {
            $files = $request->file('images');
            
            // 🔥 IMPORTANT: normalize single OR multiple upload
            if (!is_array($files)) {
                $files = [$files];
            }

            foreach ($files as $image) {
                $path = $image->store('galleries', 'public');
                $images[] = asset('storage/' . $path);
            }
        }

        $gallery = Gallery::create([
            'style_id' => $style->id,
            'title' => $style->title,
            'description' => $style->description,
            'amount' => $style->amount,
            'discount' => $style->discount,
            'timetofinish' => $style->timetofinish,
            'bestfor' => $style->bestfor,

            'images' => $images,
            'likes' => 0,
            'views' => 0,
            'status' => $request->status ?? 'publish',
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Gallery created successfully',
            'data' => $gallery
        ]);
    }

    /* ================= UPDATE ================= */
    public function update(Request $request, Gallery $gallery)
    {
        $request->validate([
            'style_id' => 'required|exists:styles,id',
            'images' => 'nullable',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            'status' => 'nullable|in:publish,unpublish',
        ]);

        $style = Style::findOrFail($request->style_id);

        $images = $gallery->images ?? [];

        if ($request->hasFile('images')) {

            $files = $request->file('images');

            if (!is_array($files)) {
                $files = [$files];
            }

            foreach ($files as $image) {
                $path = $image->store('galleries', 'public');
                $images[] = asset('storage/' . $path);
            }
        }

        $gallery->update([
            'style_id' => $style->id,

            'title' => $style->title,
            'description' => $style->description,
            'amount' => $style->amount,
            'discount' => $style->discount,
            'timetofinish' => $style->timetofinish,
            'bestfor' => $style->bestfor,

            'images' => $images,
            'status' => $request->status ?? $gallery->status,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Gallery updated successfully',
            'data' => $gallery->fresh()
        ]);
    }

    /* ================= DELETE ================= */
    public function destroy(Gallery $gallery)
    {
        if (!empty($gallery->images)) {
            foreach ($gallery->images as $img) {
                $path = str_replace(asset('storage') . '/', '', $img);
                Storage::disk('public')->delete($path);
            }
        }

        $gallery->delete();

        return response()->json([
            'status' => true,
            'message' => 'Gallery deleted successfully'
        ]);
    }

    /* ================= VIEW ================= */
    public function view(Gallery $gallery)
    {
        $gallery->increment('views');

        return response()->json([
            'status' => true,
            'views' => $gallery->views
        ]);
    }

    /* ================= LIKE ================= */
    public function toggleLike(Request $request, Gallery $gallery)
{
    $request->validate([
        'device_id' => 'required|string'
    ]);

    $devices = $gallery->liked_devices ?? [];

    if (in_array($request->device_id, $devices)) {
        // unlike
        $devices = array_values(array_diff($devices, [$request->device_id]));
    } else {
        // like
        $devices[] = $request->device_id;
    }

    $count = count($devices);

    $gallery->update([
        'liked_devices' => $devices,
        'likes' => $count
    ]);

    return response()->json([
        'status' => true,
        'likes' => $count,
        'liked' => in_array($request->device_id, $devices)
    ]);
}
}