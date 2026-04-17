<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Deduction;
use App\Models\DeductionType;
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
        $types = DeductionType::orderBy('name', 'asc')->get();

        return view('deduction.create', compact('employees', 'types'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $deduction  = new Deduction;

        $deduction->emp_id = $request->input('emp_id');
        $deduction->type_id = $request->input('type_id');
        $deduction->amount = $request->input('amount');
        $deduction->deduction_date = $request->input('deduction_date');
        // $deduction->deduction_date = \Carbon\Carbon::parse($deduction->deduction_date)->format('Y-m');        
        $deduction->created_by = Auth::user()->id;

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
        $types = DeductionType::orderBy('name', 'asc')->get();

        return view('deduction.show', compact('deduction', 'employees', 'types'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $deduction  = Deduction::findOrFail($id);
        $employees = User::orderBy('name', 'asc')->get();
        $types = DeductionType::orderBy('name', 'asc')->get();

        return view('deduction.edit', compact('deduction', 'employees', 'types'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $deduction  = Deduction::findOrFail($id);

        $deduction->emp_id = $request->input('emp_id');
        $deduction->type_id = $request->input('type_id');
        $deduction->amount = $request->input('amount');
        $deduction->deduction_date = $request->input('deduction_date');
        // $deduction->deduction_date = \Carbon\Carbon::parse($deduction->deduction_date)->format('Y-m'); 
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
        $deduction->delete();

        return redirect()->route('deduction.index')->with('success', __('general.Deleted_Successfully'));
    }
}
