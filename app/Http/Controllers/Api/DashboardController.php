<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Carbon\Carbon;

use App\Models\Gallery;
use App\Models\VideoGallery;
use App\Models\Apointment;
use App\Models\HappyCustomer;

class DashboardController extends Controller
{
    public function index()
    {
        $weekStart = Carbon::now()->startOfWeek();
        $weekEnd = Carbon::now()->endOfWeek();

        /* ================= TOTAL COUNTS ================= */
        $totalGalleries = Gallery::count();
        $totalVideos = VideoGallery::count();
        $totalApointments = Apointment::count();
        $totalHappyCustomers = HappyCustomer::count();

        /* ================= WEEKLY PERFORMANCE ================= */
        $weeklyGalleries = Gallery::whereBetween('created_at', [$weekStart, $weekEnd])->count();
        $weeklyVideos = VideoGallery::whereBetween('created_at', [$weekStart, $weekEnd])->count();
        $weeklyApointments = Apointment::whereBetween('created_at', [$weekStart, $weekEnd])->count();
        $weeklyHappyCustomers = HappyCustomer::whereBetween('created_at', [$weekStart, $weekEnd])->count();

        /* ================= ENGAGEMENT ================= */
        $galleryViews = Gallery::sum('views');
        $videoViews = VideoGallery::sum('views');

        $galleryLikes = Gallery::sum('likes');
        $videoLikes = VideoGallery::sum('likes');

        $totalViews = $galleryViews + $videoViews;
        $totalLikes = $galleryLikes + $videoLikes;

        $weeklyViews =
            Gallery::whereBetween('created_at', [$weekStart, $weekEnd])->sum('views') +
            VideoGallery::whereBetween('created_at', [$weekStart, $weekEnd])->sum('views');

        $weeklyLikes =
            Gallery::whereBetween('created_at', [$weekStart, $weekEnd])->sum('likes') +
            VideoGallery::whereBetween('created_at', [$weekStart, $weekEnd])->sum('likes');

        /* ================= RECENT ACTIVITIES ================= */

        $recentGalleries = Gallery::latest()
            ->take(5)
            ->get([
                'id',
                'likes',
                'views',
                'created_at',
            ]);

        $recentVideos = VideoGallery::with('style')
            ->latest()
            ->take(5)
            ->get([
                'id',
                'style_id',
                'likes',
                'views',
                'created_at',
            ]);

        $recentApointments = Apointment::latest()
            ->take(5)
            ->get();

        /* ================= WEEKLY CHART DATA ================= */

        $weeklyChart = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);

            $galleryCount = Gallery::whereDate('created_at', $date)->count();
            $ApointmentCount = Apointment::whereDate('created_at', $date)->count();

            $views =
                Gallery::whereDate('created_at', $date)->sum('views') +
                VideoGallery::whereDate('created_at', $date)->sum('views');

            $likes =
                Gallery::whereDate('created_at', $date)->sum('likes') +
                VideoGallery::whereDate('created_at', $date)->sum('likes');

            $weeklyChart[] = [
                "day" => $date->format('D'),
                "galleries" => $galleryCount,
                "Apointments" => $ApointmentCount,
                "views" => $views,
                "likes" => $likes,
            ];
        }

        return response()->json([
            "status" => true,

            /* ================= TOTALS ================= */
            "totals" => [
                "galleries" => $totalGalleries,
                "videos" => $totalVideos,
                "Apointments" => $totalApointments,
                "happy_customers" => $totalHappyCustomers,
            ],

            /* ================= WEEKLY ================= */
            "weekly" => [
                "galleries" => $weeklyGalleries,
                "videos" => $weeklyVideos,
                "Apointments" => $weeklyApointments,
                "happy_customers" => $weeklyHappyCustomers,
            ],

            /* ================= ENGAGEMENT ================= */
            "engagement" => [
                "total_views" => $totalViews,
                "total_likes" => $totalLikes,
                "weekly_views" => $weeklyViews,
                "weekly_likes" => $weeklyLikes,
            ],

            /* ================= CHART ================= */
            "weekly_chart" => $weeklyChart,

            /* ================= RECENT ACTIVITIES ================= */
            "recent_activities" => [
                "galleries" => $recentGalleries,
                "videos" => $recentVideos,
                "Apointments" => $recentApointments,
            ],
        ]);
    }
}