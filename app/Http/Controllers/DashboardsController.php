<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Holiday;
use App\Models\Leave;
use App\Models\User;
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

            $attendances = Leave::orderBy('leavedatefromnr', 'desc')->whereYear('leavedatefrom', date('Y'))->whereMonth('leavedatefrom', date('m'))->where('leavestatus', __('general.Leave_Status_Approved'))->get();
            $usernames = DB::table('users')->select(DB::raw('name'), DB::raw('id'))->groupBy('id')->pluck('id', 'name');
            $usercount = $usernames->keys();
            $username = $usernames->values();
            $holidayscount1 = Holiday::orderBy('id', 'desc')->whereYear('freeday', date('Y'))->whereMonth('freeday', date('m'))->count();
            $holidays = Holiday::orderBy('freeday', 'asc')->whereYear('freeday', date('Y'))->whereMonth('freeday', date('m'))->get();
            $holidayscount = DB::table('holidays')->select(DB::raw("COUNT(*) as count"), DB::raw('freeday'))->whereYear('freeday', date('Y'))->whereMonth('freeday', date('m'))->groupBy('freeday')->pluck('count', 'freeday');
            $holidayscountfreedaykey = $holidayscount->keys();
            $holidayscountfreedayvalue = $holidayscount->values();
            $userleave = DB::table('leaves')->select(DB::raw("COUNT(*) as count"), DB::raw('userid'))->groupBy('userid')->pluck('count', 'userid');
            $userleavecount = $userleave->keys();
            $userleavename = $userleave->values();
            $userleavedate = $userleave->keys();
            $workdays = Holiday::orderBy('freeday', 'asc')->whereYear('freeday', date('Y'))->whereMonth('freeday', date('m'))->value('workday');
            $leavedatefroms = Leave::orderBy('id', 'desc')->whereYear('leavedatefrom', date('Y'))->whereMonth('leavedatefrom', date('m'))->get();
            $leavedatetos = Leave::orderBy('id', 'desc')->whereYear('leavedateto', date('Y'))->whereMonth('leavedateto', date('m'))->get();

            return view('dashboard.index', compact('attendances', 'usernames', 'usercount', 'username', 'holidayscount1', 'holidayscount', 'holidays', 'workdays', 'leavedatefroms', 'leavedatetos', 'holidayscountfreedaykey' , 'holidayscountfreedayvalue', 'userleavecount', 'userleavename', 'userleavedate'));

        }elseif (Auth::user()->roleid == 'Manager') {
            $attendances = Leave::orderBy('leavedatefromnr', 'desc')->whereYear('leavedatefrom', date('Y'))->whereMonth('leavedatefrom', date('m'))->where('leavestatus', __('general.Leave_Status_Approved'))->get();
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
            $workdays = Holiday::orderBy('freeday', 'asc')->whereYear('freeday', date('Y'))->whereMonth('freeday', date('m'))->value('workday');
            $leavedatefroms = Leave::orderBy('id', 'desc')->whereYear('leavedatefrom', date('Y'))->whereMonth('leavedatefrom', date('m'))->get();
            $leavedatetos = Leave::orderBy('id', 'desc')->whereYear('leavedateto', date('Y'))->whereMonth('leavedateto', date('m'))->get();

            return view('dashboard.index', compact('attendances', 'usernames', 'usercount', 'username', 'holidayscount1', 'holidayscount', 'holidays', 'workdays', 'leavedatefroms', 'leavedatetos', 'holidayscountfreedaykey' , 'holidayscountfreedayvalue', 'userleavecount', 'userleavename'));            

        }else{
            $attendances = Leave::where('userid', Auth::user()->id)->where('leavestatus', __('general.Leave_Status_Approved'))->orderBy('leavedatefromnr', 'desc')->whereYear('leavedatefrom', date('Y'))->whereMonth('leavedatefrom', date('m'))->get();
            $holidayscount1 = Holiday::orderBy('id', 'desc')->whereYear('freeday', date('Y'))->whereMonth('freeday', date('m'))->count();
            $userleave = Leave::where('userid', Auth::user()->id)->where('leavestatus', __('general.Leave_Status_Approved'))->select(DB::raw("COUNT(*) as count"), DB::raw('leavedatefrom'))->whereYear('leavedatefrom', date('Y'))->whereMonth('leavedatefrom', date('m'))->groupBy('leavedatefrom')->pluck('count', 'leavedatefrom');
            $userleavedate = $userleave->keys();
            $userleavecount = $userleave->values();
            $leavedatefroms = Leave::orderBy('id', 'desc')->where('userid', Auth::user()->id)->whereYear('leavedatefrom', date('Y'))->whereMonth('leavedatefrom', date('m'))->get();
            $leavedatetos = Leave::orderBy('id', 'desc')->where('userid', Auth::user()->id)->whereYear('leavedateto', date('Y'))->whereMonth('leavedateto', date('m'))->get();

            // dd($attendances);

            return view('dashboard.index', compact('attendances', 'holidayscount1', 'userleavedate', 'userleavecount', 'leavedatefroms', 'leavedatetos'));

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
