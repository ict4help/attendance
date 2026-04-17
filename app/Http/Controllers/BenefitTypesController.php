<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BenefitType;
use DB;
use Auth;

class BenefitTypesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $count = BenefitType::count();
        $benefittypes = BenefitType::orderBy('id', 'desc')->get();

        return view('benefittype.index', compact('count', 'benefittypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $benefittype = BenefitType::orderBy('name', 'asc')->get();

        return view('benefittype.create', compact('benefittype'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $benefittype  = new BenefitType;

        $benefittype->name = $request->input('name');
        $benefittype->is_taxable = $request->input('is_taxable');
        $benefittype->calc_type = $request->input('calc_type');
        $benefittype->status = $request->input('status');
        $benefittype->note = $request->input('note');
        $benefittype->created_by = Auth::user()->id;

        $benefittype ->save();

        return redirect()->route('benefittype.index')->with('success', __('general.Created_Successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $benefittype  = BenefitType::findOrFail($id);

        return view('benefittype.show', compact('benefittype'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $benefittype  = BenefitType::findOrFail($id);

        return view('benefittype.edit', compact('benefittype'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $benefittype  = BenefitType::findOrFail($id);

        $benefittype->name = $request->input('name');
        $benefittype->is_taxable = $request->input('is_taxable');
        $benefittype->calc_type = $request->input('calc_type');
        $benefittype->status = $request->input('status');
        $benefittype->note = $request->input('note');
        $benefittype->updated_by = Auth::user()->id;

        $benefittype ->save();

        return redirect()->route('benefittype.index')->with('success', __('general.Updated_Successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $benefittype  = BenefitType::findOrFail($id);
        $benefittype->delete();

        return redirect()->route('benefittype.index')->with('success', __('general.Deleted_Successfully'));
    }
}
