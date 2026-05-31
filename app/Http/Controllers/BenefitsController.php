<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Benefit;
use App\Models\User;
use Carbon\Carbon;
use DB;
use Auth;

class BenefitsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $count = Benefit::count();
        $benefits = Benefit::orderBy('id', 'desc')->get();

        return view('benefit.index', compact('count', 'benefits'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $employees = User::orderBy('name', 'asc')->get();

        return view('benefit.create', compact('employees'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $benefit  = new Benefit;

        $benefit->benefit_date = $request->input('benefit_date'); // We use this version to be shown in edit the correct date
        // $benefit->benefit_date = \Carbon\Carbon::parse($benefit->benefit_date)->format('Y-m');
        $benefit->name = $request->input('name');
        $benefit->benefit_code = $request->input('benefit_code');
        $benefit->is_cas = $request->input('is_cas');
        $benefit->is_cass = $request->input('is_cass');
        $benefit->is_taxable = $request->input('is_taxable');        
        $benefit->amount = $request->input('amount');
        $benefit->calc_type = $request->input('calc_type');        
        $benefit->status = $request->input('status');      
        $benefit->created_by = Auth::user()->id;
        $benefit->updated_by = Auth::user()->id;

        $benefit ->save();

        return redirect()->route('benefit.index')->with('success', __('general.Created_Successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $benefit  = Benefit::findOrFail($id);
        $employees = User::orderBy('name', 'asc')->get();

        return view('benefit.show', compact('benefit', 'employees'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $benefit  = Benefit::findOrFail($id);
        $employees = User::orderBy('name', 'asc')->get();

        return view('benefit.edit', compact('benefit', 'employees'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $benefit  = Benefit::findOrFail($id);

        $benefit->benefit_date = $request->input('benefit_date'); // We use this version to be shown in edit the correct date
        // $benefit->benefit_date = \Carbon\Carbon::parse($benefit->benefit_date)->format('Y-m');
        $benefit->name = $request->input('name');
        $benefit->benefit_code = $request->input('benefit_code');
        $benefit->is_cas = $request->input('is_cas');
        $benefit->is_cass = $request->input('is_cass');
        $benefit->is_taxable = $request->input('is_taxable');        
        $benefit->amount = $request->input('amount');
        $benefit->calc_type = $request->input('calc_type');        
        $benefit->status = $request->input('status');       
        $benefit->updated_by = Auth::user()->id;

        $benefit ->save();

        return redirect()->route('benefit.index')->with('success', __('general.Updated_Successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $benefit  = Benefit::findOrFail($id);
        $benefit->delete();

        return redirect()->route('benefit.index')->with('success', __('general.Deleted_Successfully'));
    }
}
