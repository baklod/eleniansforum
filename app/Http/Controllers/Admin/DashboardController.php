<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BannedDevice;
use App\Models\Category;
use App\Models\Report;
use App\Models\Reply;
use App\Models\Thread;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $oneWeekAgo = Carbon::now()->subWeek();
        $today = Carbon::today();

        $threadsThisWeek = Thread::where('created_at', '>=', $oneWeekAgo)->count();
        $repliesThisWeek = Reply::where('created_at', '>=', $oneWeekAgo)->count();
        
        // Count distinct device UUIDs today vs all time
        $dbDevicesQuery = function($query) {
            $query->from('threads')->select('device_uuid')
                  ->union(DB::table('replies')->select('device_uuid'));
        };

        // For SQLite, standard union in count might be tricky so we query building sub queries
        $devicesToday = DB::table(function ($query) use ($today) {
            $query->from('threads')
                ->where('created_at', '>=', $today)
                ->select('device_uuid')
                ->union(DB::table('replies')->where('created_at', '>=', $today)->select('device_uuid'));
        }, 'device_union')->distinct()->count('device_uuid');
            
        $totalDevices = DB::table(function ($query) {
            $query->from('threads')
                ->select('device_uuid')
                ->union(DB::table('replies')->select('device_uuid'));
        }, 'device_union')->distinct()->count('device_uuid');

        $stats = [
            'total_threads' => Thread::count(),
            'threads_this_week' => $threadsThisWeek,
            'total_replies' => Reply::count(),
            'replies_this_week' => $repliesThisWeek,
            'active_devices' => $totalDevices,
            'devices_today' => $devicesToday,
            'pending_reports' => Report::open()->count(),
        ];

        $recentThreads = Thread::with('category')
            ->latest()
            ->take(5)
            ->get();

        $recentReports = Report::with(['reportable', 'resolver'])
            ->open()
            ->latest()
            ->take(5)
            ->get();
            
        $categoriesActivity = Category::withCount('threads')
            ->orderByDesc('threads_count')
            ->get();

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats,
            'recentThreads' => $recentThreads,
            'recentReports' => $recentReports,
            'categoriesActivity' => $categoriesActivity,
        ]);
    }
}
