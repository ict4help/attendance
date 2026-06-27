<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\Leave;
use App\Models\User;
use App\Models\LeaveType;
use App\Models\Holiday;
use Carbon\Carbon;
use DB;
use Auth;

class LeavesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $count = Leave::count();
        //$leaves = Leave::orderBy('id', 'desc')->get();   

        $filterYear = Request::get('filteryear') ?: date('Y');
        // $filterMonth = Request::get('filtermonth') ?: date('Y');

        // Define all months (fixed the '010', '011', '012' issue)
        $filterMonthsArray = ['01' => '01', '02' => '02', '03' => '03', '04' => '04', '05' => '05', '06' => '06', '07' => '07', '08' => '08', '09' => '09', '10' => '10', '11' => '11', '12' => '12'];

        // If month is selected, use only that one; otherwise, use all
        if (Request::get('filtermonth')) {
            $filterMonths = [Request::get('filtermonth')];
        } else {
            $filterMonths = array_keys($filterMonthsArray); // all 12 months
        }

        //dd($leaves);

        return view('leaves.index', compact('count', 'filterYear', 'filterMonths'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        //We check if Holidays exist. If not, then cannot add record. This is needed to calculate the leavedayscount
        $holidays = Holiday::whereYear('freeday', date('Y'))->whereMonth('freeday', date('m'))->exists();
        // dd($holidays);

        if ($holidays) {
            $leaveuserids = User::orderBy('id', 'desc')->get();
            $leavetypesids = LeaveType::orderBy('id', 'desc')->get();
            $userlogin = User::where('name', Auth::user()->name)->value('name');

            return view('leaves.create', compact('leaveuserids', 'leavetypesids', 'userlogin'));
        }else{
            return back()->with('error', __('general.Holiday_Doesnt_Exist'));
        }
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $leave = new Leave;

        $empcode = Auth::user()->usercode;

        $leave->emp_code = $empcode;
        $leave->userdepid = Auth::user()->depid;
        $leave->leavestatus = 'Pending';
        $leave->leavetypeid = Request::get('leavetypeid');
        $leave->leavedatefrom = Request::get('leavedatefrom') .' ' . '00:00:00';
        $leave->leavedatefromnr = strtotime($leave->leavedatefrom);
        $leave->leavedateto = Request::get('leavedateto') .' ' . '23:59:59';
        $leave->leavedatetonr = strtotime($leave->leavedateto);
        $leave->reason = Request::get('reason');
        $leave->created_by = Auth::user()->id;
        $leave->updated_by = Auth::user()->id;

        //we count how many holidays are between the time from Start to End
        $holidays = Holiday::whereYear('freeday', date('Y', strtotime($leave->leavedatefrom)))->whereMonth('freeday', date('m', strtotime($leave->leavedatefrom)))->whereDay('freeday', '>', date('d',strtotime($leave->leavedatefrom)))->whereDay('freeday', '<', date('d',strtotime($leave->leavedateto)))->count();
        //dd($holidays);

        $leavedayscountfrom = Carbon::parse($leave->leavedatefrom);
        $leavedateto = Carbon::parse($leave->leavedateto)->addSecond(); //return 1.9946254855 - so we add 1 second to round it
        $leavedayscount1 = $leavedayscountfrom->diffInDays($leavedateto);
        $leave->leavedayscount = $leavedayscount1 - $holidays;
        // dd($leave->leavedayscount);

        $leavedatefromnr = strtotime($leave->leavedatefrom);
        $leavedatetonr = strtotime($leave->leavedateto);
        //dd($leavedatefromnr);

        // we get the id of the user's record where time is between leavedatetonr and leavedatefromnr
        $leave_time_exist = Leave::where('emp_code', $empcode)->where('leavedatetonr', '>',  $leavedatefromnr)->where('leavedatefromnr', '<',  $leavedatetonr)->value('id');
        // dd($leavedatefromnr);

        $timenow = date(strtotime("yesterday"));
        //dd($timenow);

         // we check if the time selected is in the past
        if($leavedatefromnr < $timenow OR $leavedatetonr < $timenow OR $leavedatefromnr > $leavedatetonr) {

            return back()->with('error', __('general.Leave_Time_Past'));

        }/*elseif($checkyear != 0 OR $checkmonth != 0){

            return back()->with('error', __('general.Leave_Different_Year_Month'));
        }*/
        else{

            // we check if the time of the leave is already booked
            if($leave_time_exist) {
                return back()->with('error', __('general.Leave_Time_Booked'));

            }else{

                $leave->save();

                return redirect()->route('leave.index')->with('success', __('general.Created_Successfully'));
            } 
        }       
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $leaves = Leave::findOrFail($id);

        return view('leaves.show', compact('leaves'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $leave = Leave::findOrFail($id);
        // dd($leave);

        if ($leave->created_by != auth()->id()) {

            return redirect()->back()->with('error', __('general.Forbiden_Page_Edit'));

        }else{

            if ($leave->leavestatus == 'Approved' OR $leave->leavestatus == 'Denied') {

                return redirect()->back()->with('error', __('general.Leave_Update_Denied'));

            }else{

                $leaveuserids = User::orderBy('id', 'desc')->get();
                $leavetypesids = LeaveType::orderBy('id', 'desc')->get();

                return view('leaves.edit', compact('leave', 'leaveuserids', 'leavetypesids'));            
            }
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $leave = Leave::findOrFail($id);

        $empcode = Auth::user()->usercode;

        $leave->emp_code = $empcode;
        $leave->userdepid = Auth::user()->depid;
        $leave->leavestatus = 'Pending';
        $leave->leavetypeid = Request::get('leavetypeid');
        $leave->leavedatefrom = Request::get('leavedatefrom') .' ' . '00:00:00';
        $leave->leavedatefromnr = strtotime($leave->leavedatefrom);
        $leave->leavedateto = Request::get('leavedateto') .' ' . '23:59:59';
        $leave->leavedatetonr = strtotime($leave->leavedateto);
        $leave->reason = Request::get('reason');
        $request->updated_by = Auth::user()->id;

        $leavedatefromnr = strtotime($leave->leavedatefrom);
        $leavedatetonr = strtotime($leave->leavedateto);
        //dd($leavedatefromnr);

        //we count how many holidays are between the time from Start to End
        $holidays = Holiday::whereYear('freeday', date('Y', strtotime($leave->leavedatefrom)))->whereMonth('freeday', date('m', strtotime($leave->leavedatefrom)))->whereDay('freeday', '>', date('d',strtotime($leave->leavedatefrom)))->whereDay('freeday', '<', date('d',strtotime($leave->leavedateto)))->count();
        //dd($holidays);

        $leavedayscountfrom = Carbon::parse($leave->leavedatefrom);
        $leavedateto = Carbon::parse($leave->leavedateto)->addSecond(); //return 1.9946254855 - so we add 1 second to round it
        $leavedayscount1 = $leavedayscountfrom->diffInDays($leavedateto);
        $leave->leavedayscount = $leavedayscount1 - $holidays;
        //dd($leave->leavedayscount);

        // we get the id from OTHER record (except the records we already edit) where time is between leavedatetonr and leavedatefromnr
        $leave_time_exist = Leave::where('id', '!=', $id)->where('emp_code', $empcode)->where('leavedatetonr', '>',  $leavedatefromnr)->where('leavedatefromnr', '<',  $leavedatetonr)->value('id');
        //dd($leave_time_exist);

        $timenow = date(strtotime("yesterday"));

        // we check if the time selected is in the past
        if($leavedatefromnr < $timenow OR $leavedatetonr < $timenow OR $leavedatefromnr > $leavedatetonr) {

            return back()->with('error', __('general.Leave_Time_Past'));

        }else{

            // we check if the time of the leave is already booked
            if($leave_time_exist) {
                return back()->with('error', __('general.Leave_Time_Booked'));

            }else{

                $leave->save();

                return redirect()->route('leave.index')->with('success', __('general.Created_Successfully'));
            } 
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $leaves = Leave::findOrFail($id);

        $leaves->delete();

        return redirect()->route('leave.index')->with('success', __('general.Deleted_Successfully'));
    }

    public function leaveAll()
    {
        //
        $filterYear = date('Y');
        // $filterMonths = [];
        // $filterMonths = array(['01', '02']);
        // $filterMonths = array('01' => '01', '02' => '02', '03' => '03', '04' => '04', '05' => '05', '06' => '06', '07' => '07', '08' => '08', '09' => '09', '10' => '10', '11' => '11', '12' => '12'); // Works too
        $filterMonths = ['01' => '01', '02' => '02', '03' => '03', '04' => '04', '05' => '05', '06' => '06', '07' => '07', '08' => '08', '09' => '09', '10' => '10', '11' => '11', '12' => '12'];

        // dd($attendances);

        return view('leaves.index', compact('filterYear', 'filterMonths'));
    }

    public function requestShowAll()
    {
        //
        $count = DB::table('leaves')->count();
        $leaves = Leave::where('userdepid', Auth::user()->depid)->orderBy('id', 'desc')->get();

        return view('leaves.leaverequest', compact('count', 'leaves'));
    }

    public function leaveRequest()
    {
        //
        $count = DB::table('leaves')->count();
        $filteryear = Request::get('filteryear');
        $filtermonth = Request::get('filtermonth');

        if(Auth::user()->roleid == 'Manager') {

            $leaves = Leave::where('userdepid', Auth::user()->depid)->orderBy('id', 'desc')->get();

                return view('leaves.leaverequest', compact('count', 'leaves'));

        }elseif(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR') {
            if ($filteryear != null OR $filtermonth != null) {
                $leaves = Leave::orderBy('id', 'desc')->whereYear('leavedatefrom', date($filteryear))->orWhereMonth('leavedatefrom', date($filtermonth))->orderBy('id', 'desc')->get();
            }else{
                $leaves = Leave::whereYear('leavedatefrom', date('Y'))->whereMonth('leavedatefrom', date('m'))->orderBy('id', 'desc')->get();
            }
                return view('leaves.leaverequest', compact('count', 'leaves'));
        }else{
            
        }
    }

    public function leaveRequestApproval(Request $request, $id)
    {
        //
        $request = Leave::findOrFail($id);
        $leaves = Leave::orderBy('id', 'desc')->get();
        //dd(Request::get('status'));
        $request->leavestatus = Request::get('leavestatus');
        $request->approvedby = Auth::user()->usercode;
        $request->approvedtime = Now();

        $request->save();

        //DB::table('leaves')->where('id', $id)->update(['leavestatus' => $leavestatus]);

        return redirect()->route('leave.leaveRequest')->with('success', __('general.Updated_Successfully'));
    }
}
