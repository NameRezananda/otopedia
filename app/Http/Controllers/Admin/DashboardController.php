<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Brand;
use App\Models\Feature;
use App\Models\News;
use App\Models\Vehicle;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'brands'   => Brand::count(),
            'vehicles' => Vehicle::count(),
            'features' => Feature::count(),
            'news'     => News::where('is_published', true)->count(),
        ];

        $recentActivities = ActivityLog::latest()->take(15)->get();

        return view('admin.dashboard', compact('stats','recentActivities'));
    }
}
