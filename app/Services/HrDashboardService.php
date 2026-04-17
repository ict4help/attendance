<?php

namespace App\Services;

use App\Models\User;
use App\Models\Expense;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class HrDashboardService
{
    public function monthlySummary($month = null, $year = null)
    {
        $date = $this->resolveDate($month, $year);

        $expenses = Expense::whereMonth('expense_date', $date->month)
            ->whereYear('expense_date', $date->year);

        return [
            'total_expenses' => (clone $expenses)->sum('amount'),
            'total_salary' => User::sum('salary'),
            'total_cost' => User::sum('salary') + (clone $expenses)->sum('amount'),
            'employee_count' => User::count(),
        ];
    }

    public function costByDepartment($month = null, $year = null)
    {
        $date = $this->resolveDate($month, $year);

        return DB::table('users')
            ->leftJoin('departments', 'departments.id', '=', 'users.depid')
            ->leftJoin('expenses', function ($join) use ($date) {
                $join->on('users.id', '=', 'expenses.emp_id')
                    ->whereMonth('expenses.expense_date', $date->month)
                    ->whereYear('expenses.expense_date', $date->year);
            })
            ->select(
                'departments.name as department',
                DB::raw('SUM(users.salary + COALESCE(expenses.amount,0)) as total_cost')
            )
            ->groupBy('departments.name')
            ->orderByDesc('total_cost')
            ->get();
    }

    // 🔹 Cost per angajat
    public function costPerUser($month = null, $year = null)
    {
        $date = $this->resolveDate($month, $year);

        return User::query()
            ->leftJoin('expenses', function ($join) use ($date) {
                $join->on('users.id', '=', 'expenses.emp_id')
                    ->whereMonth('expenses.expense_date', $date->month)
                    ->whereYear('expenses.expense_date', $date->year);
            })
            ->select(
                'users.id',
                'users.name',
                DB::raw('users.salary + COALESCE(SUM(expenses.amount),0) as total_cost')
            )
            ->groupBy('users.id', 'users.name', 'users.salary')
            ->orderByDesc('total_cost')
            ->take(10)
            ->get();
    }

    // 🔹 Cost pe tipuri (bonus, overtime etc.)
    public function costByType($month = null, $year = null)
    {
        $date = $this->resolveDate($month, $year);

        return Expense::query()
            ->join('expense_types', 'expense_types.id', '=', 'expenses.type_id')
            ->whereMonth('expense_date', $date->month)
            ->whereYear('expense_date', $date->year)
            ->select(
                'expense_types.name',
                DB::raw('SUM(expenses.amount) as total')
            )
            ->groupBy('expense_types.name')
            ->take(10)
            ->get();
    }

    // 🔹 Trend lunar (ultimele X luni)
    public function monthlyTrend($months = 12)
    {
        return Expense::selectRaw('
                DATE_FORMAT(expense_date, "%Y-%m") as month,
                SUM(amount) as total
            ')
            ->where('expense_date', '>=', now()->subMonths($months)->startOfMonth())
            ->groupBy('month')
            ->orderBy('month')
            ->get();
    }

    // 🔹 Helper
    private function resolveDate($month, $year)
    {
        return Carbon::create(
            $year ?? now()->year,
            $month ?? now()->month,
            1
        );
    }
}