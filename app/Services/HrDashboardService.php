<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Expense;
use App\Models\User;
use App\Models\ContractAnnex;

class HrDashboardService
{
    public function monthlySummary($month = null, $year = null)
    {
        $date = $this->resolveDate($month, $year);

        $expenses = Expense::whereMonth('expense_date', $date->month)
            ->whereYear('expense_date', $date->year);

        return [
            'total_expenses' => (clone $expenses)->sum('amount'),
            'total_salary' => ContractAnnex::sum('base_salary'),
            'total_cost' => ContractAnnex::sum('base_salary') + (clone $expenses)->sum('amount'),
            'employee_count' => User::where('status', 'Enabled')->count(),
        ];
    }

    public function costByDepartment($month = null, $year = null)
    {
        $date = $this->resolveDate($month, $year);

        return DB::table('expenses')
            ->join('users', 'users.usercode', '=', 'expenses.emp_code')
            ->leftJoin('departments', 'departments.id', '=', 'users.depid')

            ->whereMonth('expenses.expense_date', $date->month)
            ->whereYear('expenses.expense_date', $date->year)

            ->select(
                'departments.id',
                'departments.name as department',

                DB::raw('SUM(expenses.amount) as total_cost')
            )

            ->groupBy(
                'departments.id',
                'departments.name'
            )

            ->orderByDesc('total_cost')

            ->get();
    }

    public function costPerUser($month = null, $year = null)
    {
        $date = $this->resolveDate($month, $year);

        return DB::table('expenses')
            ->join('users', 'users.usercode', '=', 'expenses.emp_code')

            ->whereMonth('expenses.expense_date', $date->month)
            ->whereYear('expenses.expense_date', $date->year)

            ->whereNotIn('users.usercode', ['0001', '0002']) // 🔥 exclude Admin/System

            ->select(
                'users.id',
                'users.name',
                DB::raw('SUM(expenses.amount) as total_cost')
            )

            ->groupBy('users.id', 'users.name')

            ->orderByDesc('total_cost')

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
            ->orderByDesc('total')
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