<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Holiday;
use App\Models\Leave;
use App\Models\User;
use Carbon\Carbon;
use DB;
use Auth;

class DashboardsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $holidayscount = DB::table('holidays')->select(DB::raw("COUNT(*) as count"), DB::raw('freeday'))->whereYear('freeday', date('Y'))->whereMonth('freeday', date('m'))->groupBy('freeday')->pluck('count', 'freeday');
        $holidayscountfreedaykey = $holidayscount->keys();
        $holidayscountfreedayvalue = $holidayscount->values();

        if (Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR') {

            //If your leave started last month but ends this month
            $startOfMonth = Carbon::now()->startOfMonth();
            $endOfMonth = Carbon::now()->endOfMonth();
            $attendances = Leave::where('leavestatus', 'Approved')->where(function ($q) use ($startOfMonth, $endOfMonth) {$q->whereBetween('leavedatefrom', [$startOfMonth, $endOfMonth])->orWhereBetween('leavedateto', [$startOfMonth, $endOfMonth])->orWhere(function ($q2) use ($startOfMonth, $endOfMonth) {$q2->where('leavedatefrom', '<', $startOfMonth)->where('leavedateto', '>', $endOfMonth);});})->get();
            // $attendances = Leave::where('leavestatus', 'Approved')->whereYear('leavedatefrom', date('Y'))->whereMonth('leavedatefrom', date('m'))->orderBy('leavedatefromnr', 'desc')->get();
            $usernames = DB::table('users')->select(DB::raw('name'), DB::raw('id'))->groupBy('id')->pluck('id', 'name');
            $usercount = $usernames->values();
            $username = $usernames->keys();
            $holidayscount1 = Holiday::orderBy('id', 'desc')->whereYear('freeday', date('Y'))->whereMonth('freeday', date('m'))->count();
            $holidays = Holiday::orderBy('freeday', 'asc')->whereYear('freeday', date('Y'))->whereMonth('freeday', date('m'))->get();
            $userleave = Leave::select(DB::raw("COUNT(*) as count"), DB::raw('emp_code'))->whereYear('leavedatefrom', date('Y'))->whereMonth('leavedatefrom', date('m'))->where('leavestatus', 'Approved')->groupBy('emp_code')->pluck('count', 'emp_code');
            // Get the corresponding names
            $userNames = User::whereIn('usercode', $userleave->keys())->pluck('name', 'usercode');
            $userleavecount = $userleave->values();
            $userleavename = collect($userleave->keys())->map(fn($empCode) => $userNames[$empCode] ?? 'Unknown');
            $userleaveid = $userleave->keys();
            $workdays = Holiday::orderBy('freeday', 'asc')->whereYear('freeday', date('Y'))->whereMonth('freeday', date('m'))->value('workday');

            // dd($userleavecount);

            return view('dashboard.index', compact('attendances', 'usernames', 'usercount', 'username', 'holidayscount1', 'holidayscount', 'holidays', 'workdays', 'holidayscountfreedaykey' , 'holidayscountfreedayvalue', 'userleavecount', 'userleavename', 'userleaveid'));

        }elseif (Auth::user()->roleid == 'Manager') {
            //If your leave started last month but ends this month
            $startOfMonth = Carbon::now()->startOfMonth();
            $endOfMonth = Carbon::now()->endOfMonth();
            $attendances = Leave::where('emp_code', Auth::user()->id)->where('leavestatus', 'Approved')->where(function ($q) use ($startOfMonth, $endOfMonth) {$q->whereBetween('leavedatefrom', [$startOfMonth, $endOfMonth])->orWhereBetween('leavedateto', [$startOfMonth, $endOfMonth])->orWhere(function ($q2) use ($startOfMonth, $endOfMonth) {$q2->where('leavedatefrom', '<', $startOfMonth)->where('leavedateto', '>', $endOfMonth);});})->get();
            // $attendances = Leave::where('leavestatus', 'Approved')->whereYear('leavedatefrom', date('Y'))->whereMonth('leavedatefrom', date('m'))->orderBy('leavedatefromnr', 'desc')->get();
            $usernames = User::where('depid', Auth::user()->depid)->select(DB::raw('name'), DB::raw('id'))->groupBy('id')->pluck('id', 'name');
            $usercount = $usernames->values();
            $username = $usernames->keys();
            $holidayscount1 = Holiday::orderBy('id', 'desc')->whereYear('freeday', date('Y'))->whereMonth('freeday', date('m'))->count();
            $holidays = Holiday::orderBy('freeday', 'asc')->whereYear('freeday', date('Y'))->whereMonth('freeday', date('m'))->get();
            
            $userleave = Leave::where('userdepid', Auth::user()->depid)->select(DB::raw("COUNT(*) as count"), DB::raw('emp_code'))->whereYear('leavedatefrom', date('Y'))->whereMonth('leavedatefrom', date('m'))->where('leavestatus', 'Approved')->groupBy('emp_code')->pluck('count', 'emp_code');
            // Get the corresponding names
            $userNames = User::whereIn('usercode', $userleave->keys())->pluck('name', 'usercode');
            $userleavecount = $userleave->values();
            $userleavename = collect($userleave->keys())->map(fn($empCode) => $userNames[$empCode] ?? 'Unknown');
            $userleaveid = $userleave->keys();
            $workdays = Holiday::orderBy('freeday', 'asc')->whereYear('freeday', date('Y'))->whereMonth('freeday', date('m'))->value('workday');

            // dd($userleave);

            return view('dashboard.index', compact('attendances', 'usernames', 'usercount', 'username', 'holidayscount1', 'holidayscount', 'holidays', 'workdays', 'holidayscountfreedaykey' , 'holidayscountfreedayvalue', 'userleavecount', 'userleavename', 'userleaveid'));            

        }else{
            //If your leave started last month but ends this month
            $startOfMonth = Carbon::now()->startOfMonth();
            $endOfMonth = Carbon::now()->endOfMonth();
            $attendances = Leave::where('emp_code', Auth::user()->id)->where('leavestatus', 'Approved')->where(function ($q) use ($startOfMonth, $endOfMonth) {$q->whereBetween('leavedatefrom', [$startOfMonth, $endOfMonth])->orWhereBetween('leavedateto', [$startOfMonth, $endOfMonth])->orWhere(function ($q2) use ($startOfMonth, $endOfMonth) {$q2->where('leavedatefrom', '<', $startOfMonth)->where('leavedateto', '>', $endOfMonth);});})->get();

            // dd($attendances);

            return view('dashboard.index', compact('attendances'));

        }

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

    public function getCalendarEvents()
    {
        $user = Auth::user();

        if ($user->roleid == 'Admin' || $user->roleid == 'HR') {
            $attendances = Leave::whereYear('leavedatefrom', date('Y'))
                ->whereMonth('leavedatefrom', date('m'))
                ->where('leavestatus', 'Approved')
                ->orderBy('id', 'desc')
                ->get();
        } elseif ($user->roleid == 'Manager') {
            $attendances = Leave::whereYear('leavedatefrom', date('Y'))
                ->whereMonth('leavedatefrom', date('m'))
                ->where('leavestatus', 'Approved')
                ->where('userdepid', $user->depid)
                ->orderBy('id', 'desc')
                ->get();
        } else {
            $attendances = Leave::where('emp_code', $user->id)
                ->where('leavestatus', 'Approved')
                ->whereYear('leavedatefrom', date('Y'))
                ->whereMonth('leavedatefrom', date('m'))
                ->orderBy('id', 'desc')
                ->get();
        }

        $events = $attendances->map(function ($leave) {
            $colors = [
                '#FF6384', // Red
                '#36A2EB', // Blue
                '#FFCE56', // Yellow
                '#4BC0C0', // Teal
                '#9966FF', // Purple
                '#FF9F40', // Orange
            ];
            return [
                'title' => optional($leave->user)->name . ' - ' . optional($leave->leaveType)->typename,
                // 'start' => $leave->leavedatefrom,
                'start' => \Carbon\Carbon::parse($leave->leavedatefrom ?? $leave->leavedatefrom)->addDay()->toDateString(),
                // 'end' => $leave->leavedateto,
                'end' => \Carbon\Carbon::parse($leave->leavedateto ?? $leave->leavedateto)->addDay()->toDateString(),
                'allDay' => true,
                'url'   => route('leave.show', $leave->id),
                'borderColor' => '#1e7e34',
                // 'backgroundColor' => '#28a745',
                'backgroundColor'=> $colors[array_rand($colors)], // pick random color              
            ];
        });

        // dd($events);

        return response()->json($events);
    }

}
