<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Earning;
use App\Models\EarningType;
use App\Models\User;
use Carbon\Carbon;
use DB;
use Auth;

class EarningsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $count = Earning::count();
        $earnings = Earning::orderBy('id', 'desc')->get();

        return view('earning.index', compact('count', 'earnings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $employees = User::orderBy('name', 'asc')->get();
        $types = EarningType::orderBy('name', 'asc')->get();

        return view('earning.create', compact('employees', 'types'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $earning  = new Earning;

        $earning->emp_id = $request->input('emp_id');
        $earning->type_id = $request->input('type_id');
        $earning->amount = $request->input('amount');
        $earning->earning_date = $request->input('earning_date');
        // $earning->earning_date = \Carbon\Carbon::parse($earning->earning_date)->format('Y-m');        
        $earning->created_by = Auth::user()->id;

        $earning ->save();

        return redirect()->route('earning.index')->with('success', __('general.Created_Successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $earning  = Earning::findOrFail($id);
        $employees = User::orderBy('name', 'asc')->get();
        $types = EarningType::orderBy('name', 'asc')->get();

        return view('earning.show', compact('earning', 'employees', 'types'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $earning  = Earning::findOrFail($id);
        $employees = User::orderBy('name', 'asc')->get();
        $types = EarningType::orderBy('name', 'asc')->get();

        return view('earning.edit', compact('earning', 'employees', 'types'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $earning  = Earning::findOrFail($id);

        $earning->emp_id = $request->input('emp_id');
        $earning->type_id = $request->input('type_id');
        $earning->amount = $request->input('amount');
        $earning->earning_date = $request->input('earning_date');
        // $earning->earning_date = \Carbon\Carbon::parse($earning->earning_date)->format('Y-m'); 
        $earning->updated_by = Auth::user()->id;

        $earning ->save();

        return redirect()->route('earning.index')->with('success', __('general.Updated_Successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $earning  = Earning::findOrFail($id);
        $earning->delete();

        return redirect()->route('earning.index')->with('success', __('general.Deleted_Successfully'));
    }
}
