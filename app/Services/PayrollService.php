<?php

namespace App\Services;

use App\Models\Contract;
use App\Models\ContractAnnex;
use App\Models\Leave;
use App\Models\Holiday;
use App\Models\PayrollSetting;
use App\Models\Overtime;
use App\Models\Vacation;
use App\Models\Benefit;
use App\Models\Deduction;
use App\Models\DeductionPersonCare;
use Carbon\Carbon;

class PayrollService
{
    public function generate($user, $year, $month)
    {
        $payrollsetting = PayrollSetting::whereYear('setting_date', $year)->whereMonth('setting_date', $month)->where('status', 'Active')->first();
        // dd($payrollsetting);

        // =========================
        // CONTRACT
        // =========================
        $today = Carbon::create($year, $month, 1)->endOfMonth();
        $contract = $this->getActiveContract($user->id, $today);
        $contractannex = $this->getActiveContractAnnex($contract?->id, $today);
        // 🚨 NO ACTIVE CONTRACT → return safe empty payroll
        if (!$contract) {
            return [
                'emp_code' => 0,
                'year' => 0,
                'month' => 0,

                //Contract
                'contract_id' => 0,
                'contract_nr' => 0,
                'contract_annex_id' => 0,
                'meal_tickets_gross' => 0,
                'meal_tickets_taxable' => 0,
                'meal_tickets_net' => 0,
                'gift_tickets' => 0,

                // 📅 Attendance
                'worked_days' => 0,
                'base_salary' => 0,
                'worked_hours' => 0,
                'paid_leave_days' => 0,
                'unpaid_leave_days' => 0,            

                //Overtime
                'overtime_hours' => 0,
                'overtime_taxable' => 0,
                'overtime_nontaxable' => 0,
                'overtime_pay' => 0,

                // 💰 Salary base for the worked hours 100% pay and Overtime
                'sal_worked_hours' => 0,
                'sal_worked_hours_awarded' => 0,

                //Bonus Fidelity
                'bonus_fidelity' => 0,

                //Bonus Transport
                'bonus_transport' => 0,

                // 💰 Salary Base Gross with Overtime
                'sal_gross' => 0,

                //Vacation
                'vacation_days' => 0,
                'vacation_hours' => 0,
                'vacation_Hourly_rate' => 0,
                'vacation_pay' => 0,

                //Benefit
                'benefits' => 0,
                'benefit_total' => 0,                

                // 💰 Salary gross with Benefit, Vacation...
                'total_gross' => 0,            

                //Taxes
                'cas' => 0,
                'cass' => 0,
                'tax' => 0,

                //DEDUCTION
                'deductions' => 0,
                'deduction_underx_year' => 0,
                'deduction_person_care' => 0,
                'deduction_child_study' => 0,
                'deduction_total' => 0,

                //ADVANCE SALARY
                'advance_salary' => 0,

                // 💰 Salary net
                'net_income' => 0,
                'taxable_income' => 0,
                'net_salary' => 0,
                'remain_salary' => 0,
            ];
        }

        // =========================
        // BASE SALARY
        // =========================
        // $baseSalary = $contract->base_salary;
        $baseSalary = $contractannex?->base_salary ?? 0;
        // dd($baseSalary);

        // =========================
        // WORK DAYS IN MONTH
        // =========================
        // $hoursPerDay = $contract->hours_per_day;
        $hoursPerDay = $contractannex->hours_per_day;
        $daysInMonth = Carbon::create($year, $month, 1)->daysInMonth;
        $workDaysInMonth = $this->countWorkdays($year, $month);
        $hourlyRate = $baseSalary / $workDaysInMonth / $hoursPerDay;        
        // dd($workDaysInMonth);

        // =========================
        // LEAVES
        // =========================
        $leaves = $this->getLeaves($user->id, $year, $month);
        $sumDaysLeaves = $this->sumLeaves($user->id, $year, $month);
        // dd($sumDaysLeaves);

        // =========================
        // HOLIDAYS
        // =========================
        $holidays = $this->getHolidays($year, $month);
        $countDaysHolidays = $this->countHolidays($year, $month); 
        // dd($countDaysHolidays);

        // =========================
        // VACATION
        // =========================
        $vacations = $this->getVacations($user->id, $year, $month);
        $vacationDays = $this->sumVacations($user->id, $year, $month);
        $vacationHoursMonth = $vacationDays  * $hoursPerDay; // Get Vacation hours taken based on Contract hours
        $last3AverageSalaries = $this->getLast3AverageSalaries($user->id);
        $vacationBaseSalary = $last3AverageSalaries['average'];
        $vacationHourlyRate = $vacationBaseSalary / $workDaysInMonth / $hoursPerDay;
        $vacationPay = $vacationHoursMonth * $vacationHourlyRate;
        // dd($vacationPay);

        // =========================
        // DAILY RATE & WORK HOURS IN MONTH
        // =========================
        $dailyRate = $this->calculateDailyRate($baseSalary, $workDaysInMonth);
        $workHoursMonth = $workDaysInMonth * $hoursPerDay; // Get total work hours in the month

        // =========================
        // WORKED HOURS IN MONTH
        // =========================
        $workedHoursMonth = $workHoursMonth - $vacationHoursMonth;

        // =========================
        // OVERTIME
        // =========================
        $overtimes = $this->getOvertimes($user->id, $year, $month);
        $overtimesCalc = $this->calculateOvertimes($overtimes, $dailyRate, $hourlyRate);
        $overtimeHours = $overtimesCalc['hours'] ?? 0;
        $overtimeTaxable = $overtimesCalc['taxable'] ?? 0;
        $overtimeNontaxable = $overtimesCalc['non_taxable'] ?? 0;
        $overtimePay = $overtimesCalc['total'] ?? 0;
        // dd($overtimesCalc);

        // =========================
        // SALARY WORKED HOURS WITH 100% PAY
        // =========================
        $salWorkedHours = $baseSalary / $workHoursMonth * $workedHoursMonth;
        // dd($salWorkedHours);

        // =========================
        // SALARY WORKED HOURS - BASED ON THE WORKED HOURS (NO VACATION...) WITH 100% PAY AND OVERTIME
        // =========================        
        $salWorkedHoursAwarded = $salWorkedHours + $overtimePay;
        // dd($salWorkedHoursAwarded);

        // =========================
        // WORKED DAYS AND HOURS IN MONTH
        // =========================
        $workedDays = $workDaysInMonth - $sumDaysLeaves;
        $workedHours = $workHoursMonth - $vacationHoursMonth;
        // dd($workedDays);

        // =========================
        // PAID - UNPAID LEAVE CALC
        // =========================
        // $workingDays = 0;
        $paidLeaveDays = 0;
        $unpaidLeaveDays = 0;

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

            // $workingDays++;
        }
        // dd($unpaidLeaveDays);

