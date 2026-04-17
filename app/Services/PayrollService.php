<?php

namespace App\Services;

use App\Models\Leave;
use App\Models\Holiday;
use App\Models\Company;
use App\Models\Earning;
use App\Models\Benefit;
use App\Models\Deduction;
use Carbon\Carbon;

class PayrollService
{
    public function generate($user, $year, $month)
    {
        $company = Company::first();

        // =========================
        // HOLIDAYS
        // =========================
        $holidays = $this->getHolidays($year, $month);

        $workDaysInMonth = Holiday::where('year', $year)
            ->where('month', $month)
            ->value('workday') ?? 0;

        // =========================
        // LEAVES
        // =========================
        $leaves = $this->getLeaves($user->id, $year, $month);

        // =========================
        // ITEMS
        // =========================
        $earnings = $this->getEarnings($user->id, $year, $month);
        $benefits = $this->getBenefits($user->id, $year, $month);
        $deductions = $this->getDeductions($user->id, $year, $month);
        // dd($benefits);

        // =========================
        // DAILY WORK CALC
        // =========================
        $workedDays = 0;
        $paidLeaveDays = 0;
        $unpaidLeaveDays = 0;

        $daysInMonth = Carbon::create($year, $month, 1)->daysInMonth;

        for ($day = 1; $day <= $daysInMonth; $day++) {

            $date = Carbon::create($year, $month, $day)->toDateString();

            // HOLIDAY
            if (in_array($date, $holidays)) {
                continue;
            }

            // LEAVE
            $leave = $this->findLeave($leaves, $date);

            if ($leave) {
                if ($leave->type && strtoupper($leave->type->ispaid) === 'YES') {
                    $paidLeaveDays++;
                } else {
                    $unpaidLeaveDays++;
                }
                continue;
            }

            $workedDays++;
        }

        // =========================
        // SALARY BASE
        // =========================
        $dailyRate = $this->calculateDailyRate($user->salary, $workDaysInMonth);

        $baseGross = $workedDays * $dailyRate;

        // =========================
        // ADDITIONS
        // =========================
        $earningsCalc = $this->calculateItems($earnings, $user->salary);
        $benefitsCalc = $this->calculateItems($benefits, $user->salary);

        $taxableAdditions =
            $earningsCalc['taxable'] +
            $benefitsCalc['taxable'];

        $nonTaxableAdditions =
            $earningsCalc['non_taxable'] +
            $benefitsCalc['non_taxable'];

        // 🍽️ MEAL TICKETS (special benefit rule)
        $mealTickets = $workedDays * ($company->meal_ticket ?? 0);

        // =========================
        // DEDUCTIONS
        // =========================
        $deductionsCalc = $this->calculateItems($deductions, $user->salary);
        $totalDeductions = $deductionsCalc['total'];

        // =========================
        // GROSS / NET
        // =========================
        $gross = $baseGross + $taxableAdditions;

        $net = $this->calculateNet($gross, $company);

        $net = $net - $totalDeductions + $nonTaxableAdditions;

        // =========================
        // RESULT
        // =========================
        return [
            'user_id' => $user->id,
            'year' => $year,
            'month' => $month,

            // 📅 Attendance
            'worked_days' => $workedDays,
            'paid_leave_days' => $paidLeaveDays,
            'unpaid_leave_days' => $unpaidLeaveDays,

            // 💰 Salary base
            'daily_rate' => $dailyRate,
            'base_gross' => $baseGross,
            'gross' => $gross,
            'net' => $net,

            // 🍽️ Benefits (meal tickets)
            'meal_tickets_gross' => $mealTickets,
            'meal_tickets_taxable' => $mealTickets * $company->tax,
            'meal_tickets_net' => $mealTickets - ($mealTickets * $company->tax),

            'taxable_additions' => $taxableAdditions,
            'non_taxable_additions' => $nonTaxableAdditions,
            'deductions' => $totalDeductions,
        ];
    }

    // =========================
    // HOLIDAYS
    // =========================
    private function getHolidays($year, $month)
    {
        return Holiday::where('year', $year)
            ->where('month', $month)
            ->pluck('freeday')
            ->map(fn($d) => Carbon::parse($d)->toDateString())
            ->toArray();
    }

    // =========================
    // LEAVES
    // =========================
    private function getLeaves($userId, $year, $month)
    {
        return Leave::with('type')
            ->where('userid', $userId)
            ->whereYear('leavedatefrom', $year)
            ->whereMonth('leavedatefrom', $month)
            ->get();
    }

    private function findLeave($leaves, $date)
    {
        return $leaves->first(function ($leave) use ($date) {
            return Carbon::parse($date)->between(
                $leave->leavedatefrom,
                $leave->leavedateto
            );
        });
    }

    // =========================
    // EARNINGS
    // =========================
    private function getEarnings($userId, $year, $month)
    {
        return Earning::with('type')
            ->where('emp_id', $userId)
            ->whereYear('earning_date', $year)
            ->whereMonth('earning_date', $month)
            ->get();
    }

    // =========================
    // BENEFITS
    // =========================
    private function getBenefits($userId, $year, $month)
    {
        return Benefit::with('type')
            ->where('emp_id', $userId)
            ->whereYear('benefit_date', $year)
            ->whereMonth('benefit_date', $month)
            ->get();
    }

    // =========================
    // DEDUCTIONS
    // =========================
    private function getDeductions($userId, $year, $month)
    {
        return Deduction::with('type')
            ->where('emp_id', $userId)
            ->whereYear('deduction_date', $year)
            ->whereMonth('deduction_date', $month)
            ->get();
    }

    // =========================
    // ITEM CALCULATION
    // =========================
    private function calculateItems($items, $baseSalary)
    {
        $taxable = 0;
        $nonTaxable = 0;
        $total = 0;

        foreach ($items as $item) {

            $amount = $this->resolveAmount($item, $baseSalary);

            if ($item->type && strtoupper($item->type->is_taxable) === 'YES') {
                $taxable += $amount;
            } else {
                $nonTaxable += $amount;
            }

            $total += $amount;
        }

        return [
            'taxable' => $taxable,
            'non_taxable' => $nonTaxable,
            'total' => $total,
        ];
    }

    // =========================
    // FIXED / PERCENTAGE
    // =========================
    private function resolveAmount($item, $baseSalary)
    {
        $amount = $item->amount;

        if ($item->type && $item->type->calc_type === 'Percentage') {
            $amount = $baseSalary * ($amount / 100);
        }

        return $amount;
    }

    // =========================
    // DAILY RATE
    // =========================
    private function calculateDailyRate($salary, $workDays)
    {
        return $salary / max($workDays, 1);
    }

    // =========================
    // TAX CALC
    // =========================
    private function calculateNet($gross, $company)
    {
        $cas = $gross * $company->cas;
        $cass = $gross * $company->cass;

        $taxable = $gross - $cas - $cass;

        $tax = $taxable * $company->tax;

        return $gross - ($cas + $cass + $tax);
    }
}