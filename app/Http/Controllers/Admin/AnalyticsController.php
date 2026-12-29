<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visitor;
use App\Models\VisitorPageVisit;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $query = Visitor::withCount('pageVisits');

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('ip_address', 'like', "%{$search}%")
                    ->orWhere('country', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('region', 'like', "%{$search}%")
                    ->orWhere('browser', 'like', "%{$search}%")
                    ->orWhere('last_page', 'like', "%{$search}%");
            });
        }

        if ($country = trim((string) $request->query('country', ''))) {
            $query->where('country', $country);
        }

        if ($date = trim((string) $request->query('date', ''))) {
            $query->whereDate('last_visited_at', $date);
        }

        $visitors = $query->orderByDesc('last_visited_at')->paginate(20)->withQueryString();

        $today = Carbon::today();
        $summary = [
            'unique_visitors' => Visitor::count(),
            'today_visitors' => Visitor::whereDate('last_visited_at', $today)->count(),
            'total_page_views' => VisitorPageVisit::count(),
            'countries_count' => Visitor::whereNotNull('country')
                ->whereNotIn('country', ['Unknown', 'Local Network'])
                ->distinct('country')
                ->count('country'),
        ];

        $countries = Visitor::whereNotNull('country')
            ->select('country')
            ->distinct()
            ->orderBy('country')
            ->pluck('country');

        $topPages = VisitorPageVisit::select('page_path', DB::raw('COUNT(*) as total_views'), DB::raw('COUNT(DISTINCT visitor_id) as unique_ips'))
            ->groupBy('page_path')
            ->orderByDesc('total_views')
            ->limit(10)
            ->get();

        $topCountries = Visitor::select('country', DB::raw('COUNT(*) as total_visitors'))
            ->whereNotNull('country')
            ->groupBy('country')
            ->orderByDesc('total_visitors')
            ->limit(10)
            ->get();

        return view('admin.analytics.index', compact(
            'visitors',
            'summary',
            'countries',
            'topPages',
            'topCountries'
        ));
    }

    public function show(Visitor $visitor)
    {
        $pageVisits = $visitor->pageVisits()->paginate(30);

        $visitedPagesSummary = VisitorPageVisit::where('visitor_id', $visitor->id)
            ->select('page_path', 'page_title', DB::raw('COUNT(*) as view_count'), DB::raw('MAX(visited_at) as last_viewed_at'))
            ->groupBy('page_path', 'page_title')
            ->orderByDesc('view_count')
            ->get();

        return view('admin.analytics.show', compact('visitor', 'pageVisits', 'visitedPagesSummary'));
    }

    public function destroy(Visitor $visitor)
    {
        $visitor->delete();

        return redirect()
            ->route('admin.analytics.index')
            ->with('success', 'Visitor analytics record and page history deleted.');
    }
}
