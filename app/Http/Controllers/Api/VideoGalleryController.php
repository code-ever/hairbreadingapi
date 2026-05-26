<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\VideoGallery;
use App\Models\VideoGalleryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class VideoGalleryController extends Controller
{
    /* ================= INDEX ================= */
    public function index()
    {
        return response()->json(
            VideoGallery::with(['style', 'videos'])->latest()->get()
        );
    }

    /* ================= STORE ================= */
    public function store(Request $request)
    {
        try {

            $validated = $request->validate([
                'style_id' => 'required|exists:styles,id',
                'videos' => 'required',
                'videos.*' => 'file|mimes:mp4,mov,avi,webm|max:512000',
                'status' => 'nullable|in:publish,unpublish',
            ]);

            $gallery = VideoGallery::create([
                'style_id' => $validated['style_id'],
                'user_id' => auth()->id(),
                'status' => $validated['status'] ?? 'publish',
                'likes' => 0,
                'views' => 0,
            ]);

            $files = $request->file('videos');

            if (!is_array($files)) {
                $files = [$files];
            }

            foreach ($files as $index => $file) {
                $path = $file->store('videos', 'public');

                VideoGalleryItem::create([
                    'video_gallery_id' => $gallery->id,
                    'video' => $path,
                    'position' => $index,
                ]);
            }

            return response()->json([
                'message' => 'Video gallery created successfully',
                'data' => $gallery->load('videos', 'style')
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Upload failed',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /* ================= UPDATE ================= */
    public function update(Request $request, $id)
    {
        try {

            $gallery = VideoGallery::findOrFail($id);

            $validated = $request->validate([
                'style_id' => 'required|exists:styles,id',
                'status' => 'nullable|in:publish,unpublish',
                'videos.*' => 'file|mimes:mp4,mov,avi,webm|max:512000',
            ]);

            $gallery->update([
                'style_id' => $validated['style_id'],
                'status' => $validated['status'] ?? $gallery->status,
            ]);

            if ($request->hasFile('videos')) {

                $files = $request->file('videos');

                if (!is_array($files)) {
                    $files = [$files];
                }

                foreach ($files as $index => $file) {
                    $path = $file->store('videos', 'public');

                    VideoGalleryItem::create([
                        'video_gallery_id' => $gallery->id,
                        'video' => $path,
                        'position' => $index,
                    ]);
                }
            }

            return response()->json([
                'message' => 'Updated successfully',
                'data' => $gallery->fresh()->load('videos', 'style')
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Update failed',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /* ================= VIEW ================= */
    public function view(Request $request, $id)
{
    $request->validate([
        'device_id' => 'required|string',
    ]);

    $gallery = VideoGallery::findOrFail($id);

    $deviceId = $request->device_id;

    $viewedDevices = $gallery->viewed_devices ?? [];

    // only count once per device
    if (!in_array($deviceId, $viewedDevices)) {

        $viewedDevices[] = $deviceId;

        $gallery->increment('views');

        $gallery->viewed_devices = $viewedDevices;

        $gallery->save();
    }

    return response()->json([
        'success' => true,
        'views' => $gallery->views,
        'viewed_devices' => $gallery->viewed_devices,
    ]);
}
    /* ================= LIKE ================= */
    public function like(Request $request, $id)
{
    $request->validate([
        'device_id' => 'required|string',
    ]);

    $gallery = VideoGallery::findOrFail($id);

    $deviceId = $request->device_id;

    // 🔥 FORCE ARRAY (fixes your error)
    $likedDevices = $gallery->liked_devices;

    if (is_string($likedDevices)) {
        $likedDevices = json_decode($likedDevices, true) ?? [];
    }

    if (!is_array($likedDevices)) {
        $likedDevices = [];
    }

    // prevent duplicate like
    if (!in_array($deviceId, $likedDevices)) {

        $likedDevices[] = $deviceId;

        $gallery->increment('likes');

        $gallery->liked_devices = $likedDevices;

        $gallery->save();
    }

    return response()->json([
        'success' => true,
        'likes' => $gallery->likes,
        'liked_devices' => $likedDevices,
    ]);
}

    /* ================= DELETE ================= */
    public function destroy(VideoGallery $videoGallery)
    {
        foreach ($videoGallery->videos as $video) {
            Storage::disk('public')->delete($video->video);
        }

        $videoGallery->delete();

        return response()->json([
            'message' => 'Deleted successfully'
        ]);
    }
}