<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\ExpenseType;
use App\Models\User;
use Carbon\Carbon;
use DB;
use Auth;

class ExpensesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $count = Expense::count();
        $expenses = Expense::orderBy('id', 'desc')->get();

        return view('expense.index', compact('count', 'expenses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        // $employees = User::myDepartment()->orderBy('name', 'asc')->get();
        $employees = User::notAdminSystem()->orderBy('name', 'asc')->get(); //All employees except Admin and System
        $types = ExpenseType::orderBy('name', 'asc')->get();

        return view('expense.create', compact('employees', 'types'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $expense  = new Expense;

        $expense->emp_code = $request->input('emp_code');
        $expense->type_id = $request->input('type_id');
        $expense->amount = $request->input('amount');
        $expense->expense_date = $request->input('expense_date'); // We use this version to be shown in edit the correct date
        // $expense->expense_date = \Carbon\Carbon::parse($expense->expense_date)->format('Y-m');        
        $expense->created_by = Auth::user()->id;
        $expense->updated_by = Auth::user()->id;

        $expense ->save();

        return redirect()->route('expense.index')->with('success', __('general.Created_Successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $expense  = Expense::findOrFail($id);
        $employees = User::orderBy('name', 'asc')->get();
        $types = ExpenseType::orderBy('name', 'asc')->get();

        return view('expense.show', compact('expense', 'employees', 'types'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $expense  = Expense::findOrFail($id);
        // $employees = User::myDepartment()->orderBy('name', 'asc')->get();
        $employees = User::notAdminSystem()->orderBy('name', 'asc')->get();
        $types = ExpenseType::orderBy('name', 'asc')->get();

        return view('expense.edit', compact('expense', 'employees', 'types'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $expense  = Expense::findOrFail($id);

        $expense->emp_code = $request->input('emp_code');
        $expense->type_id = $request->input('type_id');
        $expense->amount = $request->input('amount');
        $expense->expense_date = $request->input('expense_date');
        // $expense->expense_date = \Carbon\Carbon::parse($expense->expense_date)->format('Y-m'); 
        $expense->updated_by = Auth::user()->id;

        $expense ->save();

        return redirect()->route('expense.index')->with('success', __('general.Updated_Successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $expense  = Expense::findOrFail($id);
        $expense->delete();

        return redirect()->route('expense.index')->with('success', __('general.Deleted_Successfully'));
    }
}
