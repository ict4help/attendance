<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ExpenseType;
use DB;
use Auth;

class ExpenseTypesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $count = ExpenseType::count();
        $expensetypes = ExpenseType::orderBy('id', 'desc')->get();

        return view('expensetype.index', compact('count', 'expensetypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $expensetypes = ExpenseType::orderBy('name', 'asc')->get();

        return view('expensetype.create', compact('expensetypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $expensetype  = new ExpenseType;

        $expensetype->name = $request->input('name');
        $expensetype->note = $request->input('note');
        $expensetype->created_by = Auth::user()->id;
        $expensetype->updated_by = Auth::user()->id;

        $expensetype ->save();

        return redirect()->route('expensetype.index')->with('success', __('general.Created_Successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $expensetype  = ExpenseType::findOrFail($id);

        return view('expensetype.show', compact('expensetype'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $expensetype  = ExpenseType::findOrFail($id);

        return view('expensetype.edit', compact('expensetype'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $expensetype  = ExpenseType::findOrFail($id);

        $expensetype->name = $request->input('name');
        $expensetype->note = $request->input('note');
        $expensetype->updated_by = Auth::user()->id;

        $expensetype ->save();

        return redirect()->route('expensetype.index')->with('success', __('general.Updated_Successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $expensetype  = ExpenseType::findOrFail($id);
        $expensetype->delete();

        return redirect()->route('expensetype.index')->with('success', __('general.Deleted_Successfully'));
    }
}
