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
    public function index(Request $request)
    {
        $filterYear = Request::get('filteryear') ?: date('Y');
        // $filterMonths = [Request::get('filtermonth') ?: date('m')]; // can be multiple if needed
        // Define all months (fixed the '010', '011', '012' issue)
        $filterMonthsArray = ['01' => '01', '02' => '02', '03' => '03', '04' => '04', '05' => '05', '06' => '06', '07' => '07', '08' => '08', '09' => '09', '10' => '10', '11' => '11', '12' => '12'];
        $filterMonths = array_keys($filterMonthsArray); // all 12 months

        $query = Leave::with('user')
            ->where('leavestatus', 'Approved')
            ->whereHas('type', function ($q) {$q->where('isworkingday', 'NO');})
            ->whereYear('leavedatefrom', $filterYear);

        if (Auth::user()->roleid == 'Admin' || Auth::user()->roleid == 'HR') {
            // all users
        } elseif (Auth::user()->roleid == 'Manager') {
            $query->where('userdepid', Auth::user()->depid);
        } else {
            $query->where('emp_code', Auth::user()->usercode);
        }

        // Fetch all data for that year (we’ll filter by month in view)
        $allLeaves = $query->get()->groupBy('emp_code');

        return view('attendances.index', compact('allLeaves', 'filterYear', 'filterMonths'));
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
