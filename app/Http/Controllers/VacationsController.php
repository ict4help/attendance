<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vacation;
use App\Models\User;
use Carbon\Carbon;
use DB;
use Auth;

class vacationsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $count = Vacation::count();
        $vacations = vacation::orderBy('id', 'desc')->get();

        return view('vacation.index', compact('count', 'vacations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $employees = User::orderBy('name', 'asc')->get();

        return view('vacation.create', compact('employees'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $vacation  = new Vacation;

        $vacation->emp_code = $request->input('emp_code');
        $vacation->days = $request->input('days');
        $vacation->vacation_date = $request->input('vacation_date'); // We use this version to be shown in edit the correct date
        // $vacation->vacation_date = \Carbon\Carbon::parse($vacation->vacation_date)->format('Y-m');
        $vacation->created_by = Auth::user()->id;
        $vacation->updated_by = Auth::user()->id;

        $vacation ->save();

        return redirect()->route('vacation.index')->with('success', __('general.Created_Successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $vacation  = Vacation::findOrFail($id);
        $employees = User::orderBy('name', 'asc')->get();

        return view('vacation.show', compact('vacation', 'employees'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $vacation  = Vacation::findOrFail($id);
        $employees = User::orderBy('name', 'asc')->get();

        return view('vacation.edit', compact('vacation', 'employees'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $vacation  = Vacation::findOrFail($id);

        $vacation->emp_code = $request->input('emp_code');
        $vacation->days = $request->input('days');
        $vacation->vacation_date = $request->input('vacation_date'); // We use this version to be shown in edit the correct date
        // $vacation->vacation_date = \Carbon\Carbon::parse($vacation->vacation_date)->format('Y-m');
        $vacation->updated_by = Auth::user()->id;

        $vacation ->save();

        return redirect()->route('vacation.index')->with('success', __('general.Updated_Successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $vacation  = Vacation::findOrFail($id);
        $vacation->delete();

        return redirect()->route('vacation.index')->with('success', __('general.Deleted_Successfully'));
    }
}
