<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TaxType;
use DB;
use Auth;

class TaxTypesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $count = TaxType::count();
        $taxtypes = TaxType::orderBy('id', 'desc')->get();

        return view('taxtype.index', compact('count', 'taxtypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $taxtypes = TaxType::orderBy('name', 'asc')->get();

        return view('taxtype.create', compact('taxtypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $taxtype  = new TaxType;

        $taxtype->name = $request->input('name');
        $taxtype->is_taxable = $request->input('is_taxable');
        $taxtype->calc_type = $request->input('calc_type');
        $taxtype->status = $request->input('status');
        $taxtype->note = $request->input('note');
        $taxtype->created_by = Auth::user()->id;

        $taxtype ->save();

        return redirect()->route('taxtype.index')->with('success', __('general.Created_Successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $taxtype  = TaxType::findOrFail($id);

        return view('taxtype.show', compact('taxtype'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $taxtype  = TaxType::findOrFail($id);

        return view('taxtype.edit', compact('taxtype'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $taxtype  = TaxType::findOrFail($id);

        $taxtype->name = $request->input('name');
        $taxtype->is_taxable = $request->input('is_taxable');
        $taxtype->calc_type = $request->input('calc_type');
        $taxtype->status = $request->input('status');
        $taxtype->note = $request->input('note');
        $taxtype->updated_by = Auth::user()->id;

        $taxtype ->save();

        return redirect()->route('taxtype.index')->with('success', __('general.Updated_Successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $taxtype  = TaxType::findOrFail($id);
        $taxtype->delete();

        return redirect()->route('taxtype.index')->with('success', __('general.Deleted_Successfully'));
    }
}
