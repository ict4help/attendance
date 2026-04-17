<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\Department;
use DB;
use Auth;

class DepartmentsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $count = DB::table('users')->count();
        $departments = Department::orderBy('id', 'desc')->get();

        return view('departments.index', compact('count', 'departments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //

        return view('departments.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request = new Department;

        $request->name = Request::get('name');
        $request->created_by = Auth::user()->id;
        $request->updated_by = Auth::user()->id;

        $request->save();

        return redirect()->route('department.index')->with('success', __('general.Created_Successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $departments = Department::findOrFail($id);

        return view('departments.show', compact('departments'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $departments = Department::findOrFail($id);

        if ($departments->name == 'ICT' OR $departments->name == 'HR') {

            return redirect()->back()->with('error', __('general.Edit_Not_Allowed_Department'));

        }else{

        return view('departments.edit', compact('departments'));

        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = Department::findOrFail($id);

        $request->name = Request::get('name');
        $request->created_by = Auth::user()->id;
        $request->updated_by = Auth::user()->id;

        $request->save();

        return redirect()->route('department.index')->with('success', __('general.Updated_Successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $department = Department::findOrFail($id);

        if ($department->name == 'ICT' OR $department->name == 'HR' OR $department->name == 'USER') {
            return redirect()->back()->with('error', __('general.Delete_Not_Allowed_Department'));

        }else{
            $department->delete();
        }

        return redirect()->route('department.index')->with('success', __('general.Deleted_Successfully'));
    }
}
