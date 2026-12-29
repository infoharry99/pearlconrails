<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use App\Models\Blog;
use App\Models\Enquiry;
use App\Models\Visitor;
use App\Models\VisitorPageVisit;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $stats = [
            'unique_visitors' => Visitor::count(),
            'today_visitors' => Visitor::whereDate('last_visited_at', $today)->count(),
            'total_page_views' => VisitorPageVisit::count(),
            'total_enquiries' => Enquiry::count(),
            'new_enquiries' => Enquiry::where('status', 'new')->count(),
            'total_blogs' => Blog::count(),
            'active_blogs' => Blog::where('is_active', true)->count(),
            'admin_users' => AdminUser::count(),
        ];

        $recentVisitors = Visitor::withCount('pageVisits')
            ->orderByDesc('last_visited_at')
            ->limit(8)
            ->get();

        $recentEnquiries = Enquiry::orderByDesc('created_at')
            ->limit(6)
            ->get();

        $recentBlogs = Blog::orderByDesc('created_at')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentVisitors', 'recentEnquiries', 'recentBlogs'));
    }
}