        // =========================
        // Fidelity
        // =========================
        // $amountFidelity = $contract->fidelity;
        $amountFidelity = $contractannex->fidelity;
        // $bonusFidelity = $contract->base_salary * $contract->fidelity / 100;
        $bonusFidelity = $contractannex->base_salary * $contractannex->fidelity / 100;
        // dd($bonusFidelity);

        // =========================
        // Transport
        // =========================
        // $bonusTransport = $contract->transport;
        $bonusTransport = $contractannex->transport;
        // dd($bonusTransport);      

        // =========================
        // BENEFITS
        // =========================
        $benefits = $this->getBenefits($year, $month);       

        // SOCIAL (CAS) BENEFITS
        $socialBenefitsCAS = $this->getBenefitsCAS($benefits);
        $socialBenefitsCASValue = 0;
        if ($socialBenefitsCAS) {
            $socialBenefitsCASValue = $socialBenefitsCAS->sum(function ($d) use ($baseSalary) {
                return $d->calc_type === 'Fixed'
                    ? $d->amount
                    : ($d->amount / 100) * $baseSalary;
            });
        }
        // dd($socialBenefitsCASValue);

        // SOCIAL (CASS) BENEFITS
        $socialBenefitsCASS = $this->getBenefitsCASS($benefits);
        $socialBenefitsCASSValue = 0;
        if ($socialBenefitsCASS) {
            $socialBenefitsCASSValue = $socialBenefitsCASS->sum(function ($d) use ($baseSalary) {
                return $d->calc_type === 'Fixed'
                    ? $d->amount
                    : ($d->amount / 100) * $baseSalary;
            });
        }
        // dd($socialBenefitsCASSValue);

