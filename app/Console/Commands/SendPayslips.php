<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\PayslipBulkService;

class SendPayslips extends Command
{
    protected $signature = 'payslips:send {--year=} {--month=}';
    protected $description = 'Send payslips to all employees';

    public function handle(PayslipBulkService $service)
    {
        $year = $this->option('year') ?? now()->year;
        $month = $this->option('month') ?? now()->month;

        $service->sendMonthly($year, $month);

        $this->info("Payslips sent for {$month}/{$year}");
    }
}