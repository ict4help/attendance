<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use App\Models\User;
use App\Models\Leave;
use DB;
use Auth;

class UsersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $count = DB::table('users')->count();
        $users = User::orderBy('id', 'desc')->get();

        return view('users.index', compact('count', 'users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $departments = DB::table('departments')->orderBy('id', 'desc')->get();
        //$relations = [ 'departments' => DB::table('departments')->pluck('depname', 'id')->prepend('Please select', ''), ];

        return view('users.create', compact('departments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = request()->validate(
            [
                'usercode' => 'required',
                'email' => 'required|email',
                'name' => 'required|string|max:100',
                'password' => ['required', Password::default()],
                'roleid' => 'required',
                'depid' => 'required',
            ]
        );

        $request = new User;

        $request->usercode = Request::get('usercode');
        $request->name = Request::get('name');
        $request->email = Request::get('email');
        $request->password = Request::get('password');
        $request->roleid = Request::get('roleid');
        $request->userstatus = Request::get('userstatus');
        $request->depid = Request::get('depid');
        $request->created_by = Auth::user()->id;
        $request->updated_by = Auth::user()->id;

        $request->save();

        return redirect()->route('user.index')->with('success', __('general.Created_Successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $users = User::findOrFail($id);

        return view('users.show', compact('users'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $user = User::findOrFail($id);

        if (($user->name == 'Admin' AND $user->roleid == 'Admin') OR ($user->name == 'HR' AND $user->roleid == 'HR') OR ($user->name == 'Manager' AND $user->roleid == 'Manager') OR ($user->name == 'User' AND $user->roleid == 'User') OR ($user->name == 'System' AND $user->roleid == 'User')) {

            return redirect()->back()->with('error', __('general.Update_Admin_HR_Denied'));

        }else{

            $departments = DB::table('departments')->orderBy('id', 'desc')->get();
            //$relations = [ 'departments' => DB::table('departments')->pluck('depname', 'id')->prepend('Please select', ''), ];

            return view('users.edit', compact('user', 'departments'));
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = User::findOrFail($id);

        $request->usercode = Request::get('usercode');
        $request->name = Request::get('name');
        $request->email = Request::get('email');
        $request->password = Request::get('password');
        $request->roleid = Request::get('roleid');
        $request->userstatus = Request::get('userstatus');
        $request->depid = Request::get('depid');
        $request->created_by = Auth::user()->id;
        $request->updated_by = Auth::user()->id;

        //dd($request->userstatus);

        $request->save();
 
        return redirect()->route('user.index')->with('success', __('general.Updated_Successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $user = User::findOrFail($id);

        if (($user->name == 'Admin' AND $user->roleid == 'Admin') OR ($user->name == 'HR' AND $user->roleid == 'HR') OR ($user->name == 'Manager' AND $user->roleid == 'Manager') OR ($user->name == 'User' AND $user->roleid == 'User') OR ($user->name == 'System' AND $user->roleid == 'User')) {
            return redirect()->back()->with('error', __('general.Delete_Not_Allowed_Admin'));

        }else{
            $leaves = Leave::where('userid', $user->id)->get();
            //dd($leaves);
            foreach ($leaves as $leave) {
                $leave = Leave::findOrFail($leave->id);
                $leave->delete();                
            }
            $user->delete();
        }

        return redirect()->route('user.index');
    }
}
