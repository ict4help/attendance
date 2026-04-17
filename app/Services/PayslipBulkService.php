<?php

namespace App\Services;

use App\Models\Payroll;
use App\Models\User;
use App\Mail\PayslipMail;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class PayslipBulkService
{
    public function sendMonthly($year, $month)
    {
        $payrolls = Payroll::with('user')
            ->where('year', $year)
            ->where('month', $month)
            ->get();

        foreach ($payrolls as $payroll) {

            $user = $payroll->user;

            if (!$user || !$user->email) {
                continue;
            }

            // 1. PDF
            $pdf = Pdf::loadView('pdf.payslip', [
                'user' => $user,
                'payroll' => $payroll,
            ]);

            $fileName = "payslips/{$user->id}_{$month}_{$year}.pdf";

            Storage::put($fileName, $pdf->output());

            $filePath = Storage::path($fileName);

            // 2. Email
            Mail::to($user->email)
                ->send(new PayslipMail($filePath, $user, $month, $year));
        }
    }
}