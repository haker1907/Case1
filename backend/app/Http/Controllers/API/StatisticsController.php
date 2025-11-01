<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class StatisticsController extends Controller
{
    /**
     * Get monthly statistics
     */
    public function monthly(Request $request)
    {
        $user = $request->user();
        
        $year = $request->input('year', date('Y'));
        $month = $request->input('month', date('m'));

        $transactions = Transaction::where('user_id', $user->id)
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->with('category')
            ->orderBy('date')
            ->get();

        $income = $transactions->where('type', 'income')->sum('amount');
        $expense = $transactions->where('type', 'expense')->sum('amount');
        $balance = $income - $expense;

        // Статистика по категориям
        $byCategory = $transactions->groupBy('category_id')->map(function ($group) {
            $category = $group->first()->category;
            return [
                'category_id' => $category->id,
                'category_name' => $category->name,
                'type' => $category->type,
                'total' => $group->sum('amount'),
                'count' => $group->count(),
            ];
        })->values();

        // Статистика по дням
        $byDay = $transactions->groupBy(function ($transaction) {
            return $transaction->date->format('d/m/Y');
        })->map(function ($group, $date) {
            return [
                'date' => $date,
                'income' => $group->where('type', 'income')->sum('amount'),
                'expense' => $group->where('type', 'expense')->sum('amount'),
                'count' => $group->count(),
            ];
        })->values();

        return response()->json([
            'month' => $month,
            'year' => $year,
            'summary' => [
                'income' => number_format($income, 2, '.', ' '),
                'expense' => number_format($expense, 2, '.', ' '),
                'balance' => number_format($balance, 2, '.', ' '),
            ],
            'by_category' => $byCategory,
            'by_day' => $byDay,
        ]);
    }

    /**
     * Get summary statistics
     */
    public function summary(Request $request)
    {
        $user = $request->user();
        
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $query = Transaction::where('user_id', $user->id);

        if ($startDate) {
            $query->where('date', '>=', $startDate);
        }
        if ($endDate) {
            $query->where('date', '<=', $endDate);
        }

        $transactions = $query->get();

        $income = $transactions->where('type', 'income')->sum('amount');
        $expense = $transactions->where('type', 'expense')->sum('amount');
        $balance = $income - $expense;

        // Статистика по категориям
        $byCategory = $transactions->groupBy('category_id')->map(function ($group) {
            $category = $group->first()->category;
            return [
                'category_id' => $category->id,
                'category_name' => $category->name,
                'type' => $category->type,
                'total' => $group->sum('amount'),
                'count' => $group->count(),
            ];
        })->sortByDesc('total')->values();

        // Статистика по месяцам
        $byMonth = $transactions->groupBy(function ($transaction) {
            return $transaction->date->format('Y-m');
        })->map(function ($group, $month) {
            return [
                'month' => $month,
                'income' => $group->where('type', 'income')->sum('amount'),
                'expense' => $group->where('type', 'expense')->sum('amount'),
                'balance' => $group->where('type', 'income')->sum('amount') - $group->where('type', 'expense')->sum('amount'),
                'count' => $group->count(),
            ];
        })->sortKeys()->values();

        return response()->json([
            'summary' => [
                'income' => number_format($income, 2, '.', ' '),
                'expense' => number_format($expense, 2, '.', ' '),
                'balance' => number_format($balance, 2, '.', ' '),
                'transaction_count' => $transactions->count(),
            ],
            'by_category' => $byCategory,
            'by_month' => $byMonth,
        ]);
    }
}
