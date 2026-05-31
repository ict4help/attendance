<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Payroll;
use App\Services\PayrollService;
use Carbon\Carbon;

class GeneratePayroll extends Command
{
    protected $signature = 'payroll:generate {--year=} {--month=}';
    protected $description = 'Generate monthly payroll';

    public function handle(PayrollService $service)
    {
        // We use fallback - allows manual rerun without problems
        $year = $this->option('year') ?? now()->year;
        $month = $this->option('month') ?? now()->month;

        $users = User::all();

        foreach ($users as $user) {

            $data = $service->generate($user, $year, $month);

            Payroll::updateOrCreate(
                [
                    'emp_code' => $user->usercode,
                    'year' => $year,
                    'month' => $month,
                ],
                [
                    'workedhours' => $data['worked_days'] * 8,
                    'overtime' => 0,

                    'brut' => $data['gross'],
                    'tax' => $data['gross'] - $data['net'],
                    'net' => $data['net'],

                    'created_by' => 1,
                    'updated_by' => 1,
                ]
            );
        }

        $this->info("Payroll generated for $month/$year");
    }
}