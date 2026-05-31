<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\LeaveType;
use App\Models\User;
use DB;
use Auth;

class LeaveTypesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $count = DB::table('leave_types')->count();
        $leavetypes = LeaveType::orderBy('id', 'desc')->get();

        return view('leavetypes.index', compact('count', 'leavetypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('leavetypes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request = new LeaveType;

        $request->typename = Request::get('typename');
        $request->ispaid = Request::get('ispaid');
        $request->isworkingday = Request::get('isworkingday');
        $request->created_by = Auth::user()->id;
        $request->updated_by = Auth::user()->id;

        $request->save();

        return redirect()->route('leavetype.index')->with('success', __('general.Created_Successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $leavetypes = LeaveType::findOrFail($id);

        return view('leavetypes.show', compact('leavetypes'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $leavetypes = LeaveType::findOrFail($id);

        return view('leavetypes.edit', compact('leavetypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = LeaveType::findOrFail($id);

        $request->typename = Request::get('typename');
        $request->ispaid = Request::get('ispaid');
        $request->isworkingday = Request::get('isworkingday');
        $request->created_by = Auth::user()->id;
        $request->updated_by = Auth::user()->id;

        $request->save();

        return redirect()->route('leavetype.index')->with('success', __('general.Updated_Successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $leavetypes = LeaveType::findOrFail($id);

        $user = Auth::user();

        if ($user->isHR()) {

            $leavetypes->delete();
            return redirect()->route('leavetype.index')->with('success', __('general.Deleted_Successfully'));           

        }else{

            return redirect()->back()->with('error', __('general.Delete_Not_Allowed_Admin'));
        }
    }
}
