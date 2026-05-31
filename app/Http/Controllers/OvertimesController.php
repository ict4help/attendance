<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Overtime;
use App\Models\OvertimeType;
use App\Models\User;
use Carbon\Carbon;
use DB;
use Auth;

class OvertimesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $count = Overtime::count();
        $overtimes = Overtime::orderBy('id', 'desc')->get();

        return view('overtime.index', compact('count', 'overtimes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $employees = User::orderBy('name', 'asc')->get();
        $types = OvertimeType::orderBy('name', 'asc')->get();

        return view('overtime.create', compact('employees', 'types'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $overtime  = new Overtime;

        $overtime->emp_code = $request->input('emp_code');
        $overtime->type_id = $request->input('type_id');
        $overtime->hours = $request->input('hours');        
        $overtime->overtime_date = $request->input('overtime_date'); // We use this version to be shown in edit the correct date
        // $overtime->overtime_date = \Carbon\Carbon::parse($overtime->overtime_date)->format('Y-m');        
        $overtime->created_by = Auth::user()->id;
        $overtime->updated_by = Auth::user()->id;

        $overtime ->save();

        return redirect()->route('overtime.index')->with('success', __('general.Created_Successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $overtime  = Overtime::findOrFail($id);
        $employees = User::orderBy('name', 'asc')->get();
        $types = OvertimeType::orderBy('name', 'asc')->get();

        return view('overtime.show', compact('overtime', 'employees', 'types'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $overtime  = Overtime::findOrFail($id);
        $employees = User::orderBy('name', 'asc')->get();
        $types = OvertimeType::orderBy('name', 'asc')->get();

        return view('overtime.edit', compact('overtime', 'employees', 'types'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $overtime  = Overtime::findOrFail($id);

        $overtime->emp_code = $request->input('emp_code');
        $overtime->type_id = $request->input('type_id');
        $overtime->hours = $request->input('hours');
        $overtime->overtime_date = $request->input('overtime_date');
        // $overtime->overtime_date = \Carbon\Carbon::parse($overtime->overtime_date)->format('Y-m'); 
        $overtime->updated_by = Auth::user()->id;

        $overtime ->save();

        return redirect()->route('overtime.index')->with('success', __('general.Updated_Successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $overtime  = Overtime::findOrFail($id);
        $overtime->delete();

        return redirect()->route('overtime.index')->with('success', __('general.Deleted_Successfully'));
    }
}
