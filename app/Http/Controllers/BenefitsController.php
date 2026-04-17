<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Benefit;
use App\Models\BenefitType;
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
        $types = benefitType::orderBy('name', 'asc')->get();

        return view('benefit.create', compact('employees', 'types'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $benefit  = new Benefit;

        $benefit->emp_id = $request->input('emp_id');
        $benefit->type_id = $request->input('type_id');
        $benefit->amount = $request->input('amount');
        $benefit->benefit_date = $request->input('benefit_date');
        // $benefit->benefit_date = \Carbon\Carbon::parse($benefit->benefit_date)->format('Y-m');        
        $benefit->created_by = Auth::user()->id;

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
        $types = BenefitType::orderBy('name', 'asc')->get();

        return view('benefit.show', compact('benefit', 'employees', 'types'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $benefit  = Benefit::findOrFail($id);
        $employees = User::orderBy('name', 'asc')->get();
        $types = BenefitType::orderBy('name', 'asc')->get();

        return view('benefit.edit', compact('benefit', 'employees', 'types'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $benefit  = Benefit::findOrFail($id);

        $benefit->emp_id = $request->input('emp_id');
        $benefit->type_id = $request->input('type_id');
        $benefit->amount = $request->input('amount');
        $benefit->benefit_date = $request->input('benefit_date');
        // $benefit->benefit_date = \Carbon\Carbon::parse($benefit->benefit_date)->format('Y-m'); 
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
