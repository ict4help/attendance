<?php

namespace App\Services;

use App\Models\Leave;
use App\Models\Holiday;
use App\Models\Company;
use Carbon\Carbon;

class PayrollService
{
    public function generate($user, $year, $month)
    {
        // 1. holidays
        $holidays = Holiday::where('year', $year)
            ->where('month', $month)
            ->pluck('freeday')
            ->map(fn($d) => Carbon::parse($d)->toDateString())
            ->toArray();

        // dd($holidays);

        // workdays config
        $workDaysInMonth = Holiday::where('year', $year)
            ->where('month', $month)
            ->value('workday') ?? 0;

        // 2. leaves
        $leaves = Leave::with('type')
            ->where('userid', $user->id)
            ->where(function ($q) use ($year, $month) {
                $q->whereYear('leavedatefrom', $year)
                  ->whereMonth('leavedatefrom', $month);
            })
            ->get();

        // 3. counters
        $workedDays = 0;
        $paidLeaveDays = 0;
        $unpaidLeaveDays = 0;

        // 4. iterate days
        $daysInMonth = Carbon::create($year, $month, 1)->daysInMonth;

        for ($day = 1; $day <= $daysInMonth; $day++) {

            $date = Carbon::create($year, $month, $day)->toDateString();

            // 🔴 1. HOLIDAY
            if (in_array($date, $holidays)) {
                continue;
            }

            // 🔵 2. LEAVE
            $leave = $leaves->first(function ($leave) use ($date) {
                return Carbon::parse($date)->between(
                    $leave->leavedatefrom,
                    $leave->leavedateto
                );
            });

            if ($leave) {
                if ($leave->type && strtoupper($leave->type->ispaid) === 'YES') {
                    $paidLeaveDays++;
                } else {
                    $unpaidLeaveDays++;
                }
                continue;
            }

            // 🟢 3. WORKED
            $workedDays++;
        }

        // 5. salary
        $dailyRate = $user->salary / max($workDaysInMonth, 1);

        $paidDays = $workedDays + $paidLeaveDays;

        $gross = $paidDays * $dailyRate;

        $net = $this->calculateNet($gross);

        return [
            'user_id' => $user->id,
            'year' => $year,
            'month' => $month,

            'worked_days' => $workedDays,
            'paidleavedays' => $paidLeaveDays,
            'unpaidleavedays' => $unpaidLeaveDays,

            'work_days_config' => $workDaysInMonth,

            'daily_rate' => $dailyRate,
            'gross' => $gross,
            'net' => $net,
        ];
    }

    private function calculateNet($gross)
    {
        $company = Company::first();
        $companyCAS = $company->cas;
        $companyCASS = $company->cass;
        $companyTAX = $company->tax;

        $cas = $gross * $companyCAS;
        $cass = $gross * $companyCASS;
        $taxable = $gross - $cas - $cass;
        $impozit = $taxable * $companyTAX;

        return $gross - ($cas + $cass + $impozit);
    }
}