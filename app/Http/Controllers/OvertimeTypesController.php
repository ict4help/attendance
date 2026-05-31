<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OvertimeType;
use DB;
use Auth;

class OvertimeTypesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $count = OvertimeType::count();
        $overtimetypes = OvertimeType::orderBy('id', 'desc')->get();

        return view('overtimetype.index', compact('count', 'overtimetypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $overtimetypes = OvertimeType::orderBy('name', 'asc')->get();

        return view('overtimetype.create', compact('overtimetypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $overtimetype  = new OvertimeType;

        $overtimetype->name = $request->input('name');
        $overtimetype->is_taxable = $request->input('is_taxable');
        $overtimetype->amount = $request->input('amount');
        $overtimetype->calc_type = $request->input('calc_type');       
        $overtimetype->status = $request->input('status');
        $overtimetype->note = $request->input('note');
        $overtimetype->created_by = Auth::user()->id;
        $overtimetype->updated_by = Auth::user()->id;

        $overtimetype ->save();

        return redirect()->route('overtimetype.index')->with('success', __('general.Created_Successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $overtimetype  = OvertimeType::findOrFail($id);

        return view('overtimetype.show', compact('overtimetype'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $overtimetype  = OvertimeType::findOrFail($id);

        return view('overtimetype.edit', compact('overtimetype'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $overtimetype  = OvertimeType::findOrFail($id);

        $overtimetype->name = $request->input('name');
        $overtimetype->is_taxable = $request->input('is_taxable');
        $overtimetype->amount = $request->input('amount');
        $overtimetype->calc_type = $request->input('calc_type');
        $overtimetype->status = $request->input('status');
        $overtimetype->note = $request->input('note');
        $overtimetype->updated_by = Auth::user()->id;

        $overtimetype ->save();

        return redirect()->route('overtimetype.index')->with('success', __('general.Updated_Successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $overtimetype  = OvertimeType::findOrFail($id);
        $overtimetype->delete();

        return redirect()->route('overtimetype.index')->with('success', __('general.Deleted_Successfully'));
    }
}
