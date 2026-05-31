<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PayrollSetting;
use Carbon\Carbon;
use DB;
use Auth;

class PayrollSettingsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $payrollsettings = PayrollSetting::orderBy('id', 'asc')->get();

        return view('payrollsetting.index', compact('payrollsettings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('payrollsetting.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $payrollsetting = new PayrollSetting;

        $payrollsetting->setting_date = $request->input('setting_date'); // We use this version to be shown in edit the correct date
        // $payrollsetting->setting_date = \Carbon\Carbon::parse($payrollsetting->setting_date)->format('Y-m');
        $payrollsetting->status = $request->input('status');
        $payrollsetting->cas = $request->input('cas');
        $payrollsetting->cass = $request->input('cass');
        $payrollsetting->tax = $request->input('tax');
        $payrollsetting->base_salary = $request->input('base_salary');
        $payrollsetting->meal_ticket = $request->input('meal_ticket');
        $payrollsetting->salary_advance = $request->input('salary_advance');
        $payrollsetting->gift_ticket = $request->input('gift_ticket');
        $payrollsetting->is_under_years = $request->input('is_under_years');
        $payrollsetting->under_years_tax = $request->input('under_years_tax');
        $payrollsetting->created_by = Auth::user()->id;
        $payrollsetting->updated_by = Auth::user()->id;

        $payrollsetting->save();

        return redirect()->route('payrollsetting.index')->with('success', __('general.Created_Successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $payrollsetting = PayrollSetting::findOrFail($id);

        return view('payrollsetting.show', compact('payrollsetting'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $payrollsetting = PayrollSetting::findOrFail($id);

        return view('payrollsetting.edit', compact('payrollsetting'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $payrollsetting = PayrollSetting::findOrFail($id);

        $payrollsetting->setting_date = $request->input('setting_date');
        // $payrollsetting->setting_date = \Carbon\Carbon::parse($payrollsetting->setting_date)->format('Y-m');
        $payrollsetting->status = $request->input('status');
        $payrollsetting->cas = $request->input('cas');
        $payrollsetting->cass = $request->input('cass');
        $payrollsetting->tax = $request->input('tax');
        $payrollsetting->base_salary = $request->input('base_salary');
        $payrollsetting->meal_ticket = $request->input('meal_ticket');
        $payrollsetting->salary_advance = $request->input('salary_advance');
        $payrollsetting->gift_ticket = $request->input('gift_ticket');
        $payrollsetting->is_under_years = $request->input('is_under_years');
        $payrollsetting->under_years_tax = $request->input('under_years_tax');
        $payrollsetting->updated_by = Auth::user()->id;

        $payrollsetting->save();

        return redirect()->route('payrollsetting.index')->with('success', __('general.Updated_Successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $payrollsetting = PayrollSetting::findOrFail($id);

        if (Auth::user()->roleid == 'HR') {
            $payrollsetting->delete();

            return redirect()->route('payrollsetting.index')->with('success', __('general.Deleted_Successfully'));

        }else{
        
            return redirect()->back()->with('error', __('Delete record is not allowed if you are not HR!'));

        }
    }

    public function clonePayrollSetting(string $id)
    {
        //
        $payrollsetting = PayrollSetting::findOrFail($id);
        $settingdate = Now()->format('Y-m-d');

        // VALIDATION
        $exists = PayrollSetting::whereYear('setting_date', now()->year) ->whereMonth('setting_date', now()->month)->exists();

        if ($exists) {
            return redirect()->back()->with('error', __('general.Date_Already_Exists'));
        }

        $createdby = Auth::user()->id;
        $updatedby = Auth::user()->id;
        $createdat = Now();
        $updatedat = Now();

        DB::insert('INSERT INTO payroll_settings (setting_date, status, cas, cass, tax, base_salary, meal_ticket, salary_advance, gift_ticket, is_under_years, under_years_tax, created_by, updated_by, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', array($settingdate, $payrollsetting->status, $payrollsetting->cas, $payrollsetting->cass, $payrollsetting->tax, $payrollsetting->base_salary, $payrollsetting->meal_ticket, $payrollsetting->salary_advance, $payrollsetting->gift_ticket, $payrollsetting->is_under_years, $payrollsetting->under_years_tax, $createdby, $updatedby, $createdat, $updatedat));

        return redirect()->back()->with('success', __('general.Clone_Successfully'));
    }
}
