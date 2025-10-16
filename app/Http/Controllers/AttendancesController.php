<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\Leave;
use App\Models\Holiday;
use App\Models\User;
use DB;
use Auth;
use DateTime;
use Carbon\Carbon;

class AttendancesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        //https://stackoverflow.com/questions/41443987/finding-days-between-two-dates-in-laravel
        $count = DB::table('leaves')->count();
        //$attendances = Leave::orderBy('id', 'desc')->get();

        $attendancemonth = Leave::where('userid', Auth::user()->id)->whereYear('leavedatefrom', date('Y'))->whereMonth('leavedatefrom', date('m'))->count();
        $holidaysfreedaysmonth = Holiday::whereYear('freeday', date('Y'))->whereMonth('freeday', date('m'))->count();
        $holidaysworkdaysmonth = Holiday::whereYear('freeday', date('Y'))->whereMonth('freeday', date('m'))->value('workday');

        $filteryear = Request::get('filteryear');
        $filtermonth = Request::get('filtermonth');

        if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR') {

            $attendances = User::orderBy('id', 'desc')->get();

        }elseif(Auth::user()->roleid == 'Manager') {

            $attendances = User::where('depid', Auth::user()->depid)->orderBy('id', 'desc')->get();

        }else{

            $attendances = User::where('id', Auth::user()->id)->orderBy('id', 'desc')->get();
        }

        return view('attendances.index', compact('count', 'attendances'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
