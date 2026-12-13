<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\PaymentStatus;
use App\Enums\SubmissionType;
use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageSubmission;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $totalUsers = User::query()->count();
        $activePages = Page::query()->activePublic()->count();
        $totalPages = Page::query()->count();
        $paidRevenue = (int) Transaction::query()->where('payment_status', PaymentStatus::PAID)->sum('amount');
        $paidCount = Transaction::query()->where('payment_status', PaymentStatus::PAID)->count();

        $recentReports = PageSubmission::query()
            ->with('page:id,slug,title,is_suspended')
            ->where('submission_type', SubmissionType::PAGE_REPORT)
            ->latest()
            ->limit(10)
            ->get();

        $recentPages = Page::query()
            ->with('user:id,name,email')
            ->latest()
            ->limit(8)
            ->get();

        return view('admin.dashboard', [
            'totalUsers' => $totalUsers,
            'activePages' => $activePages,
            'totalPages' => $totalPages,
            'paidRevenue' => $paidRevenue,
            'paidCount' => $paidCount,
            'recentReports' => $recentReports,
            'recentPages' => $recentPages,
        ]);
    }
}
