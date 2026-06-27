<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\PayrollService;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\User;
use App\Models\Payroll;
use App\Models\PayrollSnapshot;
use Carbon\Carbon;
use Auth;

class PayrollsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $year = $request->get('year', now()->year);
        $month = $request->get('month', now()->month);

        $payrolls = Payroll::where('year', $year)->where('month', $month)->get()->keyBy('emp_code');

        return view('payroll.index', compact('payrolls', 'year', 'month'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function generate(Request $request, PayrollService $service)
    {
        if (Auth::user()->roleid !== 'HR') {
            return redirect()->back()
                ->with('erroroops', __('general.Forbiden_Action'));
        }

        $year = $request->input('year', now()->year);
        $month = $request->input('month', now()->month);

        // $users = User::with('contract')->get();
        $users = User::with('contract')->whereHas('contract')->get(); //Better
        // dd($users);

        foreach ($users as $user) {

            // skip users without active contract
            if (!$user->contract) {
                continue;
            }

            // =========================
            // 1. GENERATE PAYROLL DATA
            // =========================
            $data = $service->generate($user, $year, $month);

            // =========================
            // 2. SAVE PAYROLL
            // =========================
            Payroll::updateOrCreate(
                [
                    'emp_code' => $data['emp_code'] ?? 0,
                    'year' => $year,
                    'month' => $month,
                ],
                [
                    // =========================
                    // WORK TIME
                    // =========================                    
                    'workeddays' => ($data['worked_days'] ?? 0),                
                    'workedhours' => ($data['worked_hours'] ?? 0),

                    // =========================
                    // OVERTIME
                    // =========================                
                    'overtime' => $data['overtime_pay'] ?? 0,
                    'overtimehours' => $data['overtime_hours'] ?? 0,
                    'overtimebreakdown' => json_encode($data['overtimes'] ?? []),
                    'overtimepay' => $data['overtime_pay'] ?? 0,

                    // =========================
                    // Fidelity
                    // ========================= 
                    'bonusfidelity' => $data['bonus_fidelity'] ?? 0,

                    // =========================
                    // Transport
                    // ========================= 
                    'bonustransport' => $data['bonus_transport'] ?? 0,

                    // =========================
                    // LEAVES
                    // =========================
                    'paidleavedays' => $data['paid_leave_days'] ?? 0,
                    'unpaidleavedays' => $data['unpaid_leave_days'] ?? 0,

                    // =========================
                    // VACATION
                    // =========================
                    'vacationdays' => $data['vacation_days'] ?? 0,
                    'vacationpay' => $data['vacation_pay'] ?? 0,

                    // =========================
                    // BENEFITS
                    // =========================
                    'benefittotal' => $data['benefit_total'] ?? 0,
                    'mealticket' => $data['meal_tickets_gross'] ?? 0,
                    'giftticket' => $data['gift_tickets'] ?? 0,

                    // =========================
                    // DEDUCTION
                    // =========================
                    'underxyear' => $data['deduction_underx_year'] ?? 0,
                    'personcare' => $data['deduction_person_care'] ?? 0,
                    'childstudy' => $data['deduction_child_study'] ?? 0,                
                    'deductiongross' => $data['deduction_gross'] ?? 0,

                    // =========================
                    // ADVANCE SALARY
                    // =========================                
                    'advancesalary' => $data['advance_salary'] ?? 0,

                    // =========================
                    // SALARY
                    // =========================
                    'basesalary' => ($data['base_salary'] ?? 0),
                    'salworkedhoursawarded' => ($data['sal_worked_hours_awarded'] ?? 0),
                    'salworkedhours' => ($data['sal_worked_hours'] ?? 0),
                    'salgross' => ($data['sal_gross'] ?? 0),
                    'totalgross' => $data['total_gross'] ?? 0,       
                    'netincome' => $data['net_income'] ?? 0,
                    'taxableincome' => $data['taxable_income'] ?? 0,
                    'netsalary' => $data['net_salary'] ?? 0,
                    'remainsalary' => $data['remain_salary'] ?? 0,

                    // =========================
                    // TAX
                    // =========================
                    'cas' => $data['cas'] ?? 0,
                    'cass' => $data['cass'] ?? 0,
                    'tax' => $data['tax'] ?? 0,

                    // =========================
                    // AUDIT
                    // =========================
                    'created_by' => auth()->id() ?? 1,
                    'updated_by' => auth()->id() ?? 1,
                ]
            );

            // =========================
            // 2. SAVE PAYROLL SNAPSHOOT
            // =========================
            PayrollSnapshot::updateOrCreate(
                [
                    'emp_code' => $user->usercode,
                    'year' => $year,
                    'month' => $month,

                    // =========================
                    // CONTRACT
                    // ========================= 
                    'contract_id' => $data['contract_id'] ?? 0,
                    'contract_annex_id' => $data['contract_annex_id'] ?? 0,
                ],
                [
                    'snapshot_data' => json_encode($data),
                    'generated_at' => now(),
                    'created_by' => auth()->id(),
                    'updated_by' => auth()->id(),                    
                ]
            );
        }

        return redirect()->route('payroll.index')
            ->with('success', __('general.Payroll_Generated_Successfully'));
    }

    public function payslip($id)
    {
        $payroll = Payroll::with('user')->findOrFail($id);
        // dd($payroll);

        $pdf = Pdf::loadView('pdf.payslip', [
            'user' => $payroll->user,
            'payroll' => $payroll,
        ]);

        // return $pdf->download("payslip_{$payroll->user->name}_{$payroll->month}_{$payroll->year}.pdf");
        
        //Return in browser instead Download
        return $pdf->stream("payslip_{$payroll->user->name}_{$payroll->month}_{$payroll->year}.pdf");
    }
}
