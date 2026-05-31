<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DeductionPersonCare;
use Carbon\Carbon;
use DB;
use Auth;

class DeductionPersonCaresController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $count = DeductionPersonCare::count();
        $deductionpersoncares = DeductionPersonCare::orderBy('id', 'desc')->get();

        return view('deductionpersoncare.index', compact('count', 'deductionpersoncares'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('deductionpersoncarepersoncare.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $deductionpersoncare  = new DeductionPersonCare;

        $deductionpersoncare->deduction_pc_date = $request->input('deduction_pc_date'); // We use this version to be shown in edit the correct date
        // $deductionpersoncare->deduction_pc_date = \Carbon\Carbon::parse($deductionpersoncare->deduction_pc_date)->format('Y-m');
        $deductionpersoncare->income_gross_from = $request->input('income_gross_from');
        $deductionpersoncare->income_gross_to = $request->input('income_gross_to');
        $deductionpersoncare->nopc = $request->input('nopc');
        $deductionpersoncare->onepc = $request->input('onepc');
        $deductionpersoncare->twopc = $request->input('twopc');        
        $deductionpersoncare->threepc = $request->input('threepc');
        $deductionpersoncare->fourpc = $request->input('fourpc');
        $deductionpersoncare->created_by = Auth::user()->id;
        $deductionpersoncare->updated_by = Auth::user()->id;

        $deductionpersoncare ->save();

        return redirect()->route('deductionpersoncare.index')->with('success', __('general.Created_Successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $deductionpersoncare  = DeductionPersonCare::findOrFail($id);

        return view('deductionpersoncarepersoncare.show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $deductionpersoncare  = DeductionPersonCare::findOrFail($id);

        return view('deductionpersoncarepersoncare.edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $deductionpersoncare  = DeductionPersonCare::findOrFail($id);

        $deductionpersoncare->deduction_pc_date = $request->input('deduction_pc_date'); // We use this version to be shown in edit the correct date
        // $deductionpersoncare->deduction_pc_date = \Carbon\Carbon::parse($deductionpersoncare->deduction_pc_date)->format('Y-m');
        $deductionpersoncare->income_gross_from = $request->input('income_gross_from');
        $deductionpersoncare->income_gross_to = $request->input('income_gross_to');
        $deductionpersoncare->nopc = $request->input('nopc');
        $deductionpersoncare->onepc = $request->input('onepc');
        $deductionpersoncare->twopc = $request->input('twopc');        
        $deductionpersoncare->threepc = $request->input('threepc');
        $deductionpersoncare->fourpc = $request->input('fourpc');
        $deductionpersoncare->updated_by = Auth::user()->id;

        $deductionpersoncare ->save();

        return redirect()->route('deductionpersoncare.index')->with('success', __('general.Updated_Successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $deductionpersoncare  = DeductionPersonCare::findOrFail($id);
        $deductionpersoncare->delete();

        return redirect()->route('deductionpersoncare.index')->with('success', __('general.Deleted_Successfully'));
    }
}
