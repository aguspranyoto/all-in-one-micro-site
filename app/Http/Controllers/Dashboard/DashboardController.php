<?php

declare(strict_types=1);

namespace App\Http\Controllers\Dashboard;

use App\Enums\SubmissionType;
use App\Http\Controllers\Controller;
use App\Models\PageAnalytic;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $pages = $user->pages()
            ->withSum('analytics as total_views', 'views_count')
            ->withSum('analytics as total_wa_clicks', 'wa_clicks_count')
            ->withCount([
                'submissions as total_submissions' => fn ($q) => $q->where('submission_type', '!=', SubmissionType::PAGE_REPORT->value),
            ])
            ->latest('updated_at')
            ->get();

        $pageIds = $pages->pluck('id')->all();

        $dailyStats = empty($pageIds)
            ? collect()
            : PageAnalytic::query()
                ->selectRaw('date, SUM(views_count) as views, SUM(wa_clicks_count) as wa_clicks')
                ->whereIn('page_id', $pageIds)
                ->where('date', '>=', now()->subDays(13)->toDateString())
                ->groupBy('date')
                ->orderBy('date')
                ->get();

        return view('dashboard.index', [
            'user' => $user,
            'pages' => $pages,
            'totalViews' => (int) $pages->sum('total_views'),
            'totalWaClicks' => (int) $pages->sum('total_wa_clicks'),
            'totalSubmissions' => (int) $pages->sum('total_submissions'),
            'dailyStats' => $dailyStats,
        ]);
    }
}
