<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Deduction;
use App\Models\User;
use Carbon\Carbon;
use DB;
use Auth;

class DeductionsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $count = Deduction::count();
        $deductions = Deduction::orderBy('id', 'desc')->get();

        return view('deduction.index', compact('count', 'deductions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $employees = User::orderBy('name', 'asc')->get();

        return view('deduction.create', compact('employees'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $deduction  = new Deduction;

        $deduction->deduction_date = $request->input('deduction_date'); // We use this version to be shown in edit the correct date
        // $deduction->deduction_date = \Carbon\Carbon::parse($deduction->deduction_date)->format('Y-m');
        $deduction->name = $request->input('name');
        $deduction->deduction_code = $request->input('deduction_code');
        $deduction->is_cas = $request->input('is_cas');
        $deduction->is_cass = $request->input('is_cass');
        $deduction->is_taxable = $request->input('is_taxable');        
        $deduction->amount = $request->input('amount');
        $deduction->calc_type = $request->input('calc_type');        
        $deduction->status = $request->input('status');
        $deduction->created_by = Auth::user()->id;
        $deduction->updated_by = Auth::user()->id;

        $deduction ->save();

        return redirect()->route('deduction.index')->with('success', __('general.Created_Successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $deduction  = Deduction::findOrFail($id);
        $employees = User::orderBy('name', 'asc')->get();

        return view('deduction.show', compact('deduction', 'employees'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $deduction  = Deduction::findOrFail($id);
        $employees = User::orderBy('name', 'asc')->get();

        return view('deduction.edit', compact('deduction', 'employees'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $deduction  = Deduction::findOrFail($id);

        $deduction->deduction_date = $request->input('deduction_date'); // We use this version to be shown in edit the correct date
        // $deduction->deduction_date = \Carbon\Carbon::parse($deduction->deduction_date)->format('Y-m');
        $deduction->name = $request->input('name');
        $deduction->deduction_code = $request->input('deduction_code');
        $deduction->is_cas = $request->input('is_cas');
        $deduction->is_cass = $request->input('is_cass');
        $deduction->is_taxable = $request->input('is_taxable');        
        $deduction->amount = $request->input('amount');
        $deduction->calc_type = $request->input('calc_type');        
        $deduction->status = $request->input('status');
        $deduction->updated_by = Auth::user()->id;

        $deduction ->save();

        return redirect()->route('deduction.index')->with('success', __('general.Updated_Successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $deduction  = Deduction::findOrFail($id);

        if ($deduction->deduction_code == 'PCARE' OR $deduction->deduction_code == 'CSTUDY') {
            return redirect()->back()->with('error', __('general.Delete_Not_Allowed'));
        }else{
            $deduction->delete();
            return redirect()->route('deduction.index')->with('success', __('general.Deleted_Successfully'));

        }        
    }
}