        //We SUM all CAS and CASS values (used in salGross)
        $socialBenefitsTotal = $socialBenefitsCASValue + $socialBenefitsCASSValue;
        // dd($socialBenefitsTotal);

        // All benefits (generic net)
        $taxableBenefits = $this->getBenefitsTaxable($benefits);
        $benefitsCalc = $this->calculateBenefits($year, $month, $baseSalary);
        $benefitTotal = $benefitsCalc['total'] ?? 0;
        $taxableBenefitTotal = 0;
        if ($taxableBenefits) {
            $taxableBenefitTotal = $taxableBenefits->sum(function ($d) use ($baseSalary) {
                return $d->calc_type === 'Fixed'
                    ? $d->amount
                    : ($d->amount / 100) * $baseSalary;
            });
        }
        // dd($taxableBenefitTotal);

        // =========================
        // MEAL TICKETS (special benefit rule)
        // =========================
        $mealTickets = $workedDays * ($payrollsetting->meal_ticket ?? 0);
        // dd($mealTickets);

        // =========================
        // GIFT TICKETS (special benefit rule)
        // =========================        
        $giftTickets = $payrollsetting->gift_ticket ?? 0;

        // =========================
        // DEDCUTIONS
        // =========================
        $deductions = $this->getDeductions($year, $month);

        // IS UNDER X YEAR OLD
        //We check if the User is under a specific Age
        $isUnderXYearCheck = Carbon::parse($user->birthday)->diffInYears(Carbon::now()->endOfMonth()) < $payrollsetting->is_under_years;
        if ($isUnderXYearCheck == true) {
            $underXYearTotal = ($baseSalary * ($payrollsetting->under_years_tax ?? 0) / 100);
        }else{
            $underXYearTotal = 0;
        }        
        // dd($user->birthday);

        // SOCIAL (CAS) DEDUCTIONS
        $socialDeductionsCAS = $this->getDeductionsCAS($deductions);
        $socialDeductionsCASValue = 0;
        if ($socialDeductionsCAS) {
            $socialDeductionsCASValue = $socialDeductionsCAS->sum(function ($d) use ($baseSalary) {
                return $d->calc_type === 'Fixed'
                    ? $d->amount
                    : ($d->amount / 100) * $baseSalary;
            });
        }
        // dd($socialDeductionsCASValue);

        // SOCIAL (CASS) DEDUCTIONS
        $socialDeductionsCASS = $this->getDeductionsCASS($deductions);
        $socialDeductionsCASSValue = 0;
        if ($socialDeductionsCASS) {
            $socialDeductionsCASSValue = $socialDeductionsCASS->sum(function ($d) use ($baseSalary) {
                return $d->calc_type === 'Fixed'
                    ? $d->amount
                    : ($d->amount / 100) * $baseSalary;
            });
        }
        // dd($socialDeductionsCASSValue);

        // CHILD STUDY
        $childStudy = $this->getDeductionsChildStudy($deductions);
        $childStudyContract = $contractannex->child_study;
        $childStudyValue = 0;
        if ($childStudy) {
            $childStudyValue = $childStudy->calc_type === 'Fixed'
                ? $childStudy->amount
                : ($childStudy->amount / 100) * $baseSalary;
        }

        if ($childStudyContract > 0) {
            $childStudyTotal = $childStudyContract * $childStudyValue;
        }else{
            $childStudyTotal = 0;
        }
        // dd($childStudyTotal);

