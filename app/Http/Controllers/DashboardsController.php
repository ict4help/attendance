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
        if (Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR') {

            //If your leave started last month but ends this month
            $startOfMonth = Carbon::now()->startOfMonth();
            $endOfMonth = Carbon::now()->endOfMonth();
            $attendances = Leave::where('leavestatus', __('general.Leave_Status_Approved'))->where(function ($q) use ($startOfMonth, $endOfMonth) {$q->whereBetween('leavedatefrom', [$startOfMonth, $endOfMonth])->orWhereBetween('leavedateto', [$startOfMonth, $endOfMonth])->orWhere(function ($q2) use ($startOfMonth, $endOfMonth) {$q2->where('leavedatefrom', '<', $startOfMonth)->where('leavedateto', '>', $endOfMonth);});})->get();
            // $attendances = Leave::where('leavestatus', __('general.Leave_Status_Approved'))->whereYear('leavedatefrom', date('Y'))->whereMonth('leavedatefrom', date('m'))->orderBy('leavedatefromnr', 'desc')->get();
            $usernames = DB::table('users')->select(DB::raw('name'), DB::raw('id'))->groupBy('id')->pluck('id', 'name');
            $usercount = $usernames->keys();
            $username = $usernames->values();
            $holidayscount1 = Holiday::orderBy('id', 'desc')->whereYear('freeday', date('Y'))->whereMonth('freeday', date('m'))->count();
            $holidays = Holiday::orderBy('freeday', 'asc')->whereYear('freeday', date('Y'))->whereMonth('freeday', date('m'))->get();
            $holidayscount = DB::table('holidays')->select(DB::raw("COUNT(*) as count"), DB::raw('freeday'))->whereYear('freeday', date('Y'))->whereMonth('freeday', date('m'))->groupBy('freeday')->pluck('count', 'freeday');
            $holidayscountfreedaykey = $holidayscount->keys();
            $holidayscountfreedayvalue = $holidayscount->values();
            $userleave = DB::table('leaves')->select(DB::raw("COUNT(*) as count"), DB::raw('userid'))->groupBy('userid')->pluck('count', 'userid');
            $userleavecountadmin = $userleave->keys();
            $userleavecountuser = $userleave->values();
            $userleavecount = $userleave->values();
            $userleavename = $userleave->values();
            $userleavedate = $userleave->keys();
            $workdays = Holiday::orderBy('freeday', 'asc')->whereYear('freeday', date('Y'))->whereMonth('freeday', date('m'))->value('workday');

            return view('dashboard.index', compact('attendances', 'usernames', 'usercount', 'username', 'holidayscount1', 'holidayscount', 'holidays', 'workdays', 'holidayscountfreedaykey' , 'holidayscountfreedayvalue', 'userleavecount', 'userleavecountadmin', 'userleavecountuser', 'userleavename', 'userleavedate'));

        }elseif (Auth::user()->roleid == 'Manager') {
            //If your leave started last month but ends this month
            $startOfMonth = Carbon::now()->startOfMonth();
            $endOfMonth = Carbon::now()->endOfMonth();
            $attendances = Leave::where('userid', Auth::user()->id)->where('leavestatus', __('general.Leave_Status_Approved'))->where(function ($q) use ($startOfMonth, $endOfMonth) {$q->whereBetween('leavedatefrom', [$startOfMonth, $endOfMonth])->orWhereBetween('leavedateto', [$startOfMonth, $endOfMonth])->orWhere(function ($q2) use ($startOfMonth, $endOfMonth) {$q2->where('leavedatefrom', '<', $startOfMonth)->where('leavedateto', '>', $endOfMonth);});})->get();
            // $attendances = Leave::where('leavestatus', __('general.Leave_Status_Approved'))->whereYear('leavedatefrom', date('Y'))->whereMonth('leavedatefrom', date('m'))->orderBy('leavedatefromnr', 'desc')->get();
            $usernames = User::where('depid', Auth::user()->depid)->select(DB::raw('name'), DB::raw('id'))->groupBy('id')->pluck('id', 'name');
            $usercount = $usernames->keys();
            $username = $usernames->values();
            $holidayscount1 = Holiday::orderBy('id', 'desc')->whereYear('freeday', date('Y'))->whereMonth('freeday', date('m'))->count();
            $holidays = Holiday::orderBy('freeday', 'asc')->whereYear('freeday', date('Y'))->whereMonth('freeday', date('m'))->get();
            $holidayscount = DB::table('holidays')->select(DB::raw("COUNT(*) as count"), DB::raw('freeday'))->whereYear('freeday', date('Y'))->whereMonth('freeday', date('m'))->groupBy('freeday')->pluck('count', 'freeday');
            $holidayscountfreedaykey = $holidayscount->keys();
            $holidayscountfreedayvalue = $holidayscount->values();
            $userleave = Leave::where('userdepid', Auth::user()->depid)->select(DB::raw("COUNT(*) as count"), DB::raw('userid'))->groupBy('userid')->pluck('count', 'userid');
            $userleavecount = $userleave->keys();
            $userleavename = $userleave->values();
            $userleavedate = $userleave->keys();
            $workdays = Holiday::orderBy('freeday', 'asc')->whereYear('freeday', date('Y'))->whereMonth('freeday', date('m'))->value('workday');

            return view('dashboard.index', compact('attendances', 'usernames', 'usercount', 'username', 'holidayscount1', 'holidayscount', 'holidays', 'workdays', 'holidayscountfreedaykey' , 'holidayscountfreedayvalue', 'userleavecount', 'userleavename', 'userleavedate'));            

        }else{
            //If your leave started last month but ends this month
            $startOfMonth = Carbon::now()->startOfMonth();
            $endOfMonth = Carbon::now()->endOfMonth();
            $attendances = Leave::where('userid', Auth::user()->id)->where('leavestatus', __('general.Leave_Status_Approved'))->where(function ($q) use ($startOfMonth, $endOfMonth) {$q->whereBetween('leavedatefrom', [$startOfMonth, $endOfMonth])->orWhereBetween('leavedateto', [$startOfMonth, $endOfMonth])->orWhere(function ($q2) use ($startOfMonth, $endOfMonth) {$q2->where('leavedatefrom', '<', $startOfMonth)->where('leavedateto', '>', $endOfMonth);});})->get();
            // $attendances = Leave::where('userid', Auth::user()->id)->where('leavestatus', __('general.Leave_Status_Approved'))->whereYear('leavedatefrom', date('Y'))->whereMonth('leavedatefrom', date('m'))->get();
            $holidayscount = DB::table('holidays')->select(DB::raw("COUNT(*) as count"), DB::raw('freeday'))->whereYear('freeday', date('Y'))->whereMonth('freeday', date('m'))->groupBy('freeday')->pluck('count', 'freeday');
            $holidayscountfreedaykey = $holidayscount->keys();
            $holidayscountfreedayvalue = $holidayscount->values();
            // $userleave = Leave::where('userid', Auth::user()->id)->where('leavestatus', __('general.Leave_Status_Approved'))->select(DB::raw("COUNT(*) as count"), DB::raw('leavedatefrom'))->whereYear('leavedatefrom', date('Y'))->whereMonth('leavedatefrom', date('m'))->groupBy('leavedatefrom')->pluck('count', 'leavedatefrom');
            //If your leave started last month but ends this month
            // $userleave = Leave::where('userid', Auth::user()->id)->where('leavestatus', __('general.Leave_Status_Approved'))->select(DB::raw("COUNT(*) as count"), DB::raw('leavedatefrom'))->where(function ($q) use ($startOfMonth, $endOfMonth) {$q->whereBetween('leavedatefrom', [$startOfMonth, $endOfMonth])->orWhereBetween('leavedateto', [$startOfMonth, $endOfMonth])->orWhere(function ($q2) use ($startOfMonth, $endOfMonth) {$q2->where('leavedatefrom', '<', $startOfMonth)->where('leavedateto', '>', $endOfMonth);});})->groupBy('leavedatefrom')->pluck('count', 'leavedatefrom');
            $userleave = Leave::where('userid', Auth::user()->id)->where('leavestatus', __('general.Leave_Status_Approved'))->whereYear('leavedatefrom', date('Y'))->whereMonth('leavedatefrom', date('m'))->get();
            $userleavedate = $userleave->keys();
            $userleavecountadmin = $userleave->values();
            $userleavecountuser = $userleave->values();
            $userleavecount = $userleave->values();
            $userleavename = $userleave->values();

            // dd($userleave);

            return view('dashboard.index', compact('attendances', 'userleavedate', 'userleavecount', 'userleavecountadmin', 'userleavecountuser', 'holidayscountfreedaykey', 'holidayscountfreedayvalue', 'userleavename'));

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
                ->where('leavestatus', __('general.Leave_Status_Approved'))
                ->orderBy('id', 'desc')
                ->get();
        } elseif ($user->roleid == 'Manager') {
            $attendances = Leave::whereYear('leavedatefrom', date('Y'))
                ->whereMonth('leavedatefrom', date('m'))
                ->where('leavestatus', __('general.Leave_Status_Approved'))
                ->where('userdepid', $user->depid)
                ->orderBy('id', 'desc')
                ->get();
        } else {
            $attendances = Leave::where('userid', $user->id)
                ->where('leavestatus', __('general.Leave_Status_Approved'))
                ->whereYear('leavedatefrom', date('Y'))
                ->whereMonth('leavedatefrom', date('m'))
                ->orderBy('id', 'desc')
                ->get();
        }

        $events = $attendances->map(function ($leave) {
            return [
                'title' => optional($leave->leaveUserName)->name . ' - ' . optional($leave->leaveType)->typename,
                // 'start' => $leave->leavedatefrom,
                'start' => \Carbon\Carbon::parse($leave->leavedatefrom ?? $leave->leavedatefrom)->addDay()->toDateString(),
                // 'end' => $leave->leavedateto,
                'end' => \Carbon\Carbon::parse($leave->leavedateto ?? $leave->leavedateto)->addDay()->toDateString(),
                'allDay' => true,
                'url'   => route('leave.show', $leave->id),
                'backgroundColor' => '#28a745',
                'borderColor' => '#1e7e34',
            ];
        });

        // dd($events);

        return response()->json($events);
    }

}
