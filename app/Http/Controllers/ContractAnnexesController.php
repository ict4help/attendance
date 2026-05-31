<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContractAnnex;
use App\Models\Contract;
use App\Models\Company;
use App\Models\Currency;
use DB;
use Auth;

class ContractAnnexesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $count = Contract::count();
        $contractannexes = ContractAnnex::orderBy('id', 'desc')->get();

        return view('contractannex.index', compact('count', 'contractannexes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $contracts = Contract::orderBy('id', 'desc')->get();
        $currencyId = Company::value('default_currency');
        $currency = Currency::find($currencyId);

        return view('contractannex.create', compact('contracts', 'currency'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        // 1. Check if exist a Contract for this User/Employee with Status Active
        $existingContractAnnexe = ContractAnnex::where('id', $request->input('contract_id'))->where('status', 'Active')->first();
        // dd($existingContractAnnexe);

        // 2. If exist then make it Inactive and update the End_Date to Now
        if ($existingContractAnnexe) {
            $existingContractAnnexe->status = 'Inactive';
            $existingContractAnnexe->end_date = now()->toDateString(); // or $request->start_date
            $existingContractAnnexe->updated_by = Auth::id();
            $existingContractAnnexe->save();
        }

        $contractannex  = new ContractAnnex;

        $contractannex->contract_id = $request->input('contract_id');
        $contractannex->start_date = $request->input('start_date');        
        $contractannex->end_date = $request->input('end_date');
        $contractannex->status = $request->input('status'); 
        $contractannex->base_salary = $request->input('base_salary');
        $contractannex->currency_id = $request->input('currency_id');
        $contractannex->hours_per_day = $request->input('hours_per_day');
        $contractannex->vacation = $request->input('vacation');        
        $contractannex->pers_care = $request->input('pers_care');
        $contractannex->child_study = $request->input('child_study');
        $contractannex->fidelity = $request->input('fidelity');
        $contractannex->transport = $request->input('transport');
        $contractannex->created_by = Auth::user()->id;
        $contractannex->updated_by = Auth::user()->id;

        $contractannex ->save();

        return redirect()->route('contractannex.index')->with('success', __('general.Created_Successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $contract = Contract::findOrFail($id);
        $currencyId = Company::value('default_currency');
        $currency = Currency::find($currencyId);

        return view('contractannex.show', compact('contract', 'currency'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $contractannex = ContractAnnex::findOrFail($id);

        $contracts = Contract::orderBy('id', 'desc')->get();
        $currencyId = Company::value('default_currency');
        $currency = Currency::find($currencyId);

        return view('contractannex.edit', compact('contractannex', 'contracts', 'currency'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $contractannex = ContractAnnex::findOrFail($id);

        $contractannex->contract_id = $request->input('contract_id');
        $contractannex->start_date = $request->input('start_date');        
        $contractannex->end_date = $request->input('end_date');
        $contractannex->status = $request->input('status'); 
        $contractannex->base_salary = $request->input('base_salary');
        $contractannex->currency_id = $request->input('currency_id');
        $contractannex->hours_per_day = $request->input('hours_per_day');
        $contractannex->vacation = $request->input('vacation');        
        $contractannex->pers_care = $request->input('pers_care');
        $contractannex->child_study = $request->input('child_study');
        $contractannex->fidelity = $request->input('fidelity');
        $contractannex->transport = $request->input('transport');
        $contractannex->created_by = Auth::user()->id;
        $contractannex->updated_by = Auth::user()->id;

        $contractannex ->save();

        return redirect()->route('contractannex.index')->with('success', __('general.Updated_Successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $contractannex = ContractAnnex::findOrFail($id);
        $contractannex->delete();

        return redirect()->route('contractannex.index')->with('success', __('general.Deleted_Successfully'));
    }
}
