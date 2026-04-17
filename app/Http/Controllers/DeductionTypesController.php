<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DeductionType;
use DB;
use Auth;

class DeductionTypesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $count = DeductionType::count();
        $deductiontypes = DeductionType::orderBy('id', 'desc')->get();

        return view('deductiontype.index', compact('count', 'deductiontypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $deductiontypes = DeductionType::orderBy('name', 'asc')->get();

        return view('deductiontype.create', compact('deductiontypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $deductiontype  = new DeductionType;

        $deductiontype->name = $request->input('name');
        $deductiontype->is_taxable = $request->input('is_taxable');
        $deductiontype->calc_type = $request->input('calc_type');
        $deductiontype->status = $request->input('status');
        $deductiontype->note = $request->input('note');
        $deductiontype->created_by = Auth::user()->id;

        $deductiontype ->save();

        return redirect()->route('deductiontype.index')->with('success', __('general.Created_Successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $deductiontype  = DeductionType::findOrFail($id);

        return view('deductiontype.show', compact('deductiontype'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $deductiontype  = DeductionType::findOrFail($id);

        return view('deductiontype.edit', compact('deductiontype'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $deductiontype  = DeductionType::findOrFail($id);

        $deductiontype->name = $request->input('name');
        $deductiontype->is_taxable = $request->input('is_taxable');
        $deductiontype->calc_type = $request->input('calc_type');
        $deductiontype->status = $request->input('status');
        $deductiontype->note = $request->input('note');
        $deductiontype->updated_by = Auth::user()->id;

        $deductiontype ->save();

        return redirect()->route('deductiontype.index')->with('success', __('general.Updated_Successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $deductiontype  = DeductionType::findOrFail($id);
        $deductiontype->delete();

        return redirect()->route('deductiontype.index')->with('success', __('general.Deleted_Successfully'));
    }
}
