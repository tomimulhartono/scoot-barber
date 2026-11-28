<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $now = now();

        $thisMonth = fn () => Transaction::query()
            ->whereYear('created_at', $now->year)
            ->whereMonth('created_at', $now->month);

        $incomePerDay = $thisMonth()
            ->where('type', Transaction::TYPE_INCOME)
            ->selectRaw('DAY(created_at) AS date, SUM(total) AS total')
            ->groupBy(DB::raw('DAY(created_at)'))
            ->orderBy('date')
            ->get();

        $packages = Transaction::query()
            ->where('type', Transaction::TYPE_INCOME)
            ->select('package_id', DB::raw('SUM(quantity) AS qty'))
            ->with('package')
            ->groupBy('package_id')
            ->orderByDesc('qty')
            ->get();

        $income = (int) Transaction::where('type', Transaction::TYPE_INCOME)->whereDate('created_at', $now->toDateString())->sum('total');
        $expense = (int) Transaction::where('type', Transaction::TYPE_EXPENSE)->whereDate('created_at', $now->toDateString())->sum('total');
        $incomePerMonth = (int) $thisMonth()->where('type', Transaction::TYPE_INCOME)->sum('total');
        $expensePerMonth = (int) $thisMonth()->where('type', Transaction::TYPE_EXPENSE)->sum('total');

        $cashPerMonth = $incomePerMonth - $expensePerMonth;

        return view('app.pages.dashboard', [
            'income' => $income,
            'expense' => $expense,
            'cash_per_month' => $cashPerMonth,
            'color' => match (true) {
                $cashPerMonth < 0 => 'text-danger',
                $cashPerMonth > 0 => 'text-success',
                default => 'text-gray-800',
            },
            'date_per_month' => $incomePerDay->map(fn ($row) => (object) ['date' => $row->date]),
            'income_per_day' => $incomePerDay->map(fn ($row) => (object) ['total' => $row->total]),
            'packages' => $packages,
            'package_best_selling' => $packages,
        ]);
    }
}
