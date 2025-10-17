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

        $holidaysfreedaysmonth = Holiday::whereYear('freeday', date('Y'))->whereMonth('freeday', date('m'))->count();
        $holidaysworkdaysmonth = Holiday::whereYear('freeday', date('Y'))->whereMonth('freeday', date('m'))->value('workday');

        $filterYear = Request::get('filteryear') ?: date('Y');

        // Define all months (fixed the '010', '011', '012' issue)
        $filterMonthsArray = ['01' => '01', '02' => '02', '03' => '03', '04' => '04', '05' => '05', '06' => '06', '07' => '07', '08' => '08', '09' => '09', '10' => '10', '11' => '11', '12' => '12'];

        // If month is selected, use only that one; otherwise, use all
        if (Request::get('filtermonth')) {
            $filterMonths = [Request::get('filtermonth')];
        } else {
            $filterMonths = array_keys($filterMonthsArray); // all 12 months
        }
        
        // dd($attendances);

        return view('attendances.index', compact('count', 'filterYear', 'filterMonths'));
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

    public function showAll()
    {
        $count = DB::table('leaves')->count();

        $filterYear = date('Y');
        // $filterMonths = [];
        // $filterMonths = array(['01', '02']);
        // $filterMonths = array('01' => '01', '02' => '02', '03' => '03', '04' => '04', '05' => '05', '06' => '06', '07' => '07', '08' => '08', '09' => '09', '10' => '10', '11' => '11', '12' => '12'); // Works too
        $filterMonths = ['01' => '01', '02' => '02', '03' => '03', '04' => '04', '05' => '05', '06' => '06', '07' => '07', '08' => '08', '09' => '09', '10' => '10', '11' => '11', '12' => '12'];

        // dd($attendances);

        return view('attendances.index', compact('count', 'filterYear', 'filterMonths'));
    }
}
