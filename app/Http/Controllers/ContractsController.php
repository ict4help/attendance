<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contract;
use App\Models\Company;
use App\Models\Currency;
use App\Models\User;
use DB;
use Auth;

class ContractsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $count = Contract::count();
        $contracts = Contract::orderBy('id', 'desc')->get();

        return view('contract.index', compact('count', 'contracts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $employees = User::orderBy('name', 'asc')->get();
        $currencyId = Company::value('default_currency');
        $currency = Currency::find($currencyId);

        return view('contract.create', compact('employees', 'currency'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        // 1. Check if exist a Contract for this User/Employee with Status Active
        $existingContract = Contract::where('emp_id', $request->input('emp_id'))->where('status', 'Active')->first();
        // dd($existingContract);

        // 2. If exist then make it Inactive and update the End_Date to Now
        if ($existingContract) {
            $existingContract->status = 'Inactive';
            $existingContract->end_date = now()->toDateString(); // or $request->start_date
            $existingContract->updated_by = Auth::id();
            $existingContract->save();
        }

        // 3. Create a new Contract
        $contract  = new Contract;

        $contract ->emp_id = $request->input('emp_id');
        $contract ->contract_number = $request->input('contract_number');
        $contract ->contract_type = $request->input('contract_type');
        $contract ->start_date = $request->input('start_date');        
        $contract ->end_date = $request->input('end_date'); 
        $contract ->base_salary = $request->input('base_salary');
        $contract ->currency = $request->input('currency');
        $contract ->pay_per_hour = $request->input('pay_per_hour');
        $contract ->overtime_rate = $request->input('overtime_rate');          
        $contract ->status = $request->input('status');     
        $contract ->note = $request->input('note');
        $contract ->created_by = Auth::user()->id;

        $contract ->save();

        return redirect()->route('contract.index')->with('success', __('general.Created_Successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $contract = Contract::findOrFail($id);
        $employees = User::orderBy('name', 'asc')->get();
        $currencyId = Company::value('default_currency');
        $currency = Currency::find($currencyId);

        return view('contract.show', compact('contract', 'employees', 'currency'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $contract = Contract::findOrFail($id);
        $employees = User::orderBy('name', 'asc')->get();
        $currencyId = Company::value('default_currency');
        $currency = Currency::find($currencyId);

        return view('contract.edit', compact('contract', 'employees', 'currency'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $contract = Contract::findOrFail($id);
        $contract ->emp_id = $request->input('emp_id');
        $contract ->contract_number = $request->input('contract_number');
        $contract ->contract_type = $request->input('contract_type');
        $contract ->start_date = $request->input('start_date');        
        $contract ->end_date = $request->input('end_date'); 
        $contract ->base_salary = $request->input('base_salary');
        $contract ->currency = $request->input('currency');
        $contract ->pay_per_hour = $request->input('pay_per_hour');
        $contract ->overtime_rate = $request->input('overtime_rate');          
        $contract ->status = $request->input('status');     
        $contract ->note = $request->input('note');
        $contract ->updated_by = Auth::user()->id;

        $contract ->save();

        return redirect()->route('contract.index')->with('success', __('general.Updated_Successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $contract = Contract::findOrFail($id);
        $contract->delete();

        return redirect()->route('contract.index')->with('success', __('general.Deleted_Successfully'));
    }
}
