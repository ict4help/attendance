<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\PayrollService;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\User;
use App\Models\Payroll;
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

        $users = User::all();

        $payrolls = Payroll::where('year', $year)->where('month', $month)->get()->keyBy('emp_id');

        return view('payroll.index', compact('users', 'payrolls', 'year', 'month'));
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

        $users = User::with('contract')->get();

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
                    'emp_id' => $user->id,
                    'year' => $year,
                    'month' => $month,
                ],
                [
                    // WORK TIME
                    'workedhours' => $data['worked_days'] * 8,
                    'overtime' => 0,

                    // LEAVES
                    'paidleavedays' => $data['paid_leave_days'],
                    'unpaidleavedays' => $data['unpaid_leave_days'],

                    // BENEFITS (optional audit storage)
                    'mealticketsnet' => $data['meal_tickets_net'] ?? 0,

                    // SALARY
                    'brut' => $data['gross'],
                    'net' => $data['net'],

                    // TAX (recalculat simplu, safe fallback)
                    'tax' => $data['gross'] - $data['net'],                    

                    // AUDIT
                    'created_by' => auth()->id() ?? 1,
                    'updated_by' => auth()->id() ?? 1,
                ]
            );
        }

        return redirect()->route('payroll.index')
            ->with('success', 'Payroll generated successfully');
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
