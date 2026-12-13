<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminTransactionController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');

        $transactions = Transaction::query()
            ->with(['user:id,name,email', 'page:id,slug,title'])
            ->when(PaymentStatus::tryFrom($status) !== null, fn ($q) => $q->where('payment_status', $status))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('admin.transactions', [
            'transactions' => $transactions,
            'statuses' => PaymentStatus::cases(),
            'selectedStatus' => $status,
        ]);
    }
}