        // DEDUCTION SPECIAL
        $deductionSpecial = $this->getDeductionsSpecialTaxable($deductions);
        $deductionSpecialPCARE = 0;
        $deductionSpecialCSTUDY = 0;

        //We check if we have Deduction Special  and use them in $taxableIncome
        if ($deductionSpecial) {
            if ($deductionSpecial->contains('deduction_code', 'PCARE')) {

                $deductionSpecialPCARE = $personCareTotal;

            } elseif ($deductionSpecial->contains('deduction_code', 'CSTUDY')) {

                $deductionSpecialCSTUDY = $childStudyTotal;
            }
        }
        // dd($deductionSpecialCSTUDY);

        //We SUM all CAS and CASS values (used in salGross)
        $socialDeductionsTotal = $socialDeductionsCASValue + $socialDeductionsCASSValue;
        // dd($socialDeductionsTotal);

        // All deductions (generic taxable)
        $taxableDeductions = $this->getDeductionsTaxable($deductions);
        $deductionsCalc = $this->calculateDeductions($year, $month, $baseSalary);
        $deductionTotal = $deductionsCalc['total'] ?? 0;
        $taxableDeductionTotal = 0;
        if ($taxableDeductions) {
            $taxableDeductionTotal = $taxableDeductions->sum(function ($d) use ($baseSalary) {
                return $d->calc_type === 'Fixed'
                    ? $d->amount
                    : ($d->amount / 100) * $baseSalary;
            });
        }
        // dd($taxableDeductionTotal);

        // =========================
        // SALARY GROSS
        // =========================
        $salGross = $salWorkedHoursAwarded + $bonusFidelity + $bonusTransport + $vacationPay + $socialBenefitsTotal + $socialDeductionsTotal;
        // dd($salGross);

        // =========================
        // TOTAL GROSS
        // =========================
        $totalGross = $salGross + $mealTickets + $giftTickets;
        // dd($totalGross);

        // =========================
        // DEPENDENT - PERSON CARE
        // =========================        
        $personCarePercent = $this->getDeductionsPersonCare($totalGross, $user->pers_care);
        $personCareTotal = $totalGross * ($personCarePercent ?? 0) / 100;
        // dd($personCareTotal);

        // =========================
        // CAS and CASS
        // =========================
        $cas = $salGross * ($payrollsetting->cas ?? 0) / 100;
        $cass = $salGross * ($payrollsetting->cass ?? 0) / 100;
        // dd($cass);        

        // =========================
        // NET
        // =========================
        $netIncome = $totalGross - $cas - $cass;
        // dd($netIncome);
    
        $taxableIncome = $netIncome - $taxableBenefitTotal - $taxableDeductionTotal - $deductionSpecialPCARE - $deductionSpecialCSTUDY;
        // dd($taxableIncome);

        // =========================
        // TAX
        // =========================
        $taxSalary = $taxableIncome * ($payrollsetting->tax ?? 0) / 100;
        // dd($taxSalary);

        // =========================
        // SALARY
        // =========================
        $netSalary = $netIncome - $taxSalary;
        // dd($netSalary);

        // =========================
        // AVANS
        // =========================
        $advancesalary = 2900;

        // =========================
        // Remain Salary
        // =========================
        $remainSalary = $netSalary - $mealTickets - $advancesalary - $giftTickets;
        // dd($remainSalary);

