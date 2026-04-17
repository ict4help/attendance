<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EarningType;
use DB;
use Auth;

class EarningTypesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $count = EarningType::count();
        $earningtypes = EarningType::orderBy('id', 'desc')->get();

        return view('earningtype.index', compact('count', 'earningtypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $earningtypes = EarningType::orderBy('name', 'asc')->get();

        return view('earningtype.create', compact('earningtypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $earningtype  = new EarningType;

        $earningtype->name = $request->input('name');
        $earningtype->is_taxable = $request->input('is_taxable');
        $earningtype->calc_type = $request->input('calc_type');
        $earningtype->status = $request->input('status');
        $earningtype->note = $request->input('note');
        $earningtype->created_by = Auth::user()->id;

        $earningtype ->save();

        return redirect()->route('earningtype.index')->with('success', __('general.Created_Successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $earningtype  = EarningType::findOrFail($id);

        return view('earningtype.show', compact('earningtype'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $earningtype  = EarningType::findOrFail($id);

        return view('earningtype.edit', compact('earningtype'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $earningtype  = EarningType::findOrFail($id);

        $earningtype->name = $request->input('name');
        $earningtype->is_taxable = $request->input('is_taxable');
        $earningtype->calc_type = $request->input('calc_type');
        $earningtype->status = $request->input('status');
        $earningtype->note = $request->input('note');
        $earningtype->updated_by = Auth::user()->id;

        $earningtype ->save();

        return redirect()->route('earningtype.index')->with('success', __('general.Updated_Successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $earningtype  = EarningType::findOrFail($id);
        $earningtype->delete();

        return redirect()->route('earningtype.index')->with('success', __('general.Deleted_Successfully'));
    }
}
