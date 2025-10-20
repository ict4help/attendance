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
        $filterMonths = [Request::get('filtermonth') ?: date('m')]; // can be multiple if needed

        $query = Leave::with('leaveUserName')
            ->where('leavestatus', 'Approved')
            ->whereYear('leavedatefrom', $filterYear);

        if (Auth::user()->roleid == 'Admin' || Auth::user()->roleid == 'HR') {
            // all users
        } elseif (Auth::user()->roleid == 'Manager') {
            $query->where('userdepid', Auth::user()->depid);
        } else {
            $query->where('userid', Auth::user()->id);
        }

        // Fetch all data for that year (we’ll filter by month in view)
        $allLeaves = $query->get()->groupBy('userid');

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