        // =========================
        // RESULT
        // =========================
        return [
            'emp_code' => $user->usercode,
            'year' => $year,
            'month' => $month,

            //Contract
            'contract_id' => $contract->id,
            'contract_nr' => $contract->contract_number,
            'contract_annex_id' => $contractannex->id,
            'meal_tickets_gross' => $mealTickets,
            'meal_tickets_taxable' => $mealTickets * $payrollsetting->tax,
            'meal_tickets_net' => $mealTickets - ($mealTickets * $payrollsetting->tax),
            'gift_tickets' => $giftTickets,

            // 📅 Attendance
            'worked_days' => $workedDays,
            'base_salary' => $baseSalary,
            'worked_hours' => $workedHours,
            'paid_leave_days' => $paidLeaveDays,
            'unpaid_leave_days' => $unpaidLeaveDays,            

            //Overtime
            'overtime_hours' => $overtimeHours,
            'overtime_taxable' => $overtimeTaxable,
            'overtime_nontaxable' => $overtimeNontaxable,
            'overtime_pay' => $overtimePay,

            // 💰 Salary base for the worked hours 100% pay and Overtime
            'sal_worked_hours' => $salWorkedHours,
            'sal_worked_hours_awarded' => $salWorkedHoursAwarded,

            //Bonus Fidelity
            'bonus_fidelity' => $bonusFidelity,

            //Bonus Transport
            'bonus_transport' => $bonusTransport,

            // 💰 Salary Base Gross with Overtime
            'sal_gross' => $salGross,

            //Vacation
            'vacation_days' => $vacationDays,
            'vacation_hours' => $vacationHoursMonth,
            'vacation_Hourly_rate' => $vacationHourlyRate,
            'vacation_pay' => $vacationPay,

            //Benefit
            'benefits' => $benefits,
            'benefit_total' => $benefitTotal,            

            // 💰 Salary gross with Benefit, Vacation...
            'total_gross' => $totalGross,            

            //Taxes
            'cas' => $cas,
            'cass' => $cass,
            'tax' => $taxSalary,

            //DEDUCTION
            'deductions' => $deductions,
            'deduction_underx_year' => $underXYearTotal,
            'deduction_person_care' => $personCareTotal,
            'deduction_child_study' => $childStudyTotal,
            'deduction_total' => $deductionTotal,

            //ADVANCE SALARY
            'advance_salary' => $advancesalary,

            // 💰 Salary net
            'net_income' => $netIncome,
            'taxable_income' => $taxableIncome,
            'net_salary' => $netSalary,
            'remain_salary' => $remainSalary,
        ];
    }

    // =========================
    // CONTRACT
    // =========================
    private function getActiveContract($empCode, $date)
    {
        return Contract::where('emp_code', $empCode)
            ->where('start_date', '<=', $date)
            ->where(function ($q) use ($date) {
                $q->whereNull('end_date')
                  ->orWhere('end_date', '>=', $date);
            })
            ->where('status', 'ACTIVE')
            ->first();
    }

    // =========================
    // CONTRACT ANNEX
    // =========================
    private function getActiveContractAnnex($contractId, $date)
    {
        if (!$contractId) {
            return null;
        }

        return ContractAnnex::where('contract_id', $contractId)
            ->where('start_date', '<=', $date)
            ->where(function ($q) use ($date) {
                $q->whereNull('end_date')
                  ->orWhere('end_date', '>=', $date);
            })
            ->where('status', 'ACTIVE')
            ->orderByDesc('start_date')
            ->first();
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

    private function countHolidays($year, $month)
    {
        return Holiday::where('year', $year)
            ->where('month', $month)
            ->count();
    }

    private function countWorkdays($year, $month)
    {
        return Holiday::where('year', $year)
            ->where('month', $month)
            ->value('workday') ?? 0;
    }    

    // =========================
    // DAILY RATE
    // =========================
    private function calculateDailyRate($salary, $workingDays)
    {
        return $salary / max($workingDays, 1);
    }

    // =========================
    // LEAVES
    // =========================
    private function getLeaves($empCode, $year, $month)
    {
        // with('type') is used only if we need $leave->type->isworkingday
        //So, in our case we should use but we keep there in case in the future we need $leave->type->isworkingday just to be there
        return Leave::with('type')
            ->where('emp_code', $empCode)
            ->where('leavestatus', 'Approved')
            ->whereYear('leavedatefrom', $year)
            ->whereMonth('leavedatefrom', $month)
            ->get();
    }

    private function sumLeaves($empCode, $year, $month)
    {
        // with('type') is used only if we need $leave->type->isworkingday
        //So, in our case we should use but we keep there in case in the future we need $leave->type->isworkingday just to be there
        return Leave::with('type')
            ->where('emp_code', $empCode)
            ->where('leavestatus', 'Approved')
            ->whereHas('type', function ($q) {$q->where('isworkingday', 'NO');})
            ->whereYear('leavedatefrom', $year)
            ->whereMonth('leavedatefrom', $month)
            ->sum('leavedayscount');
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
    // OVERTIMES
    // =========================
    private function getOvertimes($empCode, $year, $month)
    {
        return Overtime::with('type')
            ->where('emp_code', $empCode)
            ->whereYear('overtime_date', $year)
            ->whereMonth('overtime_date', $month)
            ->get();
    }

    private function calculateOvertimes($overtimes, $dailyRate, $hourlyRate)
    {
        // $hourlyRate = $dailyRate / 8;

        $totalHours = 0;
        $taxable = 0;
        $nonTaxable = 0;
        $total = 0;

        foreach ($overtimes as $ot) {

            if (!$ot->type) continue;

            $hours = $ot->hours;
            $totalHours += $hours;

            if ($ot->type->calc_type === 'Percentage') {
                $multiplier = ($ot->type->amount ?? 100) / 100;
                $amount = $hours * $hourlyRate * $multiplier;
            } else {
                $amount = 0;
            }

            if (strtoupper($ot->type->is_taxable) === 'YES') {
                $taxable += $amount;
            } else {
                $nonTaxable += $amount;
            }

            $total += $amount;
        }

        return [
            'hours' => $totalHours,
            'taxable' => $taxable,
            'non_taxable' => $nonTaxable,
            'total' => $total,
        ];
    }

    // =========================
    // VACATIONS
    // =========================
    private function getVacations($empCode, $year, $month)
    {
        return Vacation::where('emp_code', $empCode)
            ->whereYear('vacation_date', $year)
            ->whereMonth('vacation_date', $month)
            ->get();
    }

    private function sumVacations($empCode, $year, $month)
    {
        return Vacation::where('emp_code', $empCode)
            ->whereYear('vacation_date', $year)
            ->whereMonth('vacation_date', $month)
            ->sum('days');
    }

    /*private function getLast3AverageSalaries($empCode)
    {
        $salaries = Contract::where('emp_code', $empCode)
            ->where('start_date', '<=', now())
            ->orderByDesc('start_date')
            ->take(3)
            ->pluck('base_salary');

        return [
            'list' => $salaries->values()->toArray(),
            'average' => $salaries->avg(),
        ];
    }*/

    private function getLast3AverageSalaries($empCode)
    {
        $contractIds = Contract::where('emp_code', $empCode)
            ->pluck('id');

        $salaries = ContractAnnex::whereIn('contract_id', $contractIds)
            ->orderByDesc('start_date')
            ->take(3)
            ->pluck('base_salary');

        return [
            'list' => $salaries->values()->toArray(),
            'average' => round($salaries->avg() ?? 0, 2),
        ];
    }

    // =========================
    // BENEFITS
    // =========================
    private function getBenefits($year, $month)
    {
        return Benefit::whereYear('benefit_date', $year)
            ->whereMonth('benefit_date', $month)
            ->where('status', 'Active')
            ->get();
    }

    private function getBenefitsCAS($benefits)
    {
        return $benefits->filter(function ($d) {
            return $d->is_cas === 'YES';
        });
    }

    private function getBenefitsCASS($benefits)
    {
        return $benefits->filter(function ($d) {
            return $d->is_cass === 'YES';
        });
    }

    private function getBenefitsTaxable($benefits)
    {
        return $benefits->filter(function ($d) {
            return $d->is_taxable === 'YES';
        });
    }

    private function calculateBenefits($year, $month, $baseSalary)
    {
        $benefits = $this->getBenefits($year, $month);

        $result = [];
        $totalBenefits = 0;

        foreach ($benefits as $benefit) {

            $value = 0;

            switch ($benefit->calc_type) {

                case 'Fixed':
                    $value = $benefit->amount;
                    break;

                case 'Percentage':
                    $value = ($benefit->amount / 100) * $baseSalary;
                    break;

                default:
                    $value = 0;
            }

            $value = round($value, 2);

            $result[] = [
                'name' => $benefit->name,
                'calc_type' => $benefit->calc_type,
                'amount' => $benefit->amount,
                'total' => $value,
                'is_taxable' => $benefit->is_taxable,
            ];

            $totalBenefits += $value;
        }

        return [
            'items' => $result,
            'total' => round($totalBenefits, 2),
        ];
    }

    // =========================
    // DEDUCTIONS
    // =========================
    private function getDeductions($year, $month)
    {
        return Deduction::whereYear('deduction_date', $year)
            ->whereMonth('deduction_date', $month)
            ->where('status', 'Active')
            ->get();
    }

    /*private function getDeductionsPersonCare($deductions)
    {
        return $deductions->firstWhere('deduction_code', 'PCARE');
    }*/

    private function getDeductionsPersonCare($totalGross, $persCare)
    {
        $record = DeductionPersonCare::query()
            ->where('income_gross_from', '<=', $totalGross)
            ->where('income_gross_to', '>=', $totalGross)
            ->latest('deduction_pc_date')
            ->first();

        if (!$record) {
            return 0;
        }

        $column = match (true) {
            $persCare <= 0 => 'nopc',
            $persCare == 1 => 'onepc',
            $persCare == 2 => 'twopc',
            $persCare == 3 => 'threepc',
            $persCare >= 4 => 'fourpc',
        };

        return $record->{$column};
    }

    private function getDeductionsChildStudy($deductions)
    {
        return $deductions->firstWhere('deduction_code', 'CSTUDY');
    }

    private function getDeductionsCAS($deductions)
    {
        return $deductions->filter(function ($d) {
            return $d->is_cas === 'YES';
        });
    }

    private function getDeductionsCASS($deductions)
    {
        return $deductions->filter(function ($d) {
            return $d->is_cass === 'YES';
        });
    }

    /*private function getDeductionsSocial($deductions)
    {
        return $deductions->filter(function ($d) {
            return $d->is_cas === 'YES' || $d->is_cass === 'YES';
        });
    }*/

    /*private function getDeductionsSocial($deductions)
    {
        return $deductions->filter(function ($d) {
            return $d->is_cas === 'YES' || $d->is_cass === 'YES'
            && !in_array($d->deduction_code, ['PCARE', 'CSTUDY']);
        });
    }*/

    private function getDeductionsSpecialTaxable($deductions)
    {
        return $deductions->filter(function ($d) {
            return $d->is_taxable === 'YES'
            &&  in_array($d->deduction_code, ['PCARE', 'CSTUDY']);
        });
    }

    private function getDeductionsTaxable($deductions)
    {
        return $deductions->filter(function ($d) {
            return $d->is_taxable === 'YES';
        });
    }

    private function calculateDeductions($year, $month, $baseSalary)
    {
        $deductions = $this->getDeductions($year, $month);

        $result = [];
        $totalDeductions = 0;

        foreach ($deductions as $deduction) {

            $value = 0;

            switch ($deduction->calc_type) {

                case 'Fixed':
                    $value = $deduction->amount;
                    break;

                case 'Percentage':
                    $value = ($deduction->amount / 100) * $baseSalary;
                    break;

                default:
                    $value = 0;
            }

            $value = round($value, 2);

            $result[] = [
                'name' => $deduction->name,
                'calc_type' => $deduction->calc_type,
                'amount' => $deduction->amount,
                'total' => $value,
                'is_taxable' => $deduction->is_taxable,
            ];

            $totalDeductions += $value;
        }

        return [
            'items' => $result,
            'total' => round($totalDeductions, 2),
        ];
    }
}